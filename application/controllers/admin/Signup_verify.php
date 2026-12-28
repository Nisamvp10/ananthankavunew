<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Signup_verify extends CI_Controller {
	function __construct(){
		parent::__construct();
        $this->load->helper('form');
        $this->load->helper('url');
        $this->load->library('form_validation');
        $this->load->model('Common_model');
	}

    public function index($id = false,$user_name = false,$pwd = false){
        if(!empty($id)){
            $this->db->select('*');
            $this->db->from('login');
            $this->db->where('md5(log_id)',$id);
            $this->db->where('md5(user_name)',$user_name);
            $this->db->where('md5(password)',$pwd);
            $query = $this->db->get();
            
             $results= $query->row();
             $result['data']= $query->row();
          
            if(!empty($results)){
                  //print_r($result); exit();
                $this->load->view('admin/verify_password',$result);
            }else{
                 $this->session->set_flashdata('xmsg','this is not valid reset Link');
                 redirect('admin/login');
            }
        }else{
            $this->session->set_flashdata('xmsg','this is not valid reset Link');
            redirect('admin/login');
        }
       
        
    }
    
    public function change_password(){
        $id       = $this->input->post('id');
        $username = $this->input->post('user_name');
        $pawd     = $this->input->post('conform_password');
        if($id){
            $data = array('user_name' => $username, 'password' =>md5($pawd));
            $this->db->where('log_id',$id);
            $this->db->update('login',$data);
            $lid = $this->db->insert_id();
            $this->session->set_flashdata('xmsg','your Password has been changed');
            redirect('admin/login');
        }
        else{
             $this->session->set_flashdata('xmsg','Failed');
             redirect('admin/login');
        }
         
    }
}