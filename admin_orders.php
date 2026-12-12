<?php
session_start();
include("dbconn.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders List | E-Kueh KL</title>
    <link rel="stylesheet" href="admin.css">
</head>

<body>

<button class="admin-menu-toggle" onclick="toggleAdminSidebar()">
    ☰
</button>

<?php include("admin_sidebar.php"); ?>

   
<!-- MAIN -->

<div class="admin-main">

    <div class="admin-top">

        <div>
            <h1>Orders List</h1>

            <p>
                Monitor all customer orders.
            </p>
        </div>

    </div>



    <!-- TABLE -->

    <div class="table-box">

        <h2>Recent Orders</h2>

        <table>

            <tr>
                <th>Order ID</th>
                <th>Date</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php

            $sql = "SELECT orders.*, customer.CustomerName
                    FROM orders
                    JOIN customer
                    ON orders.CustomerID = customer.CustomerID
                    ORDER BY orders.OrderID DESC";

            $query = mysqli_query($dbconn, $sql);

            if(mysqli_num_rows($query) > 0)
            {
                while($row = mysqli_fetch_assoc($query))
                {
            ?>

            <tr>

                <td>
                    <?php
                    $today = date('Y-m-d', strtotime($row['OrderDate']));

                    $countQuery = mysqli_query($dbconn, "
                        SELECT COUNT(*) AS No
                        FROM orders
                        WHERE DATE(OrderDate) = '$today'
                        AND OrderID <= '".$row['OrderID']."'
                    ");

                    $count = mysqli_fetch_assoc($countQuery);

                    echo "ORD-" . str_pad($count['No'], 3, "0", STR_PAD_LEFT);
                    ?>
                </td>

                <td>
                    <?php echo $row['OrderDate']; ?>
                </td>

                <td>
                    <?php echo $row['CustomerName']; ?>
                </td>

                <td>
                    RM <?php echo number_format($row['TotalPrice'], 2); ?>
                </td>

                <td>

        <?php

        if($row['OrderStatus'] == 0)
        {
            echo "<span class='status pending'>Pending</span>";
        }
        elseif($row['OrderStatus'] == 1)
        {
            echo "<span class='status confirm'>Approved</span>";
        }
        elseif($row['OrderStatus'] == 2)
        {
            echo "<span class='status cancelled'>Cancelled</span>";
        }
        elseif($row['OrderStatus'] == 3)
        {
            echo "<span class='status delivered'>Arrived</span>";
        }
        else
        {
            echo "<span class='status pending'>Unknown</span>";
        }

        ?>

        </td>

                <td>

                    <a href="admin_order_details.php?id=<?php echo $row['OrderID']; ?>"
                       class="view-btn">

                        View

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

                <td colspan="6"
                    style="text-align:center; padding:30px;">

                    No orders available yet.

                </td>

            </tr>

            <?php
            }
            ?>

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
    main.classList.toggle("shrink");
}
</script>

</body>
</html>