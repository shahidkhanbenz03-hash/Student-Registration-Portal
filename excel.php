<?php
include 'db_connect.php';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Student_Report.xls");

echo "ID\tFull Name\tEmail\tPhone\tCourse\n";

$result = mysqli_query($conn,"SELECT * FROM students");

while($row=mysqli_fetch_assoc($result))
{
    echo $row['id']."\t";
    echo $row['fullname']."\t";
    echo $row['email']."\t";
    echo $row['phone']."\t";
    echo $row['course']."\n";
}
?>