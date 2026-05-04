<html>
<head>

<meta name='viewport' content='width=device-width,initial-scale=1'>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
<link rel="stylesheet" href="common.css"

<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url('public/assets/css/common.css');?>"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css"
        integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <title>Dashboard</title>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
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
        <div id="Header" class="row " style="background-color:#80cbc4;">
            <!-- LOGO -->
            <div class="col-sm-2 " style="min-height: 100px;">
                <img src="<?php echo base_url('public/assets/images/logo.png');?>" width="70%"  style="height: 100px;"/>
            </div>

            <!-- Title/Project Name -->
            
			<div class="col-sm-8  text-center "style="min-height: 100px; padding-top:25px;color:#b71c1c;">
                <h1><b>Welcome to Student Zone</b></h1>
            </div>
            <!-- Profile Pic and Username -->
			<?php
			$ses=session();
			$picname=$ses->get("photo");
			$name=$ses->get("name");
			?>
            <div class="col-sm-2 text-center text-white" style="min-height: 100px;padding-top: 5px;">
                    <img src="<?php echo base_url('public/userpics/'.$picname);?>" id="upic"/>
                <div id="uname"><?php echo $name;?></div>
            </div>
        </div>
        <!-- Header Ends -->
        <!-- Navbar Start -->
        <div class="row">
            <div class="col-sm-12" style="margin: 0px;padding: 0px;">
                <nav class="navbar navbar-expand-sm navbar-dark " style="background-color:#758ab7;">
                    <!-- Brand -->
                    <!-- Links -->
                    <ul class="navbar-nav">
                      <li class="nav-item">
                        <a class="nav-link " style="color:black;font-size:20px;" href="<?php echo base_url('/student/dashboard');?>"><i class="bi bi-house-door"></i> Dashboard</a>
                      </li>
                  
                      <li class="nav-item">
                        <a class="nav-link"  style="color:black;font-size:20px;" href="<?php echo base_url('/student/download');?>"><i class="fa-sharp fa-solid fa-circle-down"></i>
View Assignment</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" style="color:black;font-size:20px;" href="<?php echo base_url('/student/study');?>"><i class="fa-solid fa-book"></i> Study Materials</a>
                      </li>
					  <li class="nav-item">
                        <a class="nav-link" style="color:black;font-size:20px;"  href="<?php echo base_url('/student/upload');?>"><i class="fa-solid fa-upload"></i>Upload Assignment</a>
                      </li>
					  <li class="nav-item">
                        <a class="nav-link" style="color:black;font-size:20px;"  href="<?php echo base_url('/student/feedback');?>"> <i class="fa-solid fa-comments"></i> Feedback</a>
                      </li>
                  
                      <!-- Dropdown -->
                      <li class="nav-item dropdown" style="color:black;font-size:20px;" >
                        <a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown"  style="color:black;font-size:20px;">
                            <i class="bi bi-gear"></i> Setting
                        </a>
                        <div class="dropdown-menu">
                          <a class="dropdown-item" href=" <?php echo base_url('/student/myprofile');?>""><i class="bi bi-pencil"></i> My Profile</a>
                          <a class="dropdown-item" href=" <?php echo base_url('/student/changepass');?>""><i class="bi bi-key"></i> Change Password</a>
                          <a class="dropdown-item" href=" <?php echo base_url('/student/logout');?>""><i class="bi bi-box-arrow-right"></i> Logout</a>
                        </div>
                      </li>
                    </ul>
                  </nav>
            </div>
        </div>
        <!-- Navbar End -->
        
			