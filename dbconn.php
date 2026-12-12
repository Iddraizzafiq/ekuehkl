<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "ekuehkl";

$dbconn = mysqli_connect($host, $user, $password, $database);

if(!$dbconn)
{
    die("Connection Failed: " . mysqli_connect_error());
}

?>