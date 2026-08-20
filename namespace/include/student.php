<?php

include 'DB.php';

$sql = "SELECT * FROM student";

$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result))
{
     echo "Name:".$row['Name']."<br>";
     echo "Program:".$row['Program']."<br>";
     echo "Semester:".$row['Semeter']."<br><br>";
     
}
?>