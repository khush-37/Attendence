<?php
include "db.php";

$result=mysqli_query($conn,"SELECT * FROM attendance");

?>

<!DOCTYPE html>
<html>
<head>

<style>

body{
font-family:Arial;
text-align:center;
background:#f2f2f2;
}

table{
margin:auto;
margin-top:40px;
border-collapse:collapse;
width:80%;
background:white;
}

th,td{
padding:10px;
border:1px solid black;
}

th{
background:blue;
color:white;
}

</style>

</head>

<body>

<h2>Attendance Record</h2>

<table>

<tr>
<th>ID</th>
<th>Roll No</th>
<th>Name</th>
<th>Course</th>
<th>Date</th>
<th>Status</th>
</tr>

<?php

while($row=mysqli_fetch_assoc($result)){

echo "<tr>";

echo "<td>".$row['id']."</td>";
echo "<td>".$row['roll_no']."</td>";
echo "<td>".$row['name']."</td>";
echo "<td>".$row['course']."</td>";
echo "<td>".$row['date']."</td>";
if($row['status']=="Present"){
echo "<td style='color:green; font-weight:bold;'>".$row['status']."</td>";
}else{
echo "<td style='color:red; font-weight:bold;'>".$row['status']."</td>";
}


echo "</tr>";

}

?>

</table>

</body>
</html>