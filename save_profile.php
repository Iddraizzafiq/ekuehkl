<?php
session_start();
include("dbconn.php");

/* Check login */
if(!isset($_SESSION['CustomerID']))
{
    header("Location: login.php");
    exit();
}

/* Get customer ID */
$CustomerID = $_SESSION['CustomerID'];

/* Get form data */
$phone = mysqli_real_escape_string($dbconn, $_POST['phone']);
$address = mysqli_real_escape_string($dbconn, $_POST['address']);
$city = mysqli_real_escape_string($dbconn, $_POST['city']);
$postcode = mysqli_real_escape_string($dbconn, $_POST['postcode']);

/* Update customer profile */
$sql = "UPDATE customer
        SET CustomerNum = '$phone',
            CustomerAddress = '$address',
            CustomerCity = '$city',
            Postcode = '$postcode'
        WHERE CustomerID = '$CustomerID'";

$query = mysqli_query($dbconn, $sql);

if($query)
{
    echo "
    <script>
        alert('Profile completed successfully!');
        window.location='home.php';
    </script>
    ";
}
else
{
    echo "
    <script>
        alert('Failed to save profile: " . mysqli_error($dbconn) . "');
        window.history.back();
    </script>
    ";
}

mysqli_close($dbconn);
?>