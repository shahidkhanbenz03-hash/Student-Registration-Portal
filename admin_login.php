<?php
session_start();
include 'db_connect.php';

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);

    $query = "SELECT * FROM admins
              WHERE email='$email'
              AND password='$password'";

    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result)==1){

        $_SESSION['admin'] = $email;

        header("Location: admin.php");
        exit();

    }else{

        echo "<script>alert('Invalid Admin Login');</script>";

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
    <h2>admin Login</h2>

    <form method="POST">

    <input type="email" name="email" placeholder="Email Address" required>

    <input type="password" name="password" placeholder="Password" required>

    <button type="submit" name="login">Login</button>

</form>

    

    <p>
        administrator login portal
        
    </p>

</div>

</body>
</html>