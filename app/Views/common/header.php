<html>
<head>
<title>Welcome to E-StudyCorner</title>
<meta name='viewport' content='width=device-width, intial-scale=1'>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url('public/assets/css/common.css');?>"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
a:hover
{
	background-color:white;
}
</style>
</head>
<body>
<div id="outer" class="container-fluid ">
<div id="header " class="row" style="background-color:#007500;">
<div class="col-sm-6" style="min-height:40px;padding-top:12px;padding-bottom:12px;" >
<span class="glyphicon glyphicon-envelope" style="color:white;"></span> <span style="font-size:20px; color:white;">Email:-hr@mykss.in</span> &nbsp;&nbsp;
 <span class="glyphicon glyphicon-phone" style="color:white;"></span><span  style="font-size:20px; color:white;"> Contact No:984527453</span></div>
<div class="col-sm-6" style="min-height:40px;padding-top:12px;padding-bottom:12px;font-size:20px; color:white;">Follow us On:- 
<a href="https://www.facebook.com"><i class='fab fa-facebook' style="color:white;"></i></a>&nbsp;
<a href="https://www.linkedin.com"><i class='fab fa-linkedin'style="color:white;"></i></a>&nbsp;
<a href="https://www.twitter.com"><i class='fab fa-twitter'style="color:white;"></i></a>&nbsp;

</div>
</div>
<div id="menu" class="row">

<nav class="navbar navbar-inverse" style="background-color: white; border-radius:0px; border:0px; margin:0px;">
  <div class="container-fluid">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
    <img src="<?php echo base_url('public/assets/images/lo.png');?>" height="80px" width="180px"/>
    </div>
    <div class="collapse navbar-collapse" id="myNavbar">
      <ul class="nav navbar-nav">
        <li class=""><a href="<?php echo base_url();?>" style="color:navy;font-size:22px;margin-top:7%;margin-bottom:7%;margin-left:23px;"> <i class="fa-solid fa-house-chimney"></i> Home</a></li>
        <li><a href="<?php echo base_url('vision');?>" style="color:navy;font-size:22px;margin-top:7%;margin-bottom:7%;margin-left:23px;">
		<i class="fa fa-graduation-cap"style="color:navy;"></i> Vision</a></li>
				<li class="dropdown">
        <a class="dropdown-toggle" data-toggle="dropdown" href="#" style="color:navy;font-size:22px;margin-top:5%;margin-bottom:7%;margin-left:23px;background:none;"> <i class="fas fa-registered" style="color:navy;background-color:white;"></i> Registration
        <span class="caret"></span></a>
        <ul class="dropdown-menu">
          <li><a href="<?php echo base_url('benefits');?>"style="color:navy;font-size:22px;">Benefits for you</a></li>
          <li><a href="<?php echo base_url('newstudent');?>" style="color:navy;font-size:22px;">New Student</a></li>
                  </ul>
      </li>
          <li><a href="<?php echo base_url('contact');?>" style="color:navy;font-size:22px;margin-top:5%;margin-bottom:8%;margin-left:23px;"> <i class="fa-solid fa-phone" style="color:navy;"></i> Contact Us</a></li>
      </ul>
      <ul class="nav navbar-nav">
        <li><a href="<?php echo base_url('login');?>" style="color:navy;font-size:22px;margin-top:7%;margin-bottom:7%;margin-left:23px;"> <i class="fa-solid fa-right-to-bracket"></i>
 Login</a></li>
      </ul>
    </div>
  </div>
</nav>
</div>
<!-- Trigger the modal with a button -->
<button type="button" id="btnenq" class="btn btn-info" data-toggle="modal" data-target="#myModal">Enquiry</button>

<!-- Modal -->
<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Enquiry</h4>
		<p id="pres" class="text-center h3 bg-warning text-dark"></p>
      </div>
      <div class="modal-body">
	  <label>Name</label>
<input type="text" placeholder="Enter Name" id="enqname" class="form-control"/>
	  <label>Email</label>
		<input type="email" placeholder="Enter EmailId" id="enqmail" class="form-control"/>
			  <label>Mobile No</label>
		<input type="number" placeholder="Enter Mobile Number" id="enqmob" class="form-control"/>
			  <label>Message</label>
		<textarea placeholder="Message" id="enqmsg" class="form-control" rows="5" style="resize:none;"></textarea>
      </div>
      <div class="modal-footer">
	  <button type="button" class="btn btn-success" id="btnsendenq">Send Enquiry</button>
        <button type="button" id="btnclose"class="btn btn-danger"data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
<script>
$(document).ready(function(){
	$("#btnsendenq").click(function(){
		var name=$("#enqname").val().trim();
		var email=$("#enqmail").val().trim();
		var mob=$("#enqmob").val().trim();
		var message=$("#enqmsg").val().trim();
		var obj={Name:name,Email:email,MobNo:mob,Message:message};
		$.ajax({
			type:"POST",
			url:"<?php echo base_url('saveenquiry');?>",
			data:obj,
			dataType:"json",
			success:function(result) {
				if(result=="SUCCESS")
				{
					$("#pres").fadeIn(200).text("Your enquiry saved successfully.").fadeOut(6000,
					function(){
						$("#btnclose").trigger("click");
					});
				}
				else
				{
					$("#pres").fadeIn(200).text("Sorry! we are unable to save this enquiry.").fadeOut(6000);
				}
			}
		});
	});
});
</script>
<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/631c3b8b54f06e12d893d6ca/1gcj4h788';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->