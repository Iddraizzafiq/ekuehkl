<?php
include("dbconn.php");

$menuID = $_GET['id'];

$sql = "UPDATE menu SET IsDisplayed = 0 WHERE MenuID = '$menuID'";
mysqli_query($dbconn, $sql);

header("Location: admin_product.php");
exit();
?>