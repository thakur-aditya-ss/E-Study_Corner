<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
    <link href="<?php echo base_url('public/assets/css/adminstyle.css');?>" rel="stylesheet" />

    <!-- jQuery library -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>

    <!-- Popper JS -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
	
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <!-- Latest compiled JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Welcome</title>
	<script>
$(document).ready(function(){
	var x=$("#presponse").text().trim();
	if(x.length>0)
		$("#presponse").fadeIn(150).delay(2500).fadeOut(1000);
});
</script>
</head>

<body>
    <div class="container-fluid">
        <!-- Header Start -->
        <div class="row" style="background:#4d4848">
            <div class="col-sm-2 text-center">
                <img src="<?php echo base_url('public/assets/images/logo2.jpeg');?>" width="55%">
            </div>
            <div class="col-sm-10 h1 text-center  mt-4" style="color:#fda823;">
            Welcome to Admin Zone
            </div>
        </div>
        <!-- Header End -->
        <!-- Body -->
        <div class="row" style="min-height: 580px;">
            <!-- Sidebar Start -->
            <div class="col-sm-2 pt-4 pb-3 " style="background:#dbf7fb;">

                <!-- A vertical navbar -->
                <nav class="navbar " style="background:;">

                    <!-- Links -->
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" style="font-size:20px;" href="<?php echo base_url('admin/dashboard');?>"> <i class="bi bi-house-door"></i> Dashboard</a>
                        </li>
                        
                      
                        <li class="nav-item">
                            <a class="nav-link" style="font-size:20px;" href="<?php echo base_url('admin/studymaterial');?>"> <i class="fa-solid fa-book"></i>Study Materials</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" style="font-size:20px;" href="<?php echo base_url('admin/uploadassignment');?>"> <i class="fa-solid fa-upload"></i>Assignment</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link"style="font-size:20px;" href="<?php echo base_url('admin/viewstudents');?>"> <i class="fa-sharp fa-solid fa-graduation-cap"></i>Student Mgmt</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" style="font-size:20px;" href="<?php echo base_url('admin/events');?>"> <i class="fa-solid fa-bell"></i>Notification Mgmt</a>
                        </li>
                       
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" style="font-size:20px;" href="#" id="navbardrop" data-toggle="dropdown">
                              <i class="fa-solid fa-reply"></i>  Response Mgmt
                            </a>
							
                            <div class="dropdown-menu">
							    <a class="dropdown-item" href="<?php echo base_url('admin/sendemail');?>">Send Email</a>
                                <a class="dropdown-item" href="<?php echo base_url('admin/viewenquiry');?>">Enquiry Mgmt</a>
                           
                                
								 <a class="dropdown-item" href="<?php echo base_url('admin/assignment');?>">Assignment Mgmt</a>
								  <a class="dropdown-item" href="<?php echo base_url('admin/viewfeedbacks');?>">Feedback Mgmt</a>
                            </div>
                        </li>
						                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" style="font-size:20px;" href="#" id="navbardrop" data-toggle="dropdown">
                               <i class="fa-solid fa-gear"></i> Settings
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="<?php echo base_url('admin/changepass');?>">Change Password</a>
                                <a class="dropdown-item" href="<?php echo base_url('login');?>">Logout</a>
                         
                            </div>
                        </li>
                    </ul>

                </nav>
            </div>
            <!-- Sidebar END -->
