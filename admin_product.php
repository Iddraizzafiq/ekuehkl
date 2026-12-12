<?php
session_start();
include("dbconn.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Inventory | E-Kueh KL</title>
    <link rel="stylesheet" href="admin.css">
</head>

<body>

<?php include("admin_sidebar.php"); ?>

<div class="admin-main">

    <div class="admin-top">
        <div>
            <h1>Product Inventory</h1>
            <p>Maintain menu items available for customers.</p>
        </div>

        <a href="add_product.php" class="add-product-btn">+ Add Product</a>
    </div>

    <div class="table-box">

        <h2>Menu Items</h2>

        <table>

            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Description</th>
                <th>Price</th>
                <th>Status</th>
                <th>Staff ID</th>
                <th>Actions</th>
            </tr>

            <?php
            $sql = "SELECT * FROM menu ORDER BY MenuID DESC";
            $query = mysqli_query($dbconn, $sql);

            if(mysqli_num_rows($query) > 0)
            {
                while($row = mysqli_fetch_assoc($query))
                {
            ?>

            <tr>
                <td>M<?php echo str_pad($row['MenuID'], 3, "0", STR_PAD_LEFT); ?></td>

                <td>
                    <img src="menu/<?php echo htmlspecialchars($row['MenuPhoto']); ?>" class="product-img">
                </td>

                <td><?php echo htmlspecialchars($row['MenuDesc']); ?></td>

                <td>RM <?php echo number_format($row['MenuPrice'], 2); ?></td>

                <td>
                    <?php if($row['IsDisplayed'] == 1) { ?>
                        <span class="status delivered">Available</span>
                    <?php } else { ?>
                        <span class="status cancelled">Hidden</span>
                    <?php } ?>
                </td>

                <td>S<?php echo str_pad($row['StaffID'], 2, "0", STR_PAD_LEFT); ?></td>

                <td class="action-cell">

                    <a href="edit_product.php?id=<?php echo $row['MenuID']; ?>"
                    class="edit-action"
                    title="Edit Product">
                    ✏️
                    </a>


                    <a href="delete_product.php?id=<?php echo $row['MenuID']; ?>"
                    class="delete-action"
                    title="Delete Product"
                    onclick="return confirm('Delete this product permanently?');">
                    🗑️
                    </a>

                </td>
            </tr>

            <?php
                }
            }
            else
            {
            ?>

            <tr>
                <td colspan="7" style="text-align:center; padding:30px;">
                    No menu item found.
                </td>
            </tr>

            <?php } ?>

        </table>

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

    if(main)
    {
        main.classList.toggle("shrink");
    }
}
</script>

</body>
</html>