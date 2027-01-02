<?php
   defined('BASEPATH') OR exit('No direct script access allowed');

class Poojas extends CI_Controller {

	function __construct(){

		parent::__construct();
        $this->load->model('Site_settings','publicSettings');
        $this->load->vars(['site'=>html_escape($this->publicSettings->values())]);
        $this->load->helper('form');
        $this->load->helper('url');
        $this->load->library('form_validation');
        $this->load->model('Common_model');
        $this->load->model('Upload_image_model');
        
	}

	public function index()
	{
	    $result['poojas'] = $this->Common_model->getAlldata('pooja','*');
		$this->load->view('poojas',$result);
	}
}