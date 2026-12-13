<?php
session_start();
include("db.php");

if(isset($_POST['register']))
{
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM customers WHERE email='$email'");

    if(mysqli_num_rows($check) > 0)
    {
        echo "<script>
                alert('Email already registered!');
                window.location='login.php';
              </script>";
        exit();
    }

    // Insert customer
    $sql = "INSERT INTO customers(name, mobile, email, password)
            VALUES('$name','$mobile','$email','$password')";

    if(mysqli_query($conn, $sql))
    {
        echo "<script>
                alert('Registration Successful!');
                window.location='login.php';
              </script>";
    }
    else
    {
        echo "<script>
                alert('Registration Failed!');
                window.location='login.php';
              </script>";
    }
}
?>