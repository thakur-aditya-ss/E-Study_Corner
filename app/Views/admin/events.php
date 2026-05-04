<style>
    .form-control
    {
        margin: 30px 0px;
    }
</style>

<div class="col-sm-2"></div>
<div class="col-sm-6 mt-5 bg-info" style="margin:30px 0px ;height:350px;" >
	<h1 class="text-center text-white mt-3 ">Notification</h1><hr/>
<p class="bg-warning text-success"><?php echo session()->getFlashdata('message');?></p>
<form action="<?php echo base_url('admin/savenotification');?>" method="post" enctype="multipart/form-data">
						     
                            
                            <!-- Description -->
                            <textarea class="form-control" placeholder="Type your notification here...." rows="5" style="resize: none;" name="notify" id="updesc"></textarea>
                            
					
                            <button type="submit" class="btn btn-block btn-success">Save</button>
                        </form>
					
</div>
<div class="col-sm-2"></div>