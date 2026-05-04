     
	 <style>
    .form-control
    {
        margin: 30px 0px;
		
    }
	#main
{
	background:url("<?php echo base_url('public/assets/images/back1.jpeg');?>");
	background-size:cover;
	background-repeat:no-repeat;
}
	</style>
  <!--Main Body Start  -->
        <div id="main"class="row" style="min-height: 700px;">
            <div class="col-sm-4"></div>
            <div class="col-sm-4" style="margin:25px 0px;">
			<h1 class="text-center text-primary"><u>Uploads</u></h1>
			<p id="presponse"class="bg-warning text-danger text-center h4" style="min-height:40px; width:100%;padding:10px; display:none;"><?php echo session()->getflashdata('message');?></p>
			<div class="row">
			<div class="col-sm-12 bg-rgba" id="uploadbox" style="border-radius:7px; min-height:400px;background:rgba(45,54,142,.6);">
			<form action="<?php echo base_url('student/saveupload');?>" method="post" enctype="multipart/form-data">
			<input type="text"name="uptopic" id="uptopic" class="form-control" placeholder="Topic/Title"/>
			<!--Description-->
			<textarea class="form-control" placeholder="Description...." rows="5" style="resize:none;"
			name="updesc" id="updesc"></textarea>
			<div class="form-control">
			Select Document:<input type="file" name="upfile" id="upfile">
			</div>
			<button type="submit" class="btn btn-success btn-block">Upload</button>
			</form>
			</div>
			</div>
			</div>
			<div class="col-sm-4"></div>
			</div>