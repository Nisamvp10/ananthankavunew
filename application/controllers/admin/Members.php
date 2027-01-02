<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Members extends CI_Controller {
    public function __construct(){
        parent::__construct();
        user_check();
        $this->load->model('Board_model','board');
    }
    public function index(){
        $this->load->view('admin/panel',['page'=>'members','rows'=>$this->board->members(true),'photos'=>$this->board->photos()]);
    }
    private function finish($message){
        $this->session->set_flashdata('notice',$message);
        redirect('admin/members');
    }
    public function save(){
        panel_post();
        $id=(int)$this->input->post('id');
        $data=[];
        foreach(['name','designation','profile','photo'] as $key){
            $value=$this->input->post($key);
            $data[$key]=is_string($value)?trim($value):'';
        }
        if (!$data['name'] || !$data['designation'] || mb_strlen($data['name'])>120 || mb_strlen($data['designation'])>120 || mb_strlen($data['profile'])>3000)
            $this->finish('Check the name, designation and profile length.');
        if($id && !$this->db->get_where(Board_model::TABLE,['id'=>$id])->row()) $this->finish('Profile not found.');
        if(isset($_FILES['portrait']) && $_FILES['portrait']['error']!==UPLOAD_ERR_NO_FILE){
            $data['photo']=$this->settingsModel->uploadImage($_FILES['portrait'],'images/admin/member-');
            if(!$data['photo']) $this->finish('Use a PNG, JPEG or WebP up to 2 MB and 2048 × 2048 pixels.');
        } elseif(!in_array($data['photo'],$this->board->photos(),true)) $this->finish('Choose an existing portrait or upload a photo.');
        $data['position']=(int)$this->input->post('position');
        $data['published']=$this->input->post('published')?1:0;
        $ok=$id?$this->db->update(Board_model::TABLE,$data,['id'=>$id]):$this->db->insert(Board_model::TABLE,$data);
        if($ok && $this->db->affected_rows()) admin_event($id?'Edit':'Add','Administrators',$id?:$this->db->insert_id(),$data['name']);
        $this->finish($ok?'Profile saved.':'Unable to save profile.');
    }
    public function remove(){
        panel_post();
        $id=(int)$this->input->post('id');
        $row=$this->db->get_where(Board_model::TABLE,['id'=>$id])->row();
        if(!$row || !$this->db->delete(Board_model::TABLE,['id'=>$id]) || !$this->db->affected_rows()) $this->finish('Profile not found.');
        admin_event('Delete','Administrators',$id,$row->name);
        $this->finish('Profile deleted. Photo retained in the library.');
    }
}
