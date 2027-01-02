<?php
defined('BASEPATH') OR exit('No direct script access allowed');
function user_check(){
    $ci =& get_instance();
    $s=$ci->session;
    $row=$s->logged_in ? $ci->db->get_where('login',['log_id'=>$s->login_id,'status'=>1])->row() : null;
    if (!$row || !hash_equals(hash('sha256',$row->password),(string)$s->auth_version)) {
        $s->unset_userdata(['logged_in','login_id','auth_version','panel_token']);
        redirect('admin/login');
    }
    $s->set_userdata('user_name',$row->user_name);
    $owner=$ci->db->select('log_id')->where('status',1)->order_by('log_id')->limit(1)->get('login')->row();
    $ci->load->helper('access');
    $ci->load->vars(['superAdmin'=>$row->log_id==$owner->log_id,'rights'=>admin_rights($row->permission)]);
    admin_gate();
    $ci->load->model('Site_settings','settingsModel');
    $ci->load->vars(['canSettings'=>admin_can('settings'),'branding'=>$ci->settingsModel->values()]);
    return true;
}
function panel_token(){
    $ci =& get_instance();
    if (!$ci->session->panel_token) $ci->session->set_userdata('panel_token',bin2hex(random_bytes(32)));
    return $ci->session->panel_token;
}
function panel_post(){
    $ci =& get_instance();
    $token=$ci->input->post('token');
    if ($ci->input->method()!=='post' || !is_string($token) || !hash_equals(panel_token(),$token)) show_error('Reload this page and try again.',403);
}

function admin_event($action,$area,$id=0,$label=''){
    $ci =& get_instance();
    if(!$ci->session->logged_in || strtolower($ci->router->directory)!=='admin/') return;
    $ci->load->model('Activity_model','auditModel');
    $ci->auditModel->record($action,$area,$id,$label);
}
