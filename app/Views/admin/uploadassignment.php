<style>
    .form-control
    {
        margin:32px 0px;
    }
</style>
<script>
$(document).ready(function(){
	var x=$("#presponse").text().trim();
	if(x.length>0)
		$("#presponse").fadeIn(150).delay(2500).fadeOut(1000);
});
</script>

<div class="col-sm-2"></div>
<div class="col-sm-6">
<div class="row h1 text-primary " style="text-align:center;margin-top:2%;margin-left:26%;margin-right:16%;">Upload Assignment </div><hr/>
<p id="presponse"class="bg-warning text-danger text-center h4" style="min-height:40px; width:100%;padding:10px; display:none;"><?php echo session()->getflashdata('message');?></p>
<div class="row">
    <div class="col-sm-12 bg-info" style="min-height:440px;">
<!--form start-->
<form action="<?php echo base_url('admin/saveadminupload');?>" method="post" enctype="multipart/form-data">
                            <!-- Title -->
                            <input type="text" name="uptopic" id="uptopic" placeholder="Topic/Title" class="form-control"/>
                            <!-- Description -->
                            <textarea class="form-control" placeholder="Description....." rows="5" style="resize: none;" name="uodesc" id="updesc"></textarea>
                            <div class="form-control">
                                Select Document: <input type="file" name="upfile" id="upfile">
                            </div>
                            <button type="submit" class="btn btn-block btn-success">Upload</button>
                        </form>
<!--form end-->
    </div>
</div>
</div>
<div class="col-sm-2"></div>