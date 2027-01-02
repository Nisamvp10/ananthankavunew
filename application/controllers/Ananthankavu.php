<?php
   defined('BASEPATH') OR exit('No direct script access allowed');

class Ananthankavu extends CI_Controller {

	function __construct(){

		parent::__construct();
        $this->load->helper('form');
        $this->load->helper('url');
        $this->load->library('form_validation');
        $this->load->model('Common_model');
        $this->load->model('Upload_image_model');
        $this->load->helper('captcha');
        $this->load->model('Site_settings','publicSettings');
        $this->load->vars(['site'=>html_escape($this->publicSettings->values())]);
	}

	public function index()
	{
		$result['event'] = $this->Common_model->getAlldata('events','*');
		$result['slider'] = $this->Common_model->getAlldata('slider','*');
		$result['news'] = $this->Common_model->getAlldata('scroll','*');

		$this->load->model('Temple_video_model','videosModel');
        $this->load->model('Panel_model','panel');
        $result['features']=$this->panel->features();
        $result['films']=$this->videosModel->cards();
        $this->load->view('index',$result);
	}
	public function about()
	{
		$this->load->view('about');
	}
	public function booking()
	{
	    $vals = array(
            'img_path'   => './captcha/',
            'img_url'    => base_url('captcha/'),
            'img_width'  => 150,
            'img_height' => 50,
            'expiration' => 7200,
            'word_length' => 4,
            'font_size'   => 30,
            'colors' => array(
                'background' => array(255, 255, 255), // white
                'border'     => array(255, 255, 255), // optional
                'text'       => array(0, 0, 0),       // black
                'grid'       => array(220, 220, 220)  // light grey lines
            )
        );
        
        $captcha = create_captcha($vals);
		$result['data'] = $this->Common_model->getAlldata('bank','*');
		$result['poojas'] = $this->Common_model->getAlldata('pooja','*');
		$this->session->set_userdata('captcha_word', $captcha['word']);

        // Pass captcha image to view
        $result['captcha_img'] = $captcha['image'];

		$this->load->view('booking',$result);
	}
	public function booking_detail(){

        $booking = [];
        foreach (['name','email','age','star','phone','country','pooja','date','address','message'] as $field) {
            $value = $this->input->post($field);
            $booking[$field] = is_string($value) ? trim($value) : '';
        }
        if ($booking['pooja'] === '__custom') {
            $custom = $this->input->post('custom_pooja');
            $booking['pooja'] = is_string($custom) ? trim($custom) : '';
        }
        $retry = function($message) use ($booking) {
            $this->session->set_flashdata('booking_retry', $booking);
            if (!empty($_FILES['file']['name'])) $message .= ' Please select the receipt again.';
            $this->session->set_flashdata('xmsg', $message);
            redirect('booking#book');
        };
        if ($booking['name'] === '' || $booking['pooja'] === '') {
            $retry('Please enter your name and choose a pooja.');
        }
        if (!filter_var($booking['email'], FILTER_VALIDATE_EMAIL)) {
            $retry('Please enter a valid email address.');
        }
        $captcha = $this->input->post('captcha');
        $saved = $this->session->userdata('captcha_word');
        if (!is_string($saved) || $saved === '' || !is_string($captcha) || strcasecmp(trim($captcha), $saved) !== 0) {
            $retry('Please enter the new captcha. Your details are still here.');
        }
        $this->session->unset_userdata('captcha_word');
        $path = '';
        if (isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE) {
            $receipt = $this->Upload_image_model->image_uploader();
            if (empty($receipt['file_name'])) $retry('Receipt upload failed. Use JPG, PNG or GIF.');
            $path = $receipt['file_name'];
        }
        $data = $booking;
        $data['customer_name'] = $booking['name'];
        $data['ph'] = $booking['phone'];
        unset($data['name'], $data['phone']);
        $data['path'] = $path;
        $data['receipt'] = '';
        $data['status'] = 0;
        $id = $this->Common_model->insertData('booking_details',$data);
        if ($id) {
            $safe = array_map(static function($value) {
                return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            }, $booking);
            $name = $safe['name'];
            $email = $safe['email'];
            $age = $safe['age'];
            $date = $safe['date'];
            $country = $safe['country'];
            $pooja = $safe['pooja'];
            $phone = $safe['phone'];
            $message = $safe['message'];
            $address = $safe['address'];
            $config = ['mailtype'=>'html','charset'=>'utf-8'];

                    $message = '
                    <!DOCTYPE html>
                        <html>
                        <head>
                        	<title></title>
                        	<style>
                        .container {

                            width: 100%;
                            height: 100%;
                            background-color: #d4d3d3;
                            padding: 20px;

                        }

                        .listWrap {

                            height: auto;
                            width: 1000px;

                        }

                        .list {

                            list-style: none;
                            margin: 0;
                            padding: 0;
                            display: table;
                            white-space: nowrap;
                            width: 100%;

                        }

                        .list li {

                            background-color: #f0f0f0;
                            display: table-row;
                            color: #5c5c5c;

                        }

                        .list li:nth-child(odd) {

                            background-color: #f2f2f2;
                            display: table-row;
                            font-size: 9pt;
                            color: #5c5c5c;

                        }

                        .list li:nth-child(odd):hover {

                            background-color: #dadada;

                        }

                        .list li:nth-child(even) {

                            background-color: #e8e8e8;
                            display: table-row;
                            font-size: 9pt;
                            color: #5c5c5c;

                        }

                        .list li:nth-child(even):hover {

                            background-color: #dadada;

                        }

                        .list li:nth-child(1) span:first-child {

                            border-top-left-radius: 6px;

                        }

                        .list li:nth-child(1) span:last-child {

                            border-top-right-radius: 6px;

                        }


                        .list li:nth-child(1) {

                            background-color: #201c2b;
                            text-transform: uppercase;
                            font-size: 8pt;
                            font-weight: bold;
                            color: #b8b5c0;
                        }

                        .list li:nth-child(1) span {
                            border-bottom: 2px solid #7d5bbe;
                            padding: 14px;
                        }
                        .list span {

                            text-align: left;
                            display: table-cell;
                            padding: 6px;
                            vertical-align: middle;
                        }

                        .list span:nth-child(2) {

                        }</style>
                        </head>
                        <body>
                            <div class="container">
                                <div class="listWrap">

                                    <ul class="list">

                                        <li>
                                            <span>Name</span>
                                            <span>Email</span>
                                            <span>Age</span>
                                            <span>Date</span>
                                            <span>Country</span>
                                            <span>Pooja</span>
                                            <span>Phone</span>
                                            <span>Message</span>
                                        </li>
                                        <li>
                                            <span>'.$name.'</span>
                                            <span>'.$email.'</span>
                                            <span>'.$age.'</span>
                                            <span>'.$date.'</span>
                                            <span>'.$country.'</span>
                                            <span>'.$pooja.'</span>
                                            <span>'.$phone.'</span>
                                            <span>'.$message.'</span>
                                        </li>
                                    </ul>

                                </div>
                                </body>
                                </html>';

                        $dir = getcwd();
                          $this->load->library('email', $config);
                          $this->email->set_newline("\r\n");
                          $this->email->from($booking['email']);
                          $this->email->to('kumardileep703@gmail.com');
                          $this->email->subject('Ananthankavu pooja booking request');
                          $this->email->message($message);
                            if ($path !== '') $this->email->attach($dir."/uploads/".$path);
            $sent = $this->email->send();
            $this->session->set_flashdata('xmsg', $sent
                ? 'Booking request received. The temple will confirm availability.'
                : 'Request saved, but email delivery failed. Please call the temple instead of submitting again.');
            redirect('booking#book');
        }
        $retry('Unable to save your booking. Please try again.');
    }
    public function contactus(){
		$this->load->view('contactus');
	}
	public function administration(){
	    $this->load->model('Board_model','board');
        $this->load->view('administration',['members'=>$this->board->members()]);
	}

	public function send_mail(){
	    $name       = $this->input->post('name');
	    $email      = $this->input->post('email');
	    $ph         = $this->input->post('phone');
	    $sub        = $this->input->post('message');
	    $message    ='<!DOCTYPE html>
                        <html>
                        <head>
                        	<title></title>
                        	<style>
	                    .container {

                            width: 80%;
                            height: 100%;
                            background-color: #d4d3d3;
                            padding: 20px;

                        }

                        .listWrap {

                            height: auto;
                            width: 1000px;

                        }

                        .list {

                            list-style: none;
                            margin: 0;
                            padding: 0;
                            display: table;
                            white-space: nowrap;
                            width: 80%;

                        }

                        .list li {

                            background-color: #f0f0f0;
                            display: table-row;
                            color: #5c5c5c;

                        }

                        .list li:nth-child(odd) {

                            background-color: #f2f2f2;
                            display: table-row;
                            font-size: 9pt;
                            color: #5c5c5c;

                        }

                        .list li:nth-child(odd):hover {

                            background-color: #dadada;

                        }

                        .list li:nth-child(even) {

                            background-color: #e8e8e8;
                            display: table-row;
                            font-size: 9pt;
                            color: #5c5c5c;

                        }

                        .list li:nth-child(even):hover {

                            background-color: #dadada;

                        }

                        .list li:nth-child(1) span:first-child {

                            border-top-left-radius: 6px;

                        }

                        .list li:nth-child(1) span:last-child {

                            border-top-right-radius: 6px;

                        }


                        .list li:nth-child(1) {

                            background-color: #201c2b;
                            text-transform: uppercase;
                            font-size: 8pt;
                            font-weight: bold;
                            color: #b8b5c0;
                        }

                        .list li:nth-child(1) span {
                            border-bottom: 2px solid #7d5bbe;
                            padding: 14px;
                        }
                        .list span {

                            text-align: left;
                            display: table-cell;
                            padding: 6px;
                            vertical-align: middle;
                        }

                        .list span:nth-child(2) {

                        }
                        </style>
                        </head>
                        <body>
                            <div class="container">
                                <div class="listWrap">

                                    <ul class="list">

                                        <li>
                                            <span> Name           </span>
                                            <span> Email          </span>
                                            <span> Contact Number </span>
                                            <span> Message        </span>
                                        </li>
                                        <li>
                                            <span>'.$name.'</span>
                                            <span>'.$email.'</span>
                                            <span>'.$ph.'</span>
                                            <span>'.$sub.'</span>
                                        </li>
                                    </ul>

                                </div>
                                </body>
                                </html>';


                          $to = "kumardileep703@gmail.com";
                          $subject = "Online enquiry on Ananthankavu";

                          $data = $this->send_mails($to,$subject,$message,$email);
                          if($data)
                         {

            				$this->session->set_flashdata('xmsg','message Sending Success');
            				redirect('contactus');
                         }
                         else
                        {
                         //show_error($this->email->print_debugger());

				                $this->session->set_flashdata('xmsg','message Sending Failed');
				                redirect('contactus');
                        }

    	}

    	function send_mails($to,$subject,$message,$email){
    	    //echo $email;exit();
        $from=$subject."<contact@".$_SERVER['SERVER_NAME'].">";
    	$headers = "From: " . $from . "\r\n";
    	$headers .= "Reply-To: '.$email.' \r\n";
    	$headers .= "MIME-Version: 1.0\r\n";
    	$headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    	if( mail($to, $subject, $message, $headers) ){
    		return TRUE;
    	}else{
    		return FALSE;
    	}
    }

}
