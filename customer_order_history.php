<?php
session_start();
include("dbconn.php");

if(!isset($_SESSION['CustomerID']))
{
    echo "
    <script>
        alert('Please login first');
        window.location='login.php';
    </script>";
    exit();
}

$CustomerID = $_SESSION['CustomerID'];

$sql = "SELECT * FROM orders
        WHERE CustomerID='$CustomerID'
        ORDER BY OrderDate DESC";

$result = mysqli_query($dbconn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History | E-Kueh KL</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<main class="main-content" id="mainContent">

    <section class="menu-section">

        <div class="section-title">
            <h2>Order History</h2>
            <p>View your previous and current orders here.</p>
        </div>

        <div class="order-history-container">

            <table class="order-history-table">

                <tr>
                    <th>Order ID</th>
                    <th>Order Date</th>
                    <th>Order Status</th>
                    <th>Payment Status</th>
                    <th>Action</th>
                </tr>

                <?php
                if(mysqli_num_rows($result) > 0)
                {
                    while($row = mysqli_fetch_assoc($result))
                    {
                ?>
                        <tr>
                            <td class="order-id">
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
                                <?php echo date("d M Y, h:i A", strtotime($row['OrderDate'])); ?>
                            </td>

                            <td>
                                <?php
                                if($row['OrderStatus'] == 0)
                                {
                                    echo "<span class='status-badge status-pending'>Pending</span>";
                                }
                                else if($row['OrderStatus'] == 1)
                                {
                                    echo "<span class='status-badge status-approved'>Approved</span>";
                                }
                                else if($row['OrderStatus']==2)
                                {
                                    echo "<span class='status-badge status-cancelled'>Cancelled</span>";
                                }
                                else if($row['OrderStatus'] == 3)
                                {
                                    echo "<span class='status-badge status-arrived'>Arrived</span>";
                                }
                                ?>
                            </td>

                            <td>
                                <?php echo $row['PaymentStatus']; ?>
                            </td>

                        
                                <td>

                                    <a class="view-btn"
                                    href="customer_order_details.php?OrderID=<?php echo $row['OrderID']; ?>">
                                        View Details
                                    </a>

                                    <?php
                                    if($row['OrderStatus'] == 1)
                                    {
                                    ?>
                                        <a class="arrived-btn"
                                        href="customer_order_arrived.php?OrderID=<?php echo $row['OrderID']; ?>"
                                        onclick="return confirm('Confirm that you have received this order?');">
                                            Order Received
                                        </a>
                                    <?php
                                    }
                                    ?>

                                </td>
                        </tr>
                <?php
                    }
                }
                else
                {
                ?>
                    <tr>
                        <td colspan="5">
                            <div class="empty-orders">
                                <h3>No orders found</h3>
                                <p>You have not placed any order yet.</p>
                            </div>
                        </td>
                    </tr>
                <?php
                }
                ?>

            </table>

            

        </div>

    </section>

</main>

<?php include("footer.php"); ?>

</body>
</html>