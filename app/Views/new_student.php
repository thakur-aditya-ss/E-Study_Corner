<style>
.controls .form-control
{
	margin-top=15px;
}
#main
{
	background:url("<?php echo base_url('public/assets/images/reg1.jpg');?>");
	background-size:cover;
	background-repeat:no-repeat;
}
</style>
<script>
$(document).ready(function(){
	var x=$("#presponse").text().trim();
	if(x.length>0)
		$("#presponse").fadeIn(150).delay(2500).fadeOut(1000);
});
</script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<div id="main" class="row">
<div class="col-sm-2"></div>
<div class="col-sm-8" style="background:rgba(45,54,142,.6); margin-top:40px;padding-top:20px;
min-height:400px; margin-bottom:40px;">
<div class="col-sm-1"></div>
<div class="col-sm-10">
<h1 class="text-center" style="color:#b71c1c;" >Student Registration</h1>
<hr>
<p id="presponse"class="bg-warning text-danger text-center h4" style="min-height:40px; width:100%;padding:10px; display:none;"><?php echo session()->getflashdata('message');?></p>
<form action="<?php echo base_url('saveragistration');?>" method="post" enctype="multipart/form-data">
<div class="row controls">
<div class="col-sm-6">
<input type="text" name="Name" id="Name" placeholder="Name" class="form-control"/>
</div>
<div class="col-sm-6">
<span class="form-control">
Gender:<input type="radio"name="Gender" value="Male" checked="true"/>Male
:<input type="radio"name="Gender" value="Female"/>Female
</span>
</div>
</div>
<br>
<div class="row controls">
<div class="col-sm-6">
<select name="Course" id="Course" class="form-control">
<option value="">Select Course</option>
<option>Diploma</option>
<option>B.tech</option>
<option>IT</option>
<option>BBA</option>
</select>
</div>
<div class="col-sm-6">
<select name="Year" id="Year" class="form-control">
<option value="">Select Year</option>
<option>1st Year</option>
<option>2nd Year</option>
<option>3rd Year</option>
<option>4th Year</option>
</select>
</div>
</div>
<br>
<div class="row controls">
<div class="col-sm-6">
<textarea type="text" name="College" id="College" class="form-control" placeholder="College Name"></textarea>
</div>
<div class="col-sm-6">
<span class="form-control" style="width:340px;height:55px;">
Upload Photo:<input type="file" name="Photo" id="Photo" />
</span>
</div>
</div>
<br>
<div class="row controls">
<div class="col-sm-6">
<input type="email" name="Email" id="Email" placeholder="Email-Id" class="form-control"/>
</div>
<div class="col-sm-6">
<input type="number" name="Contact" id="Contact" placeholder="Contact No" class="form-control"/>
</div>
</div>
<br>
<div class="row controls">
<div class="col-sm-6">
<input type="password" name="Pass" id="Pass" placeholder="Password" class="form-control" />
</div>
<div class="col-sm-6">
<input type="password" name="ConfPass" id="ConfPass" placeholder="Confirm Password"
class="form-control" />
</div>
</div>
<br>
<div class="row controls">
<div class="col-sm-6">
            <div class="g-recaptcha" 
                data-sitekey="6LdELbEhAAAAAJmSe7gaEX_rQmfhhPHAWy0LvNPC">
            </div>
</div>
<div class="col-sm-6">

</div>
</div>
<br>
<div class="row controls">
<div class="col-sm-6">
<input type="submit" name="BtnRegister" id="BtnRegister"
class="btn btn-success btn-block" value="Register Now" />
</div>
<div class="col-sm-6">
<input type="reset" name="BtnReset" id="BtnReset"  class="btn btn-danger btn-block" />
</div>
</div>
</form>
</div>
</div>
</div>