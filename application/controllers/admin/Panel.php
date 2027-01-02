<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Panel extends CI_Controller {
    public function __construct(){
        parent::__construct();
        user_check();
        $this->load->model('Panel_model','panel');
        $this->panel->install();
    }
    private function finish($page,$message){
        $this->session->set_flashdata('notice',$message);
        redirect('admin/panel/'.$page);
    }
    private function field($key){
        $value=$this->input->post($key);
        return is_string($value)?trim($value):'';
    }
    public function index(){
        $q=$this->input->get('q');
        if ($q===null && $this->input->get('state')===null) {
            $now=new DateTimeImmutable('today',new DateTimeZone('Asia/Kolkata'));
            $today=$now->format('Y-m-d');
            $value=$this->input->get('start');
            $start=is_string($value) && preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D',$value)
                ? DateTimeImmutable::createFromFormat('!Y-m-d',$value,$now->getTimezone()) : null;
            if (!$start || $start->format('Y-m-d')!==$value) $start=$now;
            if (!admin_can('bookings')) {
                $this->load->view('admin/panel',['page'=>'overview']);
                return;
            }
            $groups=$this->db->select('pooja,date,COUNT(*) AS amount',false)
                ->where('date >=',$start->format('Y-m-d'))->where('date <=',$start->modify('+13 days')->format('Y-m-d'))
                ->group_by(['pooja','date'])->order_by('date')->get('booking_details')->result();
            $schedule=[];
            foreach ($groups as $g) if (preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D',$g->date))
                $schedule[$g->pooja][$g->date]=(int)$g->amount;
            $this->load->view('admin/panel',['page'=>'overview']+compact('schedule','start','today')+$this->panel->bookings('','all',0));
            return;
        }
        $state=$this->input->get('state');
        if (!in_array($state,['pending','completed'],true)) $state='all';
        $data=$this->panel->bookings(is_string($q)?trim($q):'',$state,max(0,(int)$this->input->get('offset')));
        $this->load->view('admin/panel',['page'=>'bookings']+$data);
    }
    public function activity(){
        if (!$this->load->get_var('superAdmin')) show_error('Super Admin access required.',403);
        $this->load->model('Activity_model','auditModel');
        $this->load->view('admin/panel',['page'=>'activity']+$this->auditModel->listing());
    }
    public function status(){
        panel_post();
        $id=(int)$this->field('id');
        $target='index?'.http_build_query(['state'=>$this->field('state'),'q'=>$this->field('q'),'offset'=>(int)$this->field('offset')]);
        if (!$this->db->get_where('booking_details',['booking_id'=>$id])->row()) $this->finish($target,'Booking not found.');
        if ($this->field('action')==='complete'){
            $this->db->query('INSERT INTO pooja_completed (booking_id,admin_id,completed_at) VALUES (?,?,?) ON DUPLICATE KEY UPDATE booking_id=booking_id',
                [$id,$this->session->login_id,(new DateTime('now',new DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s')]);
            if($this->db->affected_rows()>0) admin_event('Edit','Bookings',$id,'Completed');
            $this->finish($target,"Booking #$id marked completed.");
        }
        if ($this->field('action')!=='reopen') show_404();
        $this->db->delete('pooja_completed',['booking_id'=>$id]);
        if($this->db->affected_rows()>0) admin_event('Edit','Bookings',$id,'Reopened');
        $this->finish($target,"Booking #$id reopened.");
    }
    public function settings(){
        if (!$this->load->get_var('canSettings')) show_error('Settings access required.',403);

        $original=$values=$this->settingsModel->values();
        $error='';
        if ($this->input->method()==='post'){
            panel_post();
            foreach(Site_settings::DEFAULTS as $key=>$default){
                $value=$values[$key]=$this->field($key);
                if (isset(Site_settings::NETWORKS[$key])){
                    if ($value!=='' && (strlen($value)>500 || !filter_var($value,FILTER_VALIDATE_URL) || stripos($value,'https://')!==0))
                        $error='Use HTTPS links for social media.';
                } elseif ($key==='phone' || $key==='whatsapp'){
                    if ($key==='whatsapp' && $value==='') continue;
                    if (!preg_match('/^[+]?[0-9 ()-]{7,30}$/D',$value) || !preg_match('/^[0-9]{7,15}$/D',preg_replace('/[^0-9]/','',$value)))
                        $error='Check the contact and WhatsApp numbers.';
                } elseif ($key==='email'){
                    if (strlen($value)>200 || !filter_var($value,FILTER_VALIDATE_EMAIL)) $error='Enter a valid email address.';
                } elseif ($value==='' || mb_strlen($value)>($key==='address'?500:120)) $error='Check the site name and address.';
            }
            if (isset($_FILES['logo']) && $_FILES['logo']['error']!==UPLOAD_ERR_NO_FILE){
                if (!$this->load->get_var('superAdmin')) show_error('Only the Super Admin can upload a logo.',403);
                if (!$error) {
                    $logo=$this->settingsModel->uploadImage($_FILES['logo']);
                    if (!$logo) $error='Choose a valid PNG, JPEG or WebP logo under 2 MB and up to 2048 × 2048 pixels.';
                    else $values['logo']=$logo;
                }
            }
            if (!$this->load->get_var('superAdmin')) unset($values['logo']);
            if (!$error && $this->settingsModel->save($values)) {
                $fields=array_keys(array_diff_assoc($values,$original));
                if ($fields) admin_event('Edit','Settings',0,implode(', ',$fields));
                $this->finish('settings','Settings saved.');
            }
            if (!$error) $error='Unable to save settings.';
        }
        $this->load->view('admin/panel',['page'=>'settings']+compact('values','error'));
    }
    public function admins(){
        if (!$this->load->get_var('superAdmin')) $this->db->where('log_id',$this->session->login_id);
        $rows=$this->db->select('log_id,user_name,status,permission')->order_by('log_id')->get('login')->result();
        $this->load->view('admin/panel',['page'=>'admins','rows'=>$rows]);
    }
    public function account(){
        panel_post();
        $me=$this->session->login_id;
        $this->load->model('Login_model');
        if (!$this->Login_model->authenticate($this->session->user_name,$this->input->post('current')))
            $this->finish('admins','Your current password was incorrect.');
        $id=(int)$this->field('id');
        if ($id!=$me && !$this->load->get_var('superAdmin')) show_error('Super Admin access required.',403);
        $name=$this->field('username');
        $password=$this->input->post('password');
        if (!$name || mb_strlen($name)>70 || ($id && !$this->db->get_where('login',['log_id'=>$id])->row()))
            $this->finish('admins','Check the account name.');
        if ($this->db->get_where('login',['user_name'=>$name,'log_id !='=>$id])->row())
            $this->finish('admins','This login is already in use.');
        $data=['user_name'=>$name,'status'=>($id==$me || !$id || $this->field('active'))?1:0];
        if ($id!=$me) $data['permission']=encode_rights($this->input->post('rights'));
        if (!$id || $password!==''){
            if (!is_string($password) || mb_strlen($password)<12 || strlen($password)>72 || strpos($password,chr(0))!==false)
                $this->finish('admins','Use at least 12 characters and at most 72 bytes.');
            $data['password']=password_hash($password,PASSWORD_BCRYPT);
        }
        $changes=[];
        if($id){
            $before=$this->db->select('user_name,status,permission')->get_where('login',['log_id'=>$id])->row_array();
            foreach(['user_name'=>'Name','status'=>'Status','permission'=>'Permissions'] as $field=>$label)
                if(isset($data[$field]) && (string)$data[$field]!==$before[$field]) $changes[]=$label;
        }
        if ($id) $ok=$this->db->update('login',$data,['log_id'=>$id]);
        else $ok=$this->db->insert('login',$data+['permission'=>'admin']);
        if (!$ok) $this->finish('admins','Unable to save this account.');
        if ($this->db->affected_rows()>0) admin_event($id?'Edit':'Add','Users',$id?:$this->db->insert_id(),
            $name.($changes?' · '.implode(', ',$changes):'').($data['status']?'':' · Disabled').(isset($data['password']) && $id?' · Password changed':''));
        if ($id==$me && isset($data['password'])) {
            $this->session->sess_regenerate(true);
            $this->session->set_userdata('auth_version',hash('sha256',$data['password']));
        }
        $this->finish('admins',$id?'Account updated.':'User added.');
    }
    public function remove_feature(){
        panel_post();
        $feature=$this->db->get_where('temple_features',['id'=>(int)$this->field('id')])->row();
        $this->db->delete('temple_features',['id'=>(int)$this->field('id')]);
        $removed=$this->db->affected_rows();
        if($removed>0) admin_event('Delete','Homepage features',(int)$this->field('id'),$feature->title??'');
        $this->finish('features',$removed?'Deleted successfully.':'Feature not found.');
    }
    public function features(){
        $this->load->view('admin/panel',['page'=>'features','rows'=>$this->panel->features(false)]);
    }
    public function feature(){
        panel_post();
        $id=(int)$this->field('id');
        $data=['title'=>$this->field('title'),'body'=>$this->field('body'),'link'=>$this->field('link'),
            'position'=>(int)$this->field('position'),'published'=>$this->field('published')?1:0];
        if ($data['title']==='' || mb_strlen($data['title'])>120 || mb_strlen($data['body'])>4000 ||
            ($data['link']!=='' && (strlen($data['link'])>500 || !filter_var($data['link'],FILTER_VALIDATE_URL) || stripos($data['link'],'https://')!==0)))
            $this->finish('features','Enter a title and use a valid HTTPS link or leave the link blank.');
        if ($id) $ok=$this->db->update('temple_features',$data,['id'=>$id]);
        else $ok=$this->db->insert('temple_features',$data);
        if($ok && $this->db->affected_rows()>0) admin_event($id?'Edit':'Add','Homepage features',$id?:$this->db->insert_id(),$data['title']);
        $this->finish('features',$ok?'Homepage feature saved.':'Save failed.');
    }
}
