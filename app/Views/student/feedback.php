   <style>
    .form-control
    {
        margin: 30px 0px;
    }
#main
{
	background:url("<?php echo base_url('public/assets/images/back6.jpg');?>");
	background-size:cover;
	background-repeat:no-repeat;
}
</style>
   <div id="main"class="row">
            <div class="col-sm-4"></div>
            <div class="col-sm-4" style="margin: 30px 0px;">
                <h1 class="text-center text-primary">Feedback</h1>
                <h4 class="text-center text-success">Please Give Your Valuable Feedback</h4>
				<p id="presponse"class="bg-warning text-danger text-center h4" style="min-height:40px; width:100%;padding:10px; display:none;"><?php echo session()->getflashdata('message');?></p>
                <div class="row">
                    <div class="col-sm-12 bg-rgba" id="feedbox"style="padding:30px; border-radius:7px; min-height:400px;background:rgba(45,54,142,.6);">
                        <form method="post" action="<?php echo base_url('student/savefeedback');?>">
                            <input type="text" name="feedtopic" class="form-control" id="feedtopic" placeholder="Topic/Title of Feedback" />

                            <textarea class="form-control" id="feedmsg" name="feedmsg" placeholder="Type your feedback here............" rows="7" style="resize: none;"></textarea>
                            <button type="submit" class="btn btn-success btn-block">Save Feedback</button>
                        </form>
                        </div>
                    </div>
            </div>
            <div class="col-sm-4"></div>
        </div>

