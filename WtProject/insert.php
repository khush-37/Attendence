<?php

include "db.php";

$name=$_POST['name'];
$course=$_POST['course'];
$roll=$_POST['roll'];
$date=$_POST['date'];
$status=$_POST['status'];

$check="SELECT * FROM attendance WHERE roll_no='$roll' AND date='$date'";
$result=mysqli_query($conn,$check);

if(mysqli_num_rows($result)==0){

$query="INSERT INTO attendance(roll_no,name,course,date,status)
VALUES('$roll','$name','$course','$date','$status')";

mysqli_query($conn,$query);

}

?>