<?php
include 'includes/db.php';
$id=$_GET['id'];

$r=mysqli_query($conn,"SELECT * FROM results WHERE student_id='$id'");

$total=0;$count=0;
?>

<table border="1">
<tr><th>Subject</th><th>Score</th><th>Grade</th></tr>

<?php while($row=mysqli_fetch_array($r)){ 
$total+=$row['score'];$count++;
?>
<tr>
<td><?php echo $row['subject'];?></td>
<td><?php echo $row['score'];?></td>
<td><?php echo $row['grade'];?></td>
</tr>
<?php } ?>

<tr>
<td>Total</td>
<td><?php echo $total;?></td>
</tr>

<tr>
<td>Average</td>
<td><?php echo $total/$count;?></td>
</tr>
</table>

<button onclick="window.print()">Print</button>
