      <style>
    .form-control
    {
        margin: 30px 0px;
    }
#main
{
	background:url("<?php echo base_url('public/assets/images/pass.jpeg');?>");
	background-size:cover;
	background-repeat:no-repeat;

}
	</style>
 <div class="row" style="min-height:400px; background-color:#bfe6e1;">
            <div class="col-sm-4"></div>
            <div class="col-sm-4">
                <div class="row" style="margin:15% 0% 15% 0%;" >
                    <!-- Change Password Box -->
                    <div class="col-sm-12 bg-rgba" id="changebox" style="padding:30px; border-radius:7px; min-height:400px;background:rgba(45,54,142,.6);">
                        <h1 class="text-center text-white "><u>Change Password</u></h1>
						<p class="text-center"> <p id="presponse"class="bg-warning text-danger text-center h4" style="min-height:40px; width:100%;padding:10px; display:none;"></p><?php echo session()->getFlashdata("msg");?></p>
                        <!-- Old Password -->
                        <form method="post" action="<?php echo base_url('student/UpdatePass');?>">
                            <input type="password" placeholder="Old Password" name="oldpass" class="form-control" id="oldpass" />
                            
                            <!-- New Password -->
                            <input type="password" placeholder="New Password" name="newpass" class="form-control" id="newpass" />
                            <!-- Confirm Password -->
                            
                            <input type="password" placeholder="Confirm New Password" name="confpass" class="form-control" id="confpass" />
                            
                            <button class="btn btn-success btn-block" type="submit">Change Password</button>
                        </form>
                        </div>
                        <!-- Change Password Box -->
                    </div>
                </div>
                <div class="col-sm-4"></div>
        </div>