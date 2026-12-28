<?php 
session_start();

//error_reporting(0);
if(isset($_POST['send'])){

 //$target_dir = "mail-images/";
    // echo   $target_file = $target_dir . basename($_FILES["receipt"]["name"]);

	$name = $_POST['name'];
	$email = $_POST['email'];

	$phone= $_POST['phone'];
	$message= $_POST['message'];


	if(!empty($name && $email && $phone && $message)){



				$to="kumardileep703@gmail.com";
				$subject="Online enquery on ananthankavu";
				$message='<!DOCTYPE html>
					<html>
					<head>
						<title></title>
						<style type="text/css" rel="stylesheet">
						.head{
							background-image:url("http://owebso.com/contact/images/om.jpg");
							width:80%;
							margin:0 auto;
							padding:0;
							float:none;
						}
						.title{
							padding: 10px;
							text-align: center;
							color: #fff;
						}
						.title h5{
							text-align: left;
						}
						.container{
							width:80%;
							margin:0 auto;
							padding:0;
							float:none;
						}
						.container form , table{
							width: 100%;
							padding: 0;
							margin-top: 20px;

						}
						.container table, th, td {
						    border: 1px solid black;
						}
						.receipt{
							margin:20px 0 0 0;
							padding: 0;
							width: 50%;
							float:left;
							
						}
						.receipt img ,iframe{
							margin:20px 0 0 0;
							padding: 0;
						}
						</style>
					</head>
					<body styl="border:1px blue solid; display:block">
							<div class="head">
								<div class="title">
									<h2>Hindu Temple</h2>
									<h5>Booking Details</h5>
								</div>
							</div>
							<div class="container">
								<form>
									<table>
										<thead>
											<tr>
											<th>Name</th>
											<th>Email</th>
											<th>Contact No</th>
											<th>Message</th>
										</tr>
										</thead>
										<tr>
											<td>'.$name.'</td>
											<td>'.$email.'</td>
											<td>'.$phone.'</td>
											<td>'.$message.'</td>
											
										</tr>
									</table>
									
								</div>
					</body>
					</html>
							';
						//	echo 'http://owebso.com/'.$target_file;

							$headers = "MIME-Version: 1.0" . "\r\n";
							$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

							// More headers
							$headers .= 'From: <owebso.com>' . "\r\n";
							$headers .= 'Cc: owebsogroup@gmail.com' . "\r\n";


							if (mail($to, $subject, $message,$headers)) {
							   
								    header("Location:contactus.php");
									$_SESSION['favcolor']="Message sent successfully ";
									
									$to="$email";
									$suject="This is conformation mail from Hindu Temple";
									$message='<!DOCTYPE html>
                            					<html>
                            					<head>
                            						<title></title>
                            						<style type="text/css">
                                            	.head{
							                        background-image:url("http://owebso.com/contact/images/om.jpg");
                                            		width:100%;
                                            		margin:0 auto;
                                            		padding:0;
                                            		float:none;
                                            	}
                                            	.title{
                                            		padding: 10px;
                                            		text-align: center;
                                            		color: #fff;
                                            	}
                                            						.title h5{
                                            		text-align: left;
                                            	}
                                            	.tnx{
                                            		width: 50%;
                                            		margin: 0 auto;
                                            		float: none;
                                            		background: #ddd;
                                            		padding: 30px;
                                            	}
                                            	.container2{
                                            		width: 95%;
                                            		margin: 0 auto;
                                            		float: none;
                                            		background: #fff;
                                            		padding-bottom: 20px;
                                            			}
                                            	.container2 h4{
                                            		text-transform: capitalize;
                                            		text-align: center;
                                            		padding:10px 5px;
                                            	}
                                            	.container2 h1{
                                            		font-size: 44px;
                                            		color: orange;
                                            		text-align: center;
                                            		font-family: arial;
                                            	}
                                            	.divider{
                                            	width: 80%;
                                                margin: 0 auto;
                                                float: none;
                                                display: block;
                                            	}
                                            	.divider img{
                                            		width: 100%;
                                            	}
                                            	#button{
                                            		width: 50%;
                                            		margin: 10px auto;
                                            		float: none;
                                            		padding: 6px;
                                            		border-radius: 5px;
                                            		color:#fff;
                                            		background: blue;
                                            		display: block;
                                            	}
                                            	.cnt{
                                            		text-align: center;
                                            		padding:8px;
                                            	}
                                            </style>
                                            </head>
                                            <body>
                                            <div class="tnx">
                                            	
                                            	<div class="container2">
                                            		<div class="head">
                                            		<div class="title">
                                            			<h2>Hindu Temple</h2>
                                            			<h5>Confirmation Message</h5>
                                            		</div>
                                            	</div>
                                            		<h4>HELLO '.$name.'</h4>
                                            		<p class="cnt">This is for conformation message from Hindu Temple <br>
                                            
                                            			We have received your mail and will respond to you within 24 hours. For urgent enquiries please call us on one of the telephone number:9567788887.
                                            
                                            
                                            		</p>
                                            		<h1>Thank you</h1>
                                            
                                            		</div>
                                            	</div>
                                            </div>
                                            </body>
                                            
                                            
                                            </html>';
                                            	$headers = "MIME-Version: 1.0" . "\r\n";
							$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

							// More headers
							$headers .= 'From: <owebso.com>' . "\r\n";
							$headers .= 'Cc: owebsogroup@gmail.com' . "\r\n";

                                            if(mail($to,$subject,$message,$headers)){
                                                 header("Location:contactus.php");
									$_SESSION['favcolor']="Message sent successfully ";
                                            }
							}
							else{
							    header("Location:contactus.php");
									$_SESSION['favcolor']="Message sending  Failed";
							}

				//redirect('booking.php');
				//header("Location:booking.php");
				//<button id="button" onclick="myFunction()">Print this page</button>
			
		
	}
	else{
	    header("Location:contactus.php");
		$_SESSION['favcolor']="validation Failed";
		
	}

}
?>
