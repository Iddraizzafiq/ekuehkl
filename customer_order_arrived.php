<?php
session_start();
include("dbconn.php");

if(!isset($_SESSION['CustomerID']))
{
    header("Location: login.php");
    exit();
}

$OrderID = $_GET['OrderID'];
$CustomerID = $_SESSION['CustomerID'];

$sql = "UPDATE orders
        SET OrderStatus='3'
        WHERE OrderID='$OrderID'
        AND CustomerID='$CustomerID'
        AND OrderStatus='1'";

mysqli_query($dbconn, $sql);

echo "
<script>
    alert('Thank you! Your order has been marked as received.');
    window.location='customer_order_history.php';
</script>";
?>