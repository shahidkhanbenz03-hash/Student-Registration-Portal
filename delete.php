<?php
include "db_connect.php";

$id = $_GET['id'];

$sql = "DELETE FROM students WHERE id=$id";

if(mysqli_query($conn, $sql)){
    header("Location: admin.php");
}else{
    echo "Error deleting record";
}
?>