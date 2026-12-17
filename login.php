<?php
session_start();
include 'includes/db.php';

if(isset($_POST['login'])){
$username=$_POST['username'];
$password=$_POST['password'];

$q=mysqli_query($conn,"SELECT * FROM users 
WHERE username='$username' AND password='$password'");
$row=mysqli_fetch_array($q);

if($row){
$_SESSION['role']=$row['role'];

if($row['role']=="admin"){
header("Location: admin_dashboard.php");
}elseif($row['role']=="teacher"){
header("Location: teacher_dashboard.php");
}else{
header("Location: student_dashboard.php");
}
}
}
?>

