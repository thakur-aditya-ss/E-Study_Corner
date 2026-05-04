<script>
$(document).ready(function(){
	$("#Course").val("<?php echo $row->course;?>");
	$("#Year").val("<?php echo $row->year;?>");
});
</script>
    <style>
    .form-control
    {
        margin: 30px 0px;
    }
</style>
 <div class="row" style="margin: 2%;">
            <div class="col-sm-2"></div>
            <div class="col-sm-8 border border-primary rounded  bg-light" id="profilebox" style="padding:2% ;">
                <h1 class="text-center text-primary">My Profile</h1>
				<p class="text-center h3 bg-info"><?php echo session()->getFlashData("msg");?>
				</p>
                <form method="post" action="<?php echo base_url('student/saveprofile');?>" enctype="multipart/form-data">
                <div class="row">
                    <!-- Profile Pic -->

                        <div class="col-sm-4 ">
                            <div class="row">
                                <div class="col-sm-12 text-center">
                                    <img src="<?php echo base_url('public/userpics/'.$row->photo);?>" id="userpic" />
                                </div>
                            </div>
                             <div style="min-height: 75px;margin:20px 0px;">
                                    <input type="file" name="usernpic" id="usernpic">
                            </div>
                        </div>
                        <!-- Profile Details -->
                        <div class="col-sm-8">
                            <span class="form-control" style="cursor: not-allowed;"><?php echo $row->emailid;?></span>
                            <!-- Name -->
                            <input type="text" value="<?php echo $row->name;?>" class="form-control" placeholder="Name" name="txtname" id="txtname" >
                            <!-- Gender -->
                            <div class="form-control">
                                Gender:
								<?php
								if($row->gender=="Male")
								{?>

								<input type="radio" value="Male" name="gender" checked >Male
                                <input type="radio" value="female" name="gender" >Female
								<?php
								}
								else
								{
									?>
								<input type="radio" value="Male" name="gender" checked >Male
                                <input type="radio" value="female" name="gender" checked >Female
								<?php
							    }?>
									
                            </div>
							<textarea type="text" name="College" id="College"class="form-control" placeholder="College Name"><?php echo $row->college;?></textarea>
							<select name="Course" id="Course" class="form-control">
                            <option value="">Select Course</option>
                            <option>Diploma</option>
                            <option>B.tech</option>
                            <option>IT</option>
                            <option>BBA</option>
                            </select>
                        
						    <select name="Year" id="Year" class="form-control">
                            <option value="">Select Year</option>
                            <option>1st Year</option>
                            <option>2nd Year</option>
                            <option>3rd Year</option>
                            <option>4th Year</option>
                            </select>
                            <input type="number" name="Contact" id="Contact" placeholder="Contact No" class="form-control" value="<?php echo $row->contactno;?>"/> 
							<input type="submit" value="Save Changes" class="btn btn-success"/>
                            </div>
                        
                    </div>
                </form>
                </div>
            <div class="col-sm-2"></div>
        </div>