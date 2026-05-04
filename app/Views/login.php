<style>
#main
{
	background:url("<?php echo base_url('public/assets/images/login7.jpg');?>");
	background-size:cover;
	background-repeat:no-repeat;
}
</style>

<div id="main" class="row" style="min-height:500px; padding:25px;">
<div class="col-sm-12 text-center h1" style="color:#b54061;">Login</div>
<div class="col-sm-4"></div>
<div class="col-sm-4">
<div class="row">
<div class="col-sm-12 bg-primary" style="padding:30px; border-radius:10px; min-height:400px;background:rgba(0,101,50,.4);">
<div class="col-sm-12 h3 text-center" style="margin-bottom:20px;">
<img src="<?php echo base_url('public/assets/images/login.png');?>"width="80px" height="80px" style=""/>
<p class="text-center bg-warning text-dark h3"><?php echo session()->getFlashData("message");?>
</div>
<form action="<?php echo base_url('processlogin');?>" method="post">
<div class="row">
<div class="col-sm-3">UserType</div>
<div class="col-sm-9">
<select class="form-control" id="utype"name="utype">
<option value="">Select User Type</option>
<option value="STUDENT">Student</option>
<option value="ADMIN">Admin</option>
</select>
</div>
</div>
<div class="row" style="margin-top:20px;">
<div class="col-sm-3" style="padding-top:7px; font-size:16px">UserID</div>
<div class="col-sm-9">
<input type="text" id="userid" name="userid"class="form-control"/>
</div>
</div>
<div class="row" style="margin-top:20px;">
<div class="col-sm-3" style="padding-top:7px; font-size:16px">Password</div>
<div class="col-sm-9">
<input type="password" id="pass" name="pass"class="form-control"/>
</div>
</div>
<div class="row" style="margin-top:20px;">
<div class="col-sm-3"></div>
<div class="col-sm-9">
<input type="submit" value= "Login" class="btn btn-block btn-success"/>
</div>
</div>
<div class="row"style="margin-top:20px;">
<div class="col-sm-3"></div>
<div class="col-sm-9"><a class="btn btn-info btn-lg" data-toggle="modal" data-target="#forgetpassmodal">Forget Password?</a>
</div>
</div>
</form>
</div>
</div>
</div>
</div>
<!-- Forget Password Modal -->

<!-- Modal -->
<div id="forgetpassmodal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Forget Password</h4>
      </div>
      <div class="modal-body">
	  <label>Email ID</label>
        <input type="email" class="form-control" placeholder="Enter your Registered EmailID" name="uid" id="uid"/>
		<!--<label>User Type</label>
		<select class="form-control" name="utype" id="utype">
		<option value="">Select User Type</option>
		<option value="Client">Client</option>
		<option value="Staff">Staff</option>
        </select>-->
		<button id="btnsendotp"class="btn btn-block btn-success"data-toggle="modal" style="margin-top:20px;">Send OTP</button>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
<!-- Verify Modal-->
<!-- Modal -->
<div id="verifymodal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Modal Header</h4>
      </div>
      <div class="modal-body">
	  <label>Enter OTP</label>
        <input type="text" placeholder="Enter OTP" id="otp" name="otp" class="form-control"/>
		<button id="btnverify" class="btn btn-block btn-success" style="margin-top:20px;" data-toggle="modal">Verify OTP </button>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
<!-- New Password Modal-->
<!-- Modal -->
<div id="newpassmodal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Create New Password</h4>
      </div>
      <div class="modal-body">
	  <label>Enter New Password</label>
        <input type="password" id="npass" name="npass" class="form-control" placeholder="Enter New Password"/>
		<label>Confirm New Password</label>
		<input type="password" id="confpass" name="confpass" class="form-control" placeholder="Confirm  New Password"/>
		<button class="btn btn-block btn-success" id="btnchangepass" style="margin-top:20px;">Change Password </button>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>

<script>
$(document).ready(function(){
	//to send OTP
	$("#btnsendotp").click(function(){
		var userid=$("#uid").val();
	var obj={uid:userid};
		$.ajax({
			type:"POST",
			url:"<?php echo base_url('verifyemail');?>",
			data:obj,
			dataType:"json",
			success:function(result) {
				if(result=="SUCCESS")
				{
					//msg="OTP sent successfully.";
					$("#forgetpassmodal").modal('hide');
					$("#verifymodal").modal('show');
				}
				else
				{
					msg="Invalid emailid. This emailid is not registered with us.";
					alert(msg);
				}
				
			}
		});
});
//to Verify OTP
	$("#btnverify").click(function(){
		var userid=$("#uid").val();
		var otp=$("#otp").val();
	var obj={uid:userid, code:otp};
		$.ajax({
			type:"POST",
			url:"<?php echo base_url('verifyotp');?>",
			data:obj,
			dataType:"json",
			success:function(result) {
				if(result=="SUCCESS")
				{
					//msg="OTP sent successfully.";
					
					$("#verifymodal").modal('hide');
					$("#newpassmodal").modal('show');
				}
				else
				{
					msg="Invalid OTP. Please try-again.";
					alert(msg);
				}
			}
				});
});
//to set new password
	$("#btnchangepass").click(function(){
		var userid=$("#uid").val();
		var pass=$("#npass").val();
		var confpass=$("#confpass").val();
		if(pass==confpass)
		{
	var obj={uid:userid, npass:pass};
		$.ajax({
			type:"POST",
			url:"<?php echo base_url('newpass');?>",
			data:obj,
			dataType:"json",
			success:function(result) {
				msg="";
				if(result=="SUCCESS")
				{
					//msg="Password changed successfully.";
					$("#newpassmodal").modal('hide');
					msg="your password changed successfully.";
				}
				else
				{
					msg="Invalid OTP. Please try-again.";
				}
					alert(msg);
				}
				});
		}
		else{
			alert("Password and confirm password must be same.");
		}			
});

});
		
</script>