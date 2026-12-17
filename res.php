<?php
include 'includes/db.php';

if(isset($_POST['save'])){
$student=$_POST['student'];
$subject=$_POST['subject'];
$score=$_POST['score'];

if($score>=80)$grade="A";
elseif($score>=70)$grade="B";
elseif($score>=60)$grade="C";
elseif($score>=50)$grade="D";
else $grade="F";

mysqli_query($conn,"INSERT INTO results(student_id,subject,score,grade)
VALUES('$student','$subject','$score','$grade')");
}
?>

