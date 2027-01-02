<?php
   defined('BASEPATH') OR exit('No direct script access allowed');

class Slider extends CI_Controller {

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
		$result['data'] = $this->Common_model->getAlldata('slider','*');
		$this->load->view('admin/slider_view',$result);
	}
	
	public function slider_create($id = FALSE){

		if(empty($id)){
			$this->load->view('admin/slider_create');
		}
		else{
			$result['data'] = $this->Common_model->getAlldata('slider','*',array('slider_id' => $id));
			$this->load->view('admin/slider_create',$result);
		}
	}
	public function slider_insert($id = FALSE){

		$id = $this->input->post('id');

		if(empty($id)){

        	$file_data['file_name'] = $this->Upload_image_model->image_uploader();
        	$path = $file_data['file_name']['file_name'];
        		if(empty($path)){

        			$this->session->set_flashdata('xmsg','Image Uploading Failed');
        			redirect('admin/Slider/slider_create');

        		}else{

        			$data = array('path'=> $path);
        			$id = $this->Common_model->insertData('slider',$data);
        			$this->session->set_flashdata('xmsg','Slider Uploading Success');
        			redirect('admin/Slider/');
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

        				$this->Common_model->update_data('slider',$data,array('slider_id' => $id));
        				$this->session->set_flashdata('xmsg' ,'updation Success');
        				redirect('admin/slider');
        			}
        		}
        	}else{
        		$this->session->set_flashdata('xmsg' ,'updation Failed');
        				redirect('admin/slider');
        	}
        }
    }
    public function delete($id = FALSE){
    	if(!empty($id)){
    		$path['datas'] = $this->Common_model->getAlldata('slider','*',array('slider_id' => $id));
    		$imgpath =  $path['datas']->path;
    		if($path){
    			$dir = getcwd();
    			if(file_exists($dir."/uploads/".$imgpath)){
    				if(unlink($dir."/uploads/".$imgpath)){
    					$ids = $this->Common_model->delete('slider',array('slider_id' =>$id));
    					if ($this->db->affected_rows()>0) $this->session->set_flashdata('xmsg','Deleted successfully.');
        				redirect('admin/slider');
    				}
    			}
    			else{
    					$this->Common_model->delete('slider',array('slider_id' =>$id));
    					if ($this->db->affected_rows()>0) $this->session->set_flashdata('xmsg','Deleted successfully.');
        				redirect('admin/slider');
    			}
    			
    		}
    	}
    }
    public function scroll_create($id = FALSE){

    	if(empty($id)){
    		$this->load->view('admin/scroll_new_create');
    	}else{
    		$result['data'] = $this->Common_model->getAlldata('scroll','*',array('scroll_id' =>$id));
    		$this->load->view('admin/scroll_new_create',$result);
    	}
    }
    public function scroll_insert($id = FALSE){

    	$this->form_validation->set_rules('scroll','Scroll','required');
		$id = $this->input->post('id');

		if($this->form_validation->run() == true){
				if(empty($id)){
					$data = array(
										'scroll_news'	 =>  $this->input->post('scroll'),
										
								);
					$id = $this->Common_model->insertData('scroll',$data);
					if(!empty($id)){
						$this->session->set_flashdata('xmsg','Poojas added');
						redirect('admin/slider/scroll_views');
					}
					else{
						$this->session->set_flashdata('xmsg','Poojas added');
						redirect('admin/slider/scroll_create');
					}
				}
				else{
						$data = array(
										'scroll_news'	 =>  $this->input->post('scroll'),
								);
						 $ids = $this->Common_model->update_data('scroll',$data,array( 'scroll_id' => $id));
						if($ids){
							$this->session->set_flashdata('xmsg','Updation Success');
							redirect('admin/slider/scroll_views');
						}else{
							$this->session->set_flashdata('xmsg','Updation Success');
							redirect('admin/slider/scroll_views');
						}
				}
		}else{
			$this->session->set_flashdata('xmsg','Validation Error');
			redirect('admin/Common_controller/poojas_create');
		}
    }
    public function scroll_views(){
    	$result['data'] = $this->Common_model->getAlldata('scroll','*');
    
    	$this->load->view('admin/scroll_news_view',$result);
    }
    public function scroll_delete($id = FALSE){
    	if($id){

    		$this->Common_model->delete('scroll',array('scroll_id' => $id));
    		if ($this->db->affected_rows()>0) $this->session->set_flashdata('xmsg','Deleted successfully.');
    		redirect('admin/slider/scroll_views');
    	}
    }
}