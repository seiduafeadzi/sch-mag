<?php
include 'includes/db.php';

if(isset($_POST['save'])){
$name=$_POST['name'];
$class=$_POST['class'];
$gender=$_POST['gender'];
$phone=$_POST['phone'];

$photo=$_FILES['photo']['name'];
$tmp=$_FILES['photo']['tmp_name'];

move_uploaded_file($tmp,"uploads/".$photo);

mysqli_query($conn,"INSERT INTO students(fullname,class,gender,parent_phone,photo)
VALUES('$name','$class','$gender','$phone','$photo')");
}
?>

