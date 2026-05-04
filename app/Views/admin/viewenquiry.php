
<div class="col-sm-1"></div>
<div class="col-sm-8">
<h2 class="text-center mt-3" style="color:">Manage Enquiry</h2>
<hr>
<table class="table table-hover table-bordered">
<tr class="table-primary" align="center">
<th>Sno</th><th>EnquiryId</th>
<th>Name</th>
<th>Email Id</th><th>MobileNo</th><th>Message of Enquiry</th><th>Enquiry DateTime</th>
</tr>
<?php
$x=1;
foreach($res as $r)
{
echo "<tr><td>$x</td><td>".$r["enquiryid"]."</td><td>".$r["name"]."</td><td>".$r["emailid"]."</td><td>"
.$r["mobileno"]."</td><td>" .$r["message"]."</td><td>" .$r["enquiry_dt"]."</td></tr>";
$x++;
}
?>
</table>
</div>
<div class="col-sm-1"></div>

