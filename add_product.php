<?php
session_start();
include("dbconn.php");

$StaffID = $_SESSION['StaffID'] ?? 0;

if(isset($_POST['addProduct']))
{
    $MenuDesc = $_POST['MenuDesc'];
    $MenuPrice = $_POST['MenuPrice'];
    $IsDisplayed = $_POST['IsDisplayed'];

    if(isset($_SESSION['StaffID']))
    {
        $StaffID = $_SESSION['StaffID'];
    }
    else
    {
        $StaffID = 1;
    }

    $MenuPhoto = $_FILES['MenuPhoto']['name'];
    $tmpName = $_FILES['MenuPhoto']['tmp_name'];

    $uploadFolder = "menu/";

    if(!is_dir($uploadFolder))
    {
        mkdir($uploadFolder, 0777, true);
    }

    $uploadPath = $uploadFolder . $MenuPhoto;

    if(move_uploaded_file($tmpName, $uploadPath))
    {
        $sql = "INSERT INTO menu
                (MenuDesc, MenuPrice, MenuPhoto, IsDisplayed, StaffID)
                VALUES
                ('$MenuDesc', '$MenuPrice', '$MenuPhoto', '$IsDisplayed', '$StaffID')";

        $query = mysqli_query($dbconn, $sql);

        if($query)
        {
            echo "
            <script>
                alert('Product added successfully!');
                window.location='admin_product.php';
            </script>
            ";
        }
        else
        {
            echo "Database Error: " . mysqli_error($dbconn);
        }
    }
    else
    {
        echo "
        <script>
            alert('Image upload failed. Please try again.');
            window.location='add_product.php';
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product | E-Kueh KL</title>
    <link rel="stylesheet" href="admin.css">
</head>

<body>

<button class="admin-menu-toggle" onclick="toggleAdminSidebar()">
    ☰
</button>

<div class="admin-sidebar" id="adminSidebar">

    <div class="admin-logo">
        <h1>E-Kueh KL</h1>
        <p>Admin Console</p>
    </div>

    <div class="admin-menu">
        <a href="admin_dashboard.php">📊 Dashboard</a>
        <a href="admin_orders.php">📋 Orders List</a>
        <a href="admin_product.php" class="admin-link active">📦 Product Inventory</a>
        <a href="#">👥 Manage Staff</a>
    </div>

    <div class="admin-profile">
        <img src="default.jpg">
        <div>
            <h3>Admin</h3>
            <p>System Owner</p>
        </div>
    </div>

</div>

<div class="admin-overlay" id="adminOverlay" onclick="toggleAdminSidebar()"></div>

<div class="admin-main">

    <div class="admin-top">
        <div>
            <h1>Add Product</h1>
            <p>Add new kuih item into the customer menu.</p>
        </div>

        <a href="admin_product.php" class="add-product-btn">
            ← Back
        </a>
    </div>

    <div class="edit-product-layout">

        <div class="edit-preview-card">

            <h2>Product Preview</h2>

            <div class="empty-preview">
                🍰
            </div>

            <h3>New Kuih Item</h3>

            <p>Upload image and product details.</p>

            <span class="status delivered">
                Available
            </span>

        </div>

        <div class="edit-form-card">

            <h2>Product Form</h2>

            <form method="post" action="" enctype="multipart/form-data">

                <label>Product Name</label>
                <input type="text" name="MenuDesc" placeholder="Example: Kuih Lapis Pandan" required>

                <label>Product Price</label>
                <input type="number" name="MenuPrice" step="0.01" placeholder="Example: 3.50" required>

                <label>Product Image</label>
                <input type="file" name="MenuPhoto" accept="image/*" required>

                <label>Display Status</label>
                <select name="IsDisplayed" required>
                    <option value="1">Available / Display</option>
                    <option value="0">Hidden</option>
                </select>

                <button type="submit" name="addProduct">
                    Add Product
                </button>

            </form>

        </div>

    </div>

</div>

<script>
function toggleAdminSidebar()
{
    var sidebar = document.getElementById("adminSidebar");
    var overlay = document.getElementById("adminOverlay");
    var main = document.querySelector(".admin-main");

    sidebar.classList.toggle("show");
    overlay.classList.toggle("show");
    main.classList.toggle("shrink");
}
</script>

</body>
</html>