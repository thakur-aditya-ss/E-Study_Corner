

<div class="col-sm-10">
<h2 class="text-center">Manage Student</h2>
<hr>
<table class="table-bordered">
<tr class="table-primary" align="center">
<th>Sno</th><th>Name</th>
<th>Gender</th>
<th>Course</th><th>Year</th><th>College</th><th>Photo</th><th>EmailId</th><th>ContactNo</th>
<th>Registration Date</th>
</tr>
<?php
$x=1;
foreach($res as $r)
{
	$imgpath=base_url('public/userpics/'.$r["photo"]);
echo "<tr><td>$x</td><td>".$r["name"]."</td><td>".$r["gender"]."</td><td>".$r["course"]."</td><td>".$r["year"]."</td><td>" .$r["college"]."</td><td><img src='$imgpath' width='60px' height='50px'/></td><td>".$r["emailid"]."</td><td>".$r["contactno"]."</td><td>".$r["reg_date"]."</td><td></tr>";
$x++;
}
?>
</table>
</div>



