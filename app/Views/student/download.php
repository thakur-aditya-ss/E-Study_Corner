<style>
th
{
	font-size:20px;
	color:black;
	background:#311b92;
}

</style>

<div class="row" style="min-height:600px;background:#e8eaf6;">
<div class="col-sm-2"></div>
<div class="col-sm-8 mt-3">

<h2 class="text-center mb-3">Assignment</h2>

<table width="100%" class="table table-hover table-striped table-responsive ml-5">
<tr class="table-dark">
<th>Sno</th><th>Upload</th><th>Title</th>
<th>Description</th><th>Userid</th>
<th>Filename</th><th>Upload_dt</th>
</tr>
<?php 
$x=1;
foreach($res as $r)
{
	echo "<tr><td>$x</td><td>".$r["uploadid"]."</td><td>".$r["title"]."</td><td>".$r["description"]."</td><td>".$r["userid"]."</td><td><a href='".base_url('student/downadmintask?fname='.$r["filename"])."'>Download</a></td><td>".$r["upload_dt"]."</td></tr>";
	$x++;
}
?>
</table>
</div>
<div class="col-sm-2"></div>
</div>