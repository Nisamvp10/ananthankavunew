<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Login extends CI_Controller {
    public function index(){
        if ($this->session->logged_in) { user_check(); redirect('admin/panel'); }
        $this->load->view('admin/panel',['page'=>'login']);
    }
    public function loginfun(){
        panel_post();
        $this->load->model('Login_model');
        $row=$this->Login_model->authenticate($this->input->post('username'),$this->input->post('password'));
        if (!$row) {
            $this->session->set_flashdata('login_error','Check your login details or contact another administrator.');
            redirect('admin/login');
        }
        $this->session->unset_userdata(['notice','login_error','xmsg']);
        $this->session->sess_regenerate(true);
        $this->session->set_userdata(['login_id'=>$row->log_id,'user_name'=>$row->user_name,
            'type'=>$row->log_id==1?'developer':'admin','status'=>1,'logged_in'=>true,
            'auth_version'=>hash('sha256',$row->password),'panel_token'=>bin2hex(random_bytes(32))]);
        admin_event('Login','Users',$row->log_id,'Signed in');
        redirect('admin/panel');
    }
    public function logout(){
        $this->session->sess_destroy();
        redirect('admin/login');
    }
}
