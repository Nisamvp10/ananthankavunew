<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login_model extends CI_Model {
	 function __construct(){
        $this->load->database();
    }

    public function logindata($table,$data){
    	$pwd 	  = $data['password'];
    	$username = $data['username'];
    	
    	$this->db->select('log_id ,user_name ,status');
    	$this->db->from('login');
    	$this->db->where('user_name like binary',$username);
    	$this->db->where('password',md5($pwd));
    	$this->db->where('status',1);
    	return $this->db->get()->row();
    }

    
}