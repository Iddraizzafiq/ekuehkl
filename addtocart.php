<?php
session_start();
include("dbconn.php");

if(!isset($_SESSION['CustomerID']))
{
    header("Location: login.php");
    exit();
}

$MenuID = $_POST['MenuID'] ?? $_GET['id'] ?? null;

if($MenuID == null)
{
    header("Location: index.php");
    exit();
}

$check = "SELECT * FROM menu 
          WHERE MenuID='$MenuID' 
          AND IsDisplayed=1";

$result = mysqli_query($dbconn, $check);

if(mysqli_num_rows($result) == 0)
{
    header("Location: index.php");
    exit();
}

if(!isset($_SESSION['cart']))
{
    $_SESSION['cart'] = [];
}

if(isset($_SESSION['cart'][$MenuID]))
{
    $_SESSION['cart'][$MenuID]++;
}
else
{
    $_SESSION['cart'][$MenuID] = 1;
}

$_SESSION['toast'] = "Added to cart";

if(isset($_SERVER['HTTP_REFERER']))
{
    header("Location: " . $_SERVER['HTTP_REFERER']);
}
else
{
    header("Location: index.php");
}

exit();
?>