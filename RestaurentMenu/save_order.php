<?php
session_start();
include("db.php");

$data = json_decode(file_get_contents("php://input"), true);

if(!$data)
{
    die("No Data Received");
}

if(!isset($_SESSION['customer_name']))
{
    die("Customer Session Not Found");
}

$name = $_SESSION['customer_name'];
$email = $_SESSION['customer_email'];

foreach($data as $item)
{
    $food = $item['name'];
    $price = $item['price'];
    $qty = $item['qty'];
    $total = $price * $qty;

    $sql = "INSERT INTO orders
    (customer_name, customer_email, food_name, price, quantity, total, payment_method, order_status)
    VALUES
    ('$name','$email','$food','$price','$qty','$total','Cash On Delivery','Pending')";

    if(!mysqli_query($conn,$sql))
    {
        die(mysqli_error($conn));
    }
}

echo "success";
?>