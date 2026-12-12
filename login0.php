<?php
session_start();
include("dbconn.php");

$role = $_POST['role'];
$email = $_POST['email'];
$password = $_POST['password'];


// CUSTOMER LOGIN
if ($role == "customer") {

    $sql = "SELECT * FROM customer WHERE CustomerEmail = ?";
    $stmt = mysqli_prepare($dbconn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $query = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($query) > 0) {

        $data = mysqli_fetch_assoc($query);

        if (password_verify($password, $data['CustomerPass'])) {

            $_SESSION['CustomerID'] = $data['CustomerID'];
            $_SESSION['CustomerName'] = $data['CustomerName'];

            echo "
            <script>
                alert('Customer Login Success');
                window.location='home.php';
            </script>";
            exit();

        } else {
            echo "
            <script>
                alert('Invalid Customer Email or Password');
                window.location='login.php';
            </script>";
            exit();
        }

    } else {
        echo "
        <script>
            alert('Invalid Customer Email or Password');
            window.location='login.php';
        </script>";
        exit();
    }
}


// ADMIN LOGIN
else if ($role == "admin") {

    $sql = "SELECT * FROM staff
            WHERE StaffToken = ?
            AND StaffPassword = ?";

    $stmt = mysqli_prepare($dbconn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $email, $password);
    mysqli_stmt_execute($stmt);

    $query = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($query) > 0) {

        $data = mysqli_fetch_assoc($query);

        $_SESSION['StaffID'] = $data['StaffID'];
        $_SESSION['StaffName'] = $data['StaffName'];
        $_SESSION['StaffPicture'] = $data['StaffPicture'];
        

        echo "
        <script>
            alert('Admin Login Success');
            window.location='admin_dashboard.php';
        </script>";
        exit();

    } else {
        echo "
        <script>
            alert('Invalid Admin Login');
            window.location='login.php';
        </script>";
        exit();
    }
}

mysqli_close($dbconn);
?>