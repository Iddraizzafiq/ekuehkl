<?php
session_start();

include("dbconn.php");

$CustomerName = $_POST['CustomerName'];
$CustomerEmail = $_POST['CustomerEmail'];
$CustomerNum = $_POST['CustomerNum'];
$CustomerAddress = $_POST['CustomerAddress'];
$CustomerCity = $_POST['CustomerCity'];
$Postcode = $_POST['Postcode'];
$PlainPassword = $_POST['CustomerPass'];

/* PASSWORD VALIDATION */
if(strlen($PlainPassword) < 7)
{
    echo "
    <script>
        alert('Password must be at least 7 characters.');
        window.location='register.php';
    </script>
    ";
    exit();
}

if(!preg_match('/[^A-Za-z0-9]/', $PlainPassword))
{
    echo "
    <script>
        alert('Password must contain at least one special character.');
        window.location='register.php';
    </script>
    ";
    exit();
}

$CustomerPass = password_hash($PlainPassword, PASSWORD_DEFAULT);

/* CHECK EMAIL EXIST */
$check = "SELECT * FROM customer
          WHERE CustomerEmail = '$CustomerEmail'";

$result = mysqli_query($dbconn, $check);

if(mysqli_num_rows($result) > 0)
{
    echo "
    <script>
        alert('Email already registered!');
        window.location='register.php';
    </script>
    ";
    exit();
}

/* REGISTER NEW CUSTOMER */
$sql = "INSERT INTO customer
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
            '$CustomerNum',
            '$CustomerAddress',
            '$CustomerCity',
            '$Postcode',
            '$CustomerPass',
            0
        )";

$query = mysqli_query($dbconn, $sql);

if($query)
{
    $_SESSION['CustomerID'] = mysqli_insert_id($dbconn);
    $_SESSION['CustomerName'] = $CustomerName;
    $_SESSION['CustomerEmail'] = $CustomerEmail;

    echo "
    <script>
        alert('Account Created Successfully!');
        window.location='home.php';
    </script>
    ";
    exit();
}
else
{
    echo "
    <script>
        alert('Registration Failed: " . mysqli_error($dbconn) . "');
        window.location='register.php';
    </script>
    ";
    exit();
}

mysqli_close($dbconn);
?>