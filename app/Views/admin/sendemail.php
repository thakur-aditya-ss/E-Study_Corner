<style>
    .form-control
    {
        margin:32px 0px;
    }
</style>

<div class="col-sm-2"></div>
<div class="col-sm-6">
<div class="row h1 text-primary " style="text-align:center;margin-top:2%;margin-left:26%;margin-right:16%;">Send Email </div><hr/>
<div class="row">
    <div class="col-sm-12 bg-info" style="min-height:440px;">
<!--form start-->
<form action="<?php echo base_url('admin/sendnow');?>" method="post" enctype="multipart/form-data">
                            <!-- Title -->
                            <input type="text" name="sendto" id="sendto" placeholder="Send To" class="form-control"/>
                            <!-- Title -->
                            <input type="text" name="subject" id="subject" placeholder="Subject of Email" class="form-control"/>
                            <!-- Description -->
                            <textarea class="form-control" placeholder="Type your message here....." rows="5" style="resize: none;" name="message" id="message"></textarea>
                            
                            <button type="submit" class="btn btn-block btn-success">SendEmail </button>
                        </form>
<!--form end-->
    </div>
</div>
</div>
<div class="col-sm-2"></div>