<style>
.form-control
    {
        margin: 30px 0px;
    }
	#uploadbox
	{
		margin-top:-100%;
	}
		
</style>
<div class="col-sm-2"></div>
<div class="col-sm-6">
<div class="row h1 text-primary " style="text-align:center;margin-top:2%;margin-left:26%;margin-right:16%;">Study Material </div><hr/>
<p id="presponse"class="bg-warning text-danger text-center h4" style="min-height:40px; width:100%;padding:10px; display:none;"><?php echo session()->getflashdata('message');?></p>
<div class="row">
    <div class="col-sm-12 bg-info" style="min-height:440px;">
<!--form start-->
                        <form action="<?php echo base_url('admin/savestudymaterial');?>" method="post" enctype="multipart/form-data">
						     <!--Name of Subject-->
						
							 
				 <p class="text-center"><?php echo session()->getFlashdata("message");?></p>
							 <input type="text" name="subject" id="subject" placeholder="Name of Subject" class="form-control"/>
                            <!-- Title -->
                            <input type="text" name="title" id="uptopic" placeholder="Topic/Title" class="form-control"/>
                            <!-- Description -->
                            <textarea class="form-control" placeholder="Description....." rows="5" style="resize: none;" name="uploaddesc" id="updesc"></textarea>
                            
                                Select Document: <input type="file" name="materialfile" id="upfile" class="form-control"style="margin:0px;"><br>
                          
                            <button type="submit" class="btn btn-block btn-success">Save</button>
                        </form>
<!--form end-->
    </div>
</div>
</div>
<div class="col-sm-2">
</div>