<div class="row" style="min-height:600px;">
<div class="col-sm-1"></div>
<div class="col-sm-10">
<h2 class="text-center mt-3">Study Material<h2>
<hr>
<table class="table table-hover table-bordered">
<tr class="table-primary" align="center">
<th>Sno</th><th>MaterialId</th>
<th>Title</th><th>Description</th>
<th>Upload_dt</th>
<th>Subject</th>
<th>FileName</th>
</tr>
<?php
$x=1;
foreach($res as $r)
{
	echo "<tr><td>$x</td><td>".$r["materialid"]."</td><td>".$r["title"]."</td><td>".$r["description"]."</td><td>".$r["upload_dt"]."</td><td>".$r["subject"]."</td><td><a href='". base_url('student/downmaterial?fname='.$r["filename"])."'>Download</a></td></tr>";
	$x++;
}
?>
</table>
</div>
<div class="col-sm-1"></div>
</div>