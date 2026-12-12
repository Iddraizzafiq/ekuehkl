<?php
include("dbconn.php");

$menuID = $_GET['id'];

// check if product already used in orderdetails
$check = "SELECT * FROM orderdetails WHERE MenuID = '$menuID'";
$result = mysqli_query($dbconn, $check);

if(mysqli_num_rows($result) > 0)
{
    echo "
    <script>
        alert('This product cannot be deleted because it already exists in customer orders. You can hide it instead.');
        window.location='admin_product.php';
    </script>
    ";
    exit();
}

$sql = "DELETE FROM menu WHERE MenuID = '$menuID'";
$query = mysqli_query($dbconn, $sql);

if($query)
{
    echo "
    <script>
        alert('Product deleted permanently');
        window.location='admin_product.php';
    </script>
    ";
}
else
{
    echo "
    <script>
        alert('Unable to delete product');
        window.location='admin_product.php';
    </script>
    ";
}
?>