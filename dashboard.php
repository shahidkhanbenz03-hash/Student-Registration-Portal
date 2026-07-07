<?php
session_start();

if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit();
}

include 'db_connect.php';

$email = $_SESSION['email'];

$sql = "SELECT * FROM students WHERE email='$email'";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">

<h2>Student Dashboard</h2>

<p><strong>Full Name:</strong> <?php echo $row['fullname']; ?></p>

<p><strong>Email:</strong> <?php echo $row['email']; ?></p>

<p><strong>Phone:</strong> <?php echo $row['phone']; ?></p>

<p><strong>Course:</strong> <?php echo $row['course']; ?></p>

<br>

<a href="logout.php">
    <button>Logout</button>
</a>

</div>

</body>
</html>