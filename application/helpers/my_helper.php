<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


function user_check(){
	$CI =& get_instance();
	if($CI->session->has_userdata('logged_in') && $CI->session->userdata('logged_in') ==1){

		return true;
	}else{
		redirect('admin/login');
	}

}


