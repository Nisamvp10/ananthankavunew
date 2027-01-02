<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Videos extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->helper(['url','My']);
        user_check();
        $this->load->model('Temple_video_model','videosModel');
        $this->videosModel->install();
        if (!$this->session->userdata('film_token')) {
            $this->session->set_userdata('film_token',bin2hex(random_bytes(32)));
        }
    }

    public function index() {
        $this->load->view('admin/videos',[
            'rows'=>$this->videosModel->cards(true),
            'token'=>$this->session->userdata('film_token'),
            'connected'=>getenv('TEMPLE_FB_PAGE_TOKEN') && ctype_digit((string)getenv('TEMPLE_FB_PAGE_ID'))
        ]);
    }

    private function checkPost() {
        $token=$this->input->post('film_token');
        if ($this->input->method()!=='post' || !is_string($token) ||
            !hash_equals($this->session->userdata('film_token'),$token)) show_error('Please reload the dashboard.',403);
    }

    private function finish($message) {
        $this->session->set_flashdata('film_message',$message);
        redirect('admin/videos');
    }

    public function save() {
        $this->checkPost();
        $id=(int)$this->input->post('id');
        $old=null;
        $rows=$this->videosModel->cards(true);
        foreach ($rows as $item) if ((int)$item['id']===$id) $old=$item;
        if ($id && !$old) $this->finish('Card no longer exists.');
        if ($old && $this->input->post('remove')==='yes') {
            $this->db->delete(Temple_video_model::TABLE,['id'=>$id]);
            if($this->db->affected_rows()>0) admin_event('Delete','Videos',$id,$old['title']);
            $this->finish('Card removed.');
        }
        $title=trim((string)$this->input->post('title'));
        $url=Temple_video_model::normalize((string)$this->input->post('url'));
        if (!$url || strlen($url)>255) $this->finish('Use a full Facebook video, watch or reel URL. Open short share links first.');
        if (!$title || mb_strlen($title)>160 || preg_match('/[\x{10000}-\x{10FFFF}]/u',$title)) $this->finish('Enter a title of up to 160 characters without emojis.');
        foreach ($rows as $item) {
            if ((int)$item['id']!==$id && (strcasecmp($url,$item['url'])===0 ||
                (Temple_video_model::videoId($url) && Temple_video_model::videoId($url)===Temple_video_model::videoId($item['url'])))) {
                $this->finish('That video or page already has a card.');
            }
        }
        $cover=$old['cover']??'images/temple0.webp';
        if (isset($_FILES['cover']) && $_FILES['cover']['error']!==UPLOAD_ERR_NO_FILE) {
            $file=$_FILES['cover'];
            if ($file['error'] || $file['size']>5242880 || !is_uploaded_file($file['tmp_name'])) $this->finish('Upload a cover up to 5 MB.');
            $size=@getimagesize($file['tmp_name']);
            if (!$size || !in_array($size[2],[IMAGETYPE_JPEG,IMAGETYPE_PNG,IMAGETYPE_WEBP]) || $size[0]*$size[1]>12000000) {
                $this->finish('Choose a JPG, PNG or WebP up to 12 megapixels.');
            }
            $image=@imagecreatefromstring(file_get_contents($file['tmp_name']));
            if (!$image) $this->finish('The image could not be read.');
            if (max($size[0],$size[1])>1400) $image=imagescale($image,(int)max(1,round(1400*$size[0]/max($size[0],$size[1]))));
            $cover='uploads/film-'.bin2hex(random_bytes(16)).'.jpg';
            if (!imagejpeg($image,FCPATH.$cover,88)) $this->finish('Could not store cover.');
        }
        $ok=$this->videosModel->saveCard($id,[
            'title'=>$title,'url'=>$url,'cover'=>$cover,
            'visible'=>$this->input->post('visible')?1:0,
            'position'=>max(0,min(9999,(int)$this->input->post('position')))
        ]);
        $this->finish($ok?'Video card saved.':'Could not save this card.');
    }

    public function import() {
        $this->checkPost();
        $page=(string)getenv('TEMPLE_FB_PAGE_ID');
        $token=getenv('TEMPLE_FB_PAGE_TOKEN');
        if (!ctype_digit($page) || !$token) $this->finish('Facebook Page access is not configured.');
        $query=http_build_query(['limit'=>25,'fields'=>'message,attachments{media_type,target,title,url}']);
        $request=curl_init('https://graph.facebook.com/v27.0/'.$page.'/posts?'.$query);
        curl_setopt_array($request,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>15,
            CURLOPT_CONNECTTIMEOUT=>5,CURLOPT_HTTPHEADER=>['Authorization: Bearer '.$token]]);
        $response=json_decode((string)curl_exec($request),true);
        curl_close($request);
        if (!is_array($response['data']??null)) $this->finish('Facebook could not return posts. Check Page access and token validity.');
        $seen=array_map(['Temple_video_model','videoId'],array_column($this->videosModel->cards(true),'url'));
        $count=0;
        foreach (array_reverse($response['data']) as $post) {
            foreach ($post['attachments']['data']??[] as $video) {
                if (($video['media_type']??'')!=='video') continue;
                $url=Temple_video_model::normalize($video['url']??'');
                $vid=Temple_video_model::videoId($url??'');
                if (!$vid || in_array($vid,$seen,true)) continue;
                $title=trim($video['title']??$post['message']??'');
                $title=preg_replace('/[\\x{10000}-\\x{10FFFF}]/u','',$title);
                if ($this->videosModel->saveCard(0,['url'=>$url,'title'=>mb_substr($title?:'Temple video',0,120),
                    'position'=>5,'cover'=>'images/temple0.webp','visible'=>0])) {
                    $seen[]=$vid;
                    $count++;
                }
            }
        }
        $this->finish($count.' new drafts imported. Review and publish each card.');
    }
}
