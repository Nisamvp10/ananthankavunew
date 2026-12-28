<?php 
session_start();

error_reporting(0);
if(isset($_POST['book_now'])){

 $target_dir = "mail-images/";
    // echo   $target_file = $target_dir . basename($_FILES["receipt"]["name"]);

	$name = $_POST['name'];
	$email = $_POST['email'];
	$age = $_POST['age'];
	$star = $_POST['star'];
	$date = $_POST['date'];
	$country = $_POST['country'];
	$phone= $_POST['phone'];
	$pooja = $_POST['pooja'];
	$message= $_POST['message'];


	if(!empty($name && $email && $age && $star && $date && $country && $phone && $pooja && $message)){


				$allowdtypes=array("jpeg","pdf","jpg","png","txt","doc","text");
				//$files=array();
				$errors= array();
					  $file_name =time().basename($_FILES['receipt']['name']);
					  $image_name_replace=str_replace(' ', '_', $file_name);
					  $target_file=$target_dir.$image_name_replace;
				      $file_size =$_FILES['receipt']['size'];
				      $file_tmp =$_FILES['receipt']['tmp_name'];
				      $file_type=$_FILES['receipt']['type'];
				      $path_parts =pathinfo($file_name);
				      $ext=$path_parts['extension'];

				       $file_ext=strtolower(end(explode('.',$_FILES['receipt']['name'])));
      
				     // $expensions= array("jpeg","jpg","png");
				      
				      if(in_array($file_ext,$allowdtypes)=== false){
				         $errors[]="extension not allowed, please choose a JPEG or PNG file.";
				        // print_r(  $errors);
				      }

      					// $file_ext=strtolower(end(explode('.',$_FILES['receipt']['name'])));
				    //  move_uploaded_file(filename, destination)
				       if(empty($errors)==true){
				         move_uploaded_file($file_tmp,"mail-images/".$image_name_replace);
				         //echo "Success";
				      }else{
				         print_r($errors);
				      }


				$_SESSION["favcolor"] ="blue";

				$to="kumardileep703@gmail.com";//kumardileep703@gmail.com
				$subject="Online pooja booking on Ananthakavu";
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
											<th>Age</th>
											<th>Star</th>
											<th>Booking Date</th>
											<th>Country</th>
											<th>Contact No</th>
											<th>Pooja</th>
										</tr>
										</thead>
										<tr>
											<td>'.$name.'</td>
											<td>'.$email.'</td>
											<td>'.$age.'</td>
											<td>'.$star.'</td>
											<td>'.$date.'</td>
											<td>'.$country.'</td>
											<td>'.$phone.'</td>
											<td>'.$pooja.'</td>
											
										</tr>
									</table>
									<div class="receipt" style="width:200px; height:200px border:1px red solid">
										<!-- <img src="pdf/mysql_tutorial.pdf"> -->
										 <img src="http://ananthankavu.org/contact/'.$target_file.'?zoom=50" download width="100%" height="auto" style="border: none; ">
										 	
										 </img>

									</div>
									<div class="receipt">
									<p>Message</p>
									    '.$message.'
									</div>
							</div>
					</body>
					</html>
							';
						//	echo 'http://owebso.com/'.$target_file;

						$headers  = 'MIME-Version: 1.0' . "\r\n";
                        $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

							// More headers
							$headers .= 'From:Ananthankavu Temple' . "\r\n";
							$headers .= 'Cc: owebsogroup@gmail.com' . "\r\n";


							if (mail($to, $subject, $message,$headers)) {
								    header("Location:booking.php");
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
                                            			<h5>Booking Details</h5>
                                            		</div>
                                            	</div>
                                            		<h4>HELLO '.$name.'</h4>
                                            		<p class="cnt">This is for conformation message from Hindu Temple <br>
                                            
                                            			We have received your Booking Pooja and will respond to you within 24 hours. For urgent enquiries please call us on one of the telephone number:9567788887.
                                            
                                            
                                            		</p>
                                            		<h1>Thank you</h1>
                                            
                                            		<div class="divider">
                                            			<img src="http://owebso.com/contact/images/4412476_orig.png">
                                            
                                            			<div class="order">
                                            				<h3>Order Details</h3>
                                            				<form>
                                            					<table>
                                            						<!-- <tr>
                                            							<th>Detail</th><th></th><th>Amount</th>
                                            						</tr> -->
                                            						<tr>
                                            							<td>Pooja</td><td>:</td><td>'.$pooja.'</td>
                                            						</tr>
                                            						<tr>
                                            							<td>Booking Date</td><td>:</td><td>'.$date.'</td>
                                            						</tr>
                                            						<tr>
                                            						</tr>
                                            					</table>
                                            				</form>
                                            			</div>
                                            				
                                            
                                            		</div>
                                            	</div>
                                            </div>
                                            </body>
                                            
                                            <script>
                                            function myFunction() {
                                                window.print();
                                            }
                                            </script>
                                            </html>';
                                            	$headers = "MIME-Version: 1.0" . "\r\n";
							$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

							// More headers
							$headers .= 'From: <owebso.com>' . "\r\n";
							$headers .= 'Cc: owebsogroup@gmail.com' . "\r\n";

                                            if(mail($to,$subject,$message,$headers)){
                                                
                                            }
							}
							else{
							    header("Location:booking.php");
									$_SESSION['favcolor']="Message sending  Failed";
							}

				//redirect('booking.php');
				//header("Location:booking.php");
				//<button id="button" onclick="myFunction()">Print this page</button>
			
		
	}
	else{
	    header("Location:booking.php");
		$_SESSION['favcolor']="validation Failed";
		
	}

}
?>
