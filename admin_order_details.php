<?php
session_start();
include("dbconn.php");

if(!isset($_GET['id']))
{
    header("Location: admin_orders.php");
    exit();
}

$OrderID = $_GET['id'];

/* APPROVE */
if(isset($_POST['approve']))
{
    mysqli_query($dbconn,"
        UPDATE orders
        SET PaymentStatus='Approved',
            OrderStatus=1
        WHERE OrderID='$OrderID'
    ");

    header("Location: admin_order_details.php?id=".$OrderID);
    exit();
}

/* REJECT */
if(isset($_POST['reject']))
{
    mysqli_query($dbconn,"
        UPDATE orders
        SET PaymentStatus='Rejected',
            OrderStatus=2
        WHERE OrderID='$OrderID'
    ");

    header("Location: admin_order_details.php?id=".$OrderID);
    exit();
}

/* GET ORDER */
$sql = "
SELECT *
FROM orders
WHERE OrderID='$OrderID'
";

/* GET ORDER ITEMS */
$items = mysqli_query($dbconn,"
    SELECT 
        od.DetailQty,
        od.SoldPrice,
        od.DetailSubTotal,
        m.MenuDesc
    FROM orderdetails od
    JOIN menu m ON od.MenuID = m.MenuID
    WHERE od.OrderID='$OrderID'
");

$query = mysqli_query($dbconn,$sql);
$order = mysqli_fetch_assoc($query);

if(!$order)
{
    echo "Order not found.";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Details</title>
    <link rel="stylesheet" href="admin.css">
</head>

<body>

<div class="admin-main">

    <div class="admin-top">

        <div>
            <h1>Order Details</h1>
            <p>Review delivery details, ordered items and payment proof.</p>
        </div>

        <a href="admin_orders.php" class="add-product-btn">
            ← Back
        </a>

    </div>

    <div class="order-detail-grid">

        
   
        <!-- CUSTOMER INFO -->
        <div class="table-box">

            <h2>Customer & Delivery</h2>

            <div class="detail-row">
                <span>Order ID</span>
                <p>ORD-<?php echo str_pad($order['OrderID'],4,"0",STR_PAD_LEFT); ?></p>
            </div>

            <div class="detail-row">
                <span>Receiver Name</span>
                <p><?php echo $order['DeliveryName']; ?></p>
            </div>

            <div class="detail-row">
                <span>Phone</span>
                <p><?php echo $order['DeliveryPhone']; ?></p>
            </div>

            <div class="detail-row">
                <span>Address</span>
                <p><?php echo $order['DeliveryAddress']; ?></p>
            </div>

            <div class="detail-row">
                <span>City</span>
                <p><?php echo $order['DeliveryCity']; ?></p>
            </div>

            <div class="detail-row">
                <span>Postcode</span>
                <p><?php echo $order['DeliveryPostcode']; ?></p>
            </div>

            <div class="detail-row">
                <span>Total Price</span>
                <p>RM <?php echo number_format($order['TotalPrice'],2); ?></p>
            </div>

            <div class="detail-row">

                <span>Order Status</span>

                <p>

                <?php

                if($order['OrderStatus'] == 0)
                {
                    echo "<span class='status pending'>Pending</span>";
                }
                elseif($order['OrderStatus'] == 1)
                {
                    echo "<span class='status confirm'>Approved</span>";
                }
                elseif($order['OrderStatus'] == 2)
                {
                    echo "<span class='status cancelled'>Cancelled</span>";
                }
                elseif($order['OrderStatus'] == 3)
                {
                    echo "<span class='status delivered'>Arrived</span>";
                }
                else
                {
                    echo "<span class='status pending'>Unknown</span>";
                }
                ?>

                </p>

            </div>

        </div>

        <!-- PAYMENT -->
        <div class="table-box">

            <h2>Payment Approval</h2>

            <div class="status-box">

                <strong>Payment Status:</strong>

                <?php

                if($order['PaymentStatus']=="Pending")
                {
                    echo "<span class='status pending'>Pending</span>";
                }
                elseif($order['PaymentStatus']=="Approved")
                {
                    echo "<span class='status delivered'>Approved</span>";
                }
                else
                {
                    echo "<span class='status cancelled'>Rejected</span>";
                }

                ?>

            </div>

                 <!-- ORDERED ITEMS -->
<div class="table-box order-items-card">
        <h2>Ordered Items</h2>

        <table class="order-detail-table">
            <tr>
                <th>Kuih</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>

            <?php
            mysqli_data_seek($items, 0);

            while($item = mysqli_fetch_assoc($items))
            {
                $subtotal = $item['SoldPrice'] * $item['DetailQty'];
            ?>

            <tr>
                <td><?php echo $item['MenuDesc']; ?></td>
                <td>RM <?php echo number_format($item['SoldPrice'],2); ?></td>
                <td><?php echo $item['DetailQty']; ?></td>
                <td>RM <?php echo number_format($subtotal,2); ?></td>
            </tr>

        <?php
        }
        ?>

    </table>

</div>

            <h3>Payment Proof</h3>

            <?php
            if(!empty($order['PaymentProof']))
            {
            ?>

            <img
                src="payment_proof/<?php echo $order['PaymentProof']; ?>"
                class="payment-proof-img">

            <?php
            }
            else
            {
                echo "<p>No payment proof uploaded.</p>";
            }
            ?>

            <?php
            if($order['PaymentStatus']=="Pending")
            {
            ?>

            <form method="post" class="approval-buttons">

                <button
                    type="submit"
                    name="approve"
                    class="approve-btn">

                    ✓ Approve Payment

                </button>

                <button
                    type="submit"
                    name="reject"
                    class="reject-btn">

                    ✕ Reject Payment

                </button>

            </form>

            <?php
            }
            else
            {
            ?>

            <div class="approval-complete">

                <?php

                if($order['PaymentStatus']=="Approved")
                {
                    echo "Payment has been approved.";
                }
                else
                {
                    echo "Payment has been rejected.";
                }

                ?>

            </div>

            <?php
            }
            ?>

        </div>

    </div>

</div>

</body>
</html>