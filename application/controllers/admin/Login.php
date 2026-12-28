<?php
   defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	function __construct(){

		 parent::__construct();
         $this->load->helper('form');
         $this->load->helper('url');
         $this->load->library('form_validation');
         $this->load->model('Login_model');
         $this->load->model('Common_model');

	}
	public function index(){
		$this->load->view('admin/login');
	}

	public function loginfun()
	{
		$data = $this->session->userdata('logged_in');

		$this->form_validation->set_rules('username','Username','required');
		$this->form_validation->set_rules('password','Password','required');
		if($this->form_validation->run() == true){
			 $log_datadata = array(
							'username' => $this->input->post('username'),
							'password' => $this->input->post('password')
						); 
			$data = $this->Login_model->logindata('login',$log_datadata);

			if(!empty($data)){

				if($data->log_id ==1 || $data->log_id ==2){

					if($data->log_id ==1){

						$type = "developer";

					}elseif($data->log_id ==2){

						$type = "admin";
					}

					$this->session->set_userdata(array(

									'login_id'	=> $data->log_id,
									'user_name' => $data->user_name,
									'type' 		=> $type,
									'status'	=> $data->status,
									'logged_in'	=> TRUE

									));
					redirect('admin/common_controller/index');

				}else{
					$this->session->set_flashdata('xmsg','Login Failed');
					redirect('admin/Login');
				}
			}else{
					$this->session->set_flashdata('xmsg','Login Failed');
					redirect('admin/Login');
				}
		}
		else{
			$this->session->set_flashdata('xmsg','validation Error');
			redirect('admin/Login');
		}
	}
	public function logout(){
        $user_data = $this->session->all_userdata();
        foreach ($user_data as $key => $value) {
            if ($key != 'session_id' && $key != 'ip_address' && $key != 'login_id' && $key != 'email') {
                $this->session->unset_userdata($key);
            }
        }
        $this->session->sess_destroy();
        redirect('admin/login');
    }
    public function forget_password(){
        $this->load->view('admin/forget_password');
       
    }
    public function change_password(){
        
        $email = $this->input->post('username');
        $data= $this->Common_model->getAlldata('login','*',array('user_name' => $email));
    
        if($data->log_id > 0){
            
            $message = '
                <div style="width:50%;margin:0 auto; float: none; border:1px #ddd solid">
                    <div style="width:100%; background:#190047; color:#fff; height:50px">
                        <h3 style="text-align:center;display:block;padding-top:15px;">FORGET PASSWORD</h3>
                    </div>
                    <div style="padding:30px">
                        <h4>HI@'.$email.'</h4>
                        <p style="margin-top:20px">We got a request to your ananthankavu admin password</p>
                        
                        <a style="border-radius: 5px;color: #fff; background: #ff7c0a; padding: 10px;margin-top: 30px;display: block;text-align:center;text-decoration: none;cursor: pointer;width: 35%;"
                        href="https://ananthankavu.org/admin/signup_verify/index/'.md5($data->log_id)."/".md5($data->user_name)."/".md5($data->password).'">RESET PASSWORD</a></div>
                        
                    </div>
                </div> ';
                
            $config = array(
                      
                      'mailtype' => 'html',
                      'charset' => 'iso-8859-1',
                      'wordwrap' => TRUE
                    );
           
           
            $this->load->library('email', $config);
            $this->email->set_newline("\r\n");
            $this->email->from($email);
            $this->email->to('nisamvp10@gmail.com');
            $this->email->subject('Reset Password');
            $this->email->message($message);
            if($this->email->send()){
                
                $this->session->set_flashdata('xmsg','Please Check your mail');
                redirect('admin/login');
            }
            else{
                 $this->session->set_flashdata('xmsg','Sothing Error ! Please Try some time later');
                redirect('admin/login');
            }
        }
        else{
            $this->session->set_flashdata('xmsg','Email address canot valid');
            redirect('admin/forget_password');
        }
       
    }

}





