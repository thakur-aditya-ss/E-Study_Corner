  <style>
    .form-control
    {
        margin: 30px 0px;
    }
	
</style>

<div class="col-sm-2"></div>
<div class="col-sm-6 bg-info" style="margin:30px 0px ;min-height:250px;">  
	<h1 class="text-center text-white ">Change Password</h1>
	<p id="presponse" class="bg-secondary text-danger text-center h4" 
                   style="min-height:40px;width:100%;padding:10px;display:none;
                       "><?php echo session()->getFlashdata('msg');?></p>
                        <!-- Old Password -->
                        <form method="post" action="<?php echo base_url('admin/UpdateAdminPass');?>">
                            <input type="password" placeholder="Old Password" name="oldpass" class="form-control" id="oldpass" />
                            
                            <!-- New Password -->
                            <input type="password" placeholder="New Password" name="newpass" class="form-control" id="newpass" />
                            <!-- Confirm Password -->
                            
                            <input type="password" placeholder="Confirm New Password" name="confpass" class="form-control" id="confpass" />
                            
                            <button class="btn btn-success btn-block" type="submit">Change Password</button>
                        </form>
                        </div>