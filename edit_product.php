<?php
session_start();
include("dbconn.php");

if(!isset($_GET['id']))
{
    header("Location: admin_product.php");
    exit();
}

$MenuID = $_GET['id'];

$sql = "SELECT * FROM menu WHERE MenuID='$MenuID'";
$query = mysqli_query($dbconn, $sql);
$product = mysqli_fetch_assoc($query);

if(!$product)
{
    echo "
    <script>
        alert('Product not found.');
        window.location='admin_product.php';
    </script>";
    exit();
}

if(isset($_POST['updateProduct']))
{
    $MenuDesc = $_POST['MenuDesc'];
    $MenuPrice = $_POST['MenuPrice'];
    $IsDisplayed = $_POST['IsDisplayed'];

    $MenuPhoto = $product['MenuPhoto'];

    if(!empty($_FILES['MenuPhoto']['name']))
    {
        $MenuPhoto = $_FILES['MenuPhoto']['name'];
        $tmpName = $_FILES['MenuPhoto']['tmp_name'];
        move_uploaded_file($tmpName, "menu/" . $MenuPhoto);
    }

    $update = "UPDATE menu
               SET MenuDesc='$MenuDesc',
                   MenuPrice='$MenuPrice',
                   MenuPhoto='$MenuPhoto',
                   IsDisplayed='$IsDisplayed'
               WHERE MenuID='$MenuID'";

    $result = mysqli_query($dbconn, $update);

    if($result)
    {
        echo "
        <script>
            alert('Product updated successfully!');
            window.location='admin_product.php';
        </script>";
    }
    else
    {
        echo "Error: " . mysqli_error($dbconn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | E-Kueh KL</title>
    <link rel="stylesheet" href="admin.css">
</head>

<body>




<div class="admin-overlay" id="adminOverlay" onclick="toggleAdminSidebar()"></div>

<div class="admin-main">

    <div class="admin-top">
        <div>
            <h1>Edit Product</h1>
            <p>Update product details, price, image and display status.</p>
        </div>

        <a href="admin_product.php" class="add-product-btn">← Back</a>
    </div>

    <div class="edit-product-layout">

        <div class="edit-preview-card">

            <h2>Current Product</h2>

            <img src="menu/<?php echo $product['MenuPhoto']; ?>" class="edit-product-img">
            <p>
                Image path: menu/<?php echo $product['MenuPhoto']; ?>
            </p>
            <h3><?php echo $product['MenuDesc']; ?></h3>

            <p>RM <?php echo number_format($product['MenuPrice'], 2); ?></p>

            <?php
            if($product['IsDisplayed'] == 1)
            {
                echo "<span class='status delivered'>Available</span>";
            }
            else
            {
                echo "<span class='status cancelled'>Hidden</span>";
            }
            ?>

        </div>

        <div class="edit-form-card">

            <h2>Product Form</h2>

            <form method="post" action="" enctype="multipart/form-data">

                <label>Product Name</label>
                <input type="text" name="MenuDesc" value="<?php echo $product['MenuDesc']; ?>" required>

                <label>Product Price</label>
                <div class="price-input">
                <span>RM</span>

                <input type="number"
                    name="MenuPrice"
                    value="<?php echo $row['MenuPrice']; ?>"
                    placeholder="3.50"
                    step="0.01"
                    min="0"
                    required>
            </div>

                <label>Change Product Image</label>
                <input type="file" name="MenuPhoto" accept="image/*">

                <label>Display Status</label>
                <select name="IsDisplayed" required>
                    <option value="1" <?php if($product['IsDisplayed'] == 1) echo "selected"; ?>>
                        Available / Display
                    </option>
                    <option value="0" <?php if($product['IsDisplayed'] == 0) echo "selected"; ?>>
                        Hidden
                    </option>
                </select>

                <button type="submit" name="updateProduct">
                    Save Changes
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