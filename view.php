<?php
include 'db_connect.php';

$id = $_GET['id'];

$sql = "SELECT * FROM students WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Details</title>

<link rel="stylesheet" href="style.css">

<style>

.profile-card{
    width:600px;
    margin:40px auto;
    background:#fff;
    padding:30px;
    border-radius:15px;
    box-shadow:0 0 20px rgba(0,0,0,.2);
}

.profile-card img{
    width:180px;
    height:180px;
    border-radius:50%;
    object-fit:cover;
    display:block;
    margin:auto;
}

.profile-card h2{
    text-align:center;
    margin-top:15px;
}

.profile-card table{
    width:100%;
    margin-top:20px;
}

.profile-card td{
    padding:12px;
    font-size:18px;
}

.back-btn{
    display:inline-block;
    margin-top:20px;
    background:#007bff;
    color:white;
    padding:10px 20px;
    text-decoration:none;
    border-radius:8px;
}

</style>

</head>

<body>

<div class="profile-card">

<img src="uploads/<?php echo $row['photo']; ?>">

<h2><?php echo $row['fullname']; ?></h2>

<table>

<tr>
<td><b>ID</b></td>
<td><?php echo $row['id']; ?></td>
</tr>

<tr>
<td><b>Email</b></td>
<td><?php echo $row['email']; ?></td>
</tr>

<tr>
<td><b>Phone</b></td>
<td><?php echo $row['phone']; ?></td>
</tr>

<tr>
<td><b>Course</b></td>
<td><?php echo $row['course']; ?></td>
</tr>

</table>

<a href="admin.php" class="back-btn">⬅ Back to Dashboard</a>

</div>

</body>
</html>