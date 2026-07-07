<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db_connect.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $photo = $_FILES['photo']['name'];
$tmp = $_FILES['photo']['tmp_name'];

move_uploaded_file($tmp, "uploads/".$photo);

    $sql = "INSERT INTO students(fullname,email,phone,course,password,photo)
VALUES('$fullname','$email','$phone','$course','$password','$photo')";
    if(mysqli_query($conn,$sql)){
        echo "SUCCESS";
    }else{
        die(mysqli_error($conn));
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">

<h2>Student Registration</h2>

<form action="register.php" method="POST" enctype="multipart/form-data">
    <input type="text" name="fullname" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email Address" required>

<input type="text" name="phone" placeholder="Phone Number" required>

<select name="course" required>
    <option value="">Select Course</option>
    <option>BCA</option>
    <option>BBA</option>
    <option>B.Com</option>
    <option>B.Sc</option>
    <option>MCA</option>
</select>


<input type="password" name="password" placeholder="Password" required>
<label>Student Photo</label>

<input type="file" name="photo" accept="image/*">

<button type="submit">Register</button>
</form>

</div>

</body>
</html>