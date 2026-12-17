<?php
include 'includes/db.php';

if(isset($_POST['pay'])){
mysqli_query($conn,"INSERT INTO fees(student_id,amount,date)
VALUES('$_POST[student]','$_POST[amount]',NOW())");
}
?>

