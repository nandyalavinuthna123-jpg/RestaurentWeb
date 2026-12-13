<?php
session_start();
include("db.php");

if(isset($_POST['login']))
{
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM customers WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['customer_name'] = $row['name'];
        $_SESSION['customer_mobile'] = $row['mobile'];
        $_SESSION['customer_email'] = $row['email'];

        header("Location: menu.php");
        exit();
    }
    else
    {
        echo "<script>
        alert('Invalid Email or Password');
        window.location='login.php';
        </script>";
    }
}
?>