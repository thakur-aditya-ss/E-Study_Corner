
<div class="col-sm-10">
<h2 class="text-center mt-3">Manage Feedback</h2>
<hr>
<table class="table table-hover table-bordered">
<tr class="table-primary" align="center">
<th>Sno</th><th>FeedbackId</th>
<th>Topic</th>
<th>Message</th><th>UserId</th><th>Feed Date</th>
</tr>
<?php
$x=1;
foreach($res as $r)
{
echo "<tr><td>$x</td><td>".$r["feedbackid"]."</td><td>".$r["topic"]."</td><td>".$r["massage"]."</td><td>"
.$r["userid"]."</td><td>" .$r["feedback_dt"]."</td></tr>";
$x++;
}
?>
</table>
</div>

