<?php
include 'db_connect.php';

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM students WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];

    mysqli_query($conn,
    "UPDATE students
     SET fullname='$fullname',
         email='$email',
         phone='$phone',
         course='$course'
     WHERE id='$id'");

    header("Location: admin.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">

<h2>Edit Student</h2>

<form method="POST">

<input type="text" name="fullname"
value="<?php echo $row['fullname']; ?>" required>

<input type="email" name="email"
value="<?php echo $row['email']; ?>" required>

<input type="text" name="phone"
value="<?php echo $row['phone']; ?>" required>

<input type="text" name="course"
value="<?php echo $row['course']; ?>" required>

<button name="update">Update Student</button>

</form>

</div>

</body>
</html>