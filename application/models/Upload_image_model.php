<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Upload_image_model extends CI_Model {

	 function __construct(){
        $this->load->database();
    }

    public function image_uploader(){

    	$image = $new_name = time().$_FILES['file']['name'];
    	$imagePath = str_replace(' ', '_', $image);
	    $config['upload_path'] = './uploads';
	    $config['file_name'] = $imagePath;
	    $config['overwrite'] =TRUE;
	    $config['allowed_types'] = 'jpg|png|jpeg|gif';

	     $this->load->library('upload', $config);
	     $this->upload->initialize($config);
	     $dir = getcwd();
	     if(!is_dir($dir . "/uploads")){
	     	if(mkdir($dir ."/uploads",0777)){
	     		if(! $this->upload->do_upload('file')){

	            $this->session->set_flashdata('up_Nimg','0');

	        }
	        else{
	            return $this->upload->data();
	        }
	     	}
	     }else{
	     	if(!$this->upload->do_upload('file')){

	            $this->session->set_flashdata('up_Nimg','0');

	        }
	        else{
	            return $this->upload->data();
	        }
	     }

	        
    }
}
