<?php
   defined('BASEPATH') OR exit('No direct script access allowed');

class Events extends CI_Controller {

	function __construct(){

		parent::__construct();
        $this->load->helper('form');
        $this->load->helper('url');
         $this->load->helper('My');
        $this->load->library('form_validation');
        $this->load->model('Common_model');
        $this->load->model('Upload_image_model');
        //$this->load->config('permitted_ips');
        user_check();
	}

	public function index()
	{
		$result['data'] = $this->Common_model->getAlldata('events','*');
		$this->load->view('admin/events_view',$result);
	}
	
	public function events_create($id = FALSE){

		if(empty($id)){
			$this->load->view('admin/events_create');
		}
		else{
			$result['data'] = $this->Common_model->getAlldata('events','*',array('event_id' => $id));
			$this->load->view('admin/events_create',$result);
		}
	}
	public function events_insert($id = FALSE){

		$id = $this->input->post('id');

		if(empty($id)){

        	$file_data['file_name'] = $this->Upload_image_model->image_uploader();
        	$path = $file_data['file_name']['file_name'];
        		if(empty($path)){

        			$this->session->set_flashdata('xmsg','Image Uploading Failed');
        			redirect('admin/Event/event_create');

        		}else{

        			$data = array('path'=> $path);
        			$id = $this->Common_model->insertData('events',$data);
        			$this->session->set_flashdata('xmsg','events Uploading Success');
        			redirect('admin/Events/');
        		}
        }else{

        	$old_path = $this->input->post('path');
        	$id 	  = $this->input->post('id');

        	$file_data['file_name'] = $this->Upload_image_model->image_uploader();
        	$path = $file_data['file_name']['file_name'];
        	$data = array('path'=> $path);

        	if(!empty($path)){
        		$dir = getcwd();
        		if(file_exists($dir."/uploads/".$old_path)){
        			if(unlink($dir."/uploads/".$old_path)){

        				$this->Common_model->update_data('events',$data,array('event_id' => $id));
        				$this->session->set_flashdata('xmsg' ,'updation Success');
        				redirect('admin/events');
        			}
        		}
        	}else{
        		$this->session->set_flashdata('xmsg' ,'updation Failed');
        				redirect('admin/Events');
        	}
        }
    }
    public function delete($id = FALSE){
    	if(!empty($id)){
    		$path['datas'] = $this->Common_model->getAlldata('events','*',array('event_id' => $id));
    		$imgpath =  $path['datas']->path;
    		if($path){
    			$dir = getcwd();
    			if(file_exists($dir."/uploads/".$imgpath)){
    				if(unlink($dir."/uploads/".$imgpath)){
    					$ids = $this->Common_model->delete('events',array('event_id' =>$id));
    					if ($this->db->affected_rows()>0) $this->session->set_flashdata('xmsg','Deleted successfully.');
        				redirect('admin/Events');
    				}
    			}
    			else{
    					$this->Common_model->delete('events',array('event_id' =>$id));
    					if ($this->db->affected_rows()>0) $this->session->set_flashdata('xmsg','Deleted successfully.');
        				redirect('admin/Events');
    			}
    			
    		}
    	}
    }
}