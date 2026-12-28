<?php
   defined('BASEPATH') OR exit('No direct script access allowed');

class Common_controller extends CI_Controller {

	function __construct(){

		parent::__construct();
        $this->load->helper('form');
        $this->load->helper('url');
        $this->load->library('form_validation');
        $this->load->model('Common_model');
        user_check();
	}

	public function index()
	{
		$result['data'] = $this->Common_model->getAlldata('booking_details','*','','booking_id');
		$this->load->view('admin/booking_details',$result);
	}
	public function poojas_create($id = FALSE){
		if(empty($id)){
			$this->load->view('admin/poojas_create');
		}else{

			$result['data'] = $this->Common_model->getAlldata('pooja','*', array('pooja_id' => $id ));
			$this->load->view('admin/poojas_create',$result);
		}
	}
	public function create_poojas($id = False){
		$this->form_validation->set_rules('pooja','Pooja','required');
		$this->form_validation->set_rules('amount','Amount','required');
		$id = $this->input->post('id');

		if($this->form_validation->run() == true){
				if(empty($id)){
					$data = array(
										'poojas_name'	 =>  $this->input->post('pooja'),
										'amount' 		 =>	 $this->input->post('amount'),
										'date'   		 =>  date('mm/dd/yy')
								);
					$id = $this->Common_model->insertData('pooja',$data);
					if(!empty($id)){
						$this->session->set_flashdata('xmsg','Poojas added');
						redirect('admin/Common_controller/poojas');
					}
					else{
						$this->session->set_flashdata('xmsg','Poojas added');
						redirect('admin/Common_controller/poojas_create');
					}
				}
				else{
						$data = array(
										'poojas_name'	 =>  $this->input->post('pooja'),
										'amount' 		 =>	 $this->input->post('amount'),
										'date'   		 =>  date('mm/dd/yy')
								);
						 $ids = $this->Common_model->update_data('pooja',$data,array( 'pooja_id' => $id));
						if($ids){
							$this->session->set_flashdata('xmsg','Updation Success');
							redirect('admin/Common_controller/poojas');
						}else{
							$this->session->set_flashdata('xmsg','Updation Success');
							redirect('admin/Common_controller/poojas');
						}
				}
		}else{
			$this->session->set_flashdata('xmsg','Validation Error');
			redirect('admin/Common_controller/poojas_create');
		}

	}

	public function poojas(){
		$result['data'] = $this->Common_model->getAlldata('pooja','*');
		$this->load->view('admin/poojas',$result);
	}

	public function delete($id = FALSE){
		if($id){
			$dat = $this->Common_model->delete('pooja',array('pooja_id' => $id));
			if($dat){
				$this->session->set_flashdata('xmsg','Delete Success');
				redirect('admin/Common_controller/poojas');
			}
		}else{
			redirect('admin/Common_controller/poojas');
		}
	}

	public function bank($id = FALSE){

		if(empty($id)){

			$this->load->view('admin/bank_create');

		}else{
			$result['data'] = $this->Common_model->getAlldata('bank','*',array('bank_id' => $id));

			$this->load->view('admin/bank_create',$result);
		}

	}
	public function create_bank($id = FALSE){

		$this->form_validation->set_rules('name','Name','required');
		$this->form_validation->set_rules('bank','Bank','required');
		$this->form_validation->set_rules('account_number','Account Number','required');
		$this->form_validation->set_rules('branch','Branch','required');
		$this->form_validation->set_rules('ifsc_code','IFSC Code','required');

		$id = $this->input->post('id');

			if(empty($id)){

				$data = array(

						'name'			 => $this->input->post('name'),
						'bank'			 => $this->input->post('bank'),
						'account_number' => $this->input->post('account_number'),
						'branch' 		 => $this->input->post('branch'),
						'ifsc_code' 	 => $this->input->post('ifsc_code'),
						'status'		 => 1

						);
				$id = $this->Common_model->insertData('bank',$data);

				if($id){

					$this->session->set_flashdata('xmsg','Success');
					redirect('admin/Common_controller/bank');
				}else{
					$this->session->set_flashdata('xmsg','Failed ! Please Try some time later');
					redirect('admin/Common_controller/bank');
				}

			}else{
				$data = array(

						'name'			 => $this->input->post('name'),
						'bank'			 => $this->input->post('bank'),
						'account_number' => $this->input->post('account_number'),
						'branch' 		 => $this->input->post('branch'),
						'ifsc_code' 	 => $this->input->post('ifsc_code'),
						'status'		 => 1

						);
				$id = $this->Common_model->update_data('bank',$data);

				if($id){

					$this->session->set_flashdata('xmsg','Success');
					redirect('admin/Common_controller/bank_details');
				}else{
					$this->session->set_flashdata('xmsg','Update Success');
					redirect('admin/Common_controller/bank_details');
				}
			}
	}
	public function bank_details($id = FALSE){

		$result['data'] = $this->Common_model->getAlldata('bank','*');
		$this->load->view('admin/bank_view',$result);
	}
	public function bank_delete($id = FALSE){

		if($id){

			$ids = $this->Common_model->delete('bank',array('bank_id' =>$id));
			if($ids){

				$this->session->set_flashdata('xmsg','Delete Success');
				redirect('admin/Common_controller/bank_details');
			}
		}
	}
	public function booking_delete($id = False){
        if($id){

            $data = $this->Common_model->getAlldata('booking_details','*',array('booking_id' => $id));
            $path =  $data->path;

            if(!empty($path)){
            	$dir = getcwd();
            	if(file_exists($dir . "/uploads/".$path)){
            		if(unlink($dir."/uploads/".$path)){
            			$this->Common_model->delete('booking_details',array('booking_id' => $id));
            			$this->session->set_flashdata('xmsg' ,'Delete Success');
            			redirect('admin/Common_controller/');
            		}
            	}
            }else{
            	$this->Common_model->delete('booking_details',array('booking_id' => $id));
            	$this->session->set_flashdata('xmsg' ,'Delete Success');
            	redirect('admin/Common_controller/');
            }
        }
    }

}
