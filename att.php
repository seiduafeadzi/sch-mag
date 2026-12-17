<?php
include 'includes/db.php';
$s=mysqli_query($conn,"SELECT * FROM students");

if(isset($_POST['mark'])){
foreach($_POST['status'] as $id=>$status){
mysqli_query($conn,"INSERT INTO attendance(student_id,date,status)
VALUES('$id',NOW(),'$status')");
}
}
?>

<form method="POST">
<table border="1">
<?php while($r=mysqli_fetch_array($s)){ ?>
<tr>
<td><?php echo $r['fullname']; ?></td>
<td>
<select name="status[<?php echo $r['id'];?>]">
<option>Present</option>
<option>Absent</option>
</select>
</td>
</tr>
<?php } ?>
</table>
<button name="mark">Save</button>
</form>