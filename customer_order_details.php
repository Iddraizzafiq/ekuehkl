<?php
session_start();
include("dbconn.php");

if (!isset($_SESSION['CustomerID'])) {
    echo "
    <script>
        alert('Please login first');
        window.location='login.php';
    </script>";
    exit();
}

$OrderID = intval($_GET['OrderID'] ?? 0);
$CustomerID = $_SESSION['CustomerID'];

$orderStmt = $dbconn->prepare("
    SELECT *
    FROM orders
    WHERE OrderID = ?
    AND CustomerID = ?
");

$orderStmt->bind_param("ii", $OrderID, $CustomerID);
$orderStmt->execute();

$orderResult = $orderStmt->get_result();
$data = $orderResult->fetch_assoc();

if (!$data) {
    echo "
    <script>
        alert('Order not found or access denied');
        window.location='customer_order_history.php';
    </script>";
    exit();
}

$detailsStmt = $dbconn->prepare("
    SELECT *
    FROM orderdetails od
    JOIN menu m ON od.MenuID = m.MenuID
    WHERE od.OrderID = ?
");

$detailsStmt->bind_param("i", $OrderID);
$detailsStmt->execute();

$details = $detailsStmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Details | E-Kueh KL</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<main class="main-content" id="mainContent">

    <section class="menu-section">

        <div class="section-title">
            <h2>Order #<?php echo $data['OrderID']; ?></h2>
            <p>Order Details</p>
        </div>

        <div class="profile-card">

            <p>
                <strong>Order Date:</strong>
                <?php echo date("d M Y, h:i A", strtotime($data['OrderDate'])); ?>
            </p>

            <p>
                <strong>Order Status:</strong>

                <?php
                if($data['OrderStatus'] == 0)
                {
                    echo "<span class='status-pending'>Pending</span>";
                }
                else if($data['OrderStatus'] == 1)
                {
                    echo "<span class='status-approved'>Approved</span>";
                }
                else if($data['OrderStatus'] == 2)
                {
                    echo "<span class='status-cancelled'>Cancelled</span>";
                }
                else if($data['OrderStatus'] == 3)
                {
                    echo "<span class='status-badge status-arrived'>Arrived</span>";
                }
                ?>
            </p>

            <p>
                <strong>Payment Status:</strong>
                <?php echo $data['PaymentStatus']; ?>
            </p>

        </div>

        <div class="order-card">

            <table class="order-detail-table">

                <tr>
                    <th>Kuih</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>

                <?php
                $grandTotal = 0;

                while($row = mysqli_fetch_assoc($details))
                {
                    $subtotal = $row['SoldPrice'] * $row['DetailQty'];
                    $grandTotal += $subtotal;
                ?>

                <tr>
                    <td><?php echo $row['MenuDesc']; ?></td>
                    <td>RM <?php echo number_format($row['SoldPrice'], 2); ?></td>
                    <td><?php echo $row['DetailQty']; ?></td>
                    <td>RM <?php echo number_format($subtotal, 2); ?></td>
                </tr>

                <?php
                }
                ?>

                <tr class="total-row">
                    <td colspan="3" align="right">
                        <strong>Total</strong>
                    </td>
                    <td>
                        <strong>
                            RM <?php echo number_format($grandTotal, 2); ?>
                        </strong>
                    </td>
                </tr>

            </table>

        </div>

        <br>

        <a href="customer_order_history.php" class="fresh-tag">
            ← Back to Order History
        </a>

    </section>

</main>

<?php include("footer.php"); ?>

</body>
</html>