<?php
session_start();

include("dbconn.php");
require_once 'google-api/vendor/autoload.php';

$client = new Google_Client();

$client->setClientId("629735875632-t3ag40t99esk0kv3rm9sspv24m5e4c6e.apps.googleusercontent.com");
$client->setClientSecret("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");
$client->setRedirectUri("http://localhost/ekuehkl/auth.php");

$client->addScope("email");
$client->addScope("profile");


// GOOGLE LOGIN
if(!isset($_GET['code']))
{
    $login_url = $client->createAuthUrl();

    header("Location: " . $login_url);
    exit();
}


// AFTER GOOGLE LOGIN
$token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

if(isset($token['error']))
{
    echo "Google Login Failed";
    exit();
}

$client->setAccessToken($token['access_token']);

$google_service = new Google_Service_Oauth2($client);
$google_account = $google_service->userinfo->get();

$CustomerName = $google_account->name;
$CustomerEmail = $google_account->email;


// CHECK CUSTOMER
$check = "SELECT * FROM customer
          WHERE CustomerEmail='$CustomerEmail'";

$query = mysqli_query($dbconn, $check);


// EXISTING CUSTOMER
if(mysqli_num_rows($query) > 0)
{
    $customer = mysqli_fetch_assoc($query);

    $_SESSION['CustomerID'] = $customer['CustomerID'];
    $_SESSION['CustomerName'] = $customer['CustomerName'];

    header("Location: home.php");
    exit();
}


// NEW CUSTOMER
else
{
    $insert = "INSERT INTO customer
               (
                    CustomerName,
                    CustomerEmail,
                    CustomerNum,
                    CustomerAddress,
                    CustomerCity,
                    Postcode,
                    CustomerPass,
                    IsFirstOrderUsed
               )
               VALUES
               (
                    '$CustomerName',
                    '$CustomerEmail',
                    '',
                    '',
                    '',
                    '',
                    NULL,
                    0
               )";

    mysqli_query($dbconn, $insert);

    $_SESSION['CustomerID'] = mysqli_insert_id($dbconn);
    $_SESSION['CustomerName'] = $CustomerName;

    header("Location: complete_profile.php");
    exit();
}