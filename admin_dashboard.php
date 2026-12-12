<?php
session_start();
include("dbconn.php");

$view = $_GET['view'] ?? 'weekly';

$staffName = $_SESSION['StaffName'] ?? "Admin";
$staffPicture = $_SESSION['StaffPicture'] ?? "default.jpg";
$profileImage = "staff/" . $staffPicture;

if ($staffPicture == "" || !file_exists($profileImage)) {
    $profileImage = "staff/default.jpg";
}

if($view == "monthly")
{
    $chartTitle = "Monthly Sales Analytics";

    $chartSQL = "
    SELECT DATE_FORMAT(OrderDate, '%b %Y') AS LabelName,
           SUM(TotalPrice) AS SalesAmount
    FROM orders
    WHERE OrderStatus = 3
    GROUP BY YEAR(OrderDate), MONTH(OrderDate)
    ORDER BY YEAR(OrderDate), MONTH(OrderDate)
    LIMIT 12
    ";
}
else
{
    $view = "weekly";
    $chartTitle = "Weekly Sales Analytics";

    $chartSQL = "
    SELECT DAYNAME(OrderDate) AS LabelName,
           SUM(TotalPrice) AS SalesAmount
    FROM orders
    WHERE OrderStatus = 3
    AND OrderDate >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(OrderDate)
    ORDER BY DATE(OrderDate)
    ";
}

$salesSQL = "SELECT SUM(TotalPrice) AS TotalSales 
             FROM orders 
             WHERE OrderStatus = 3
             AND MONTH(OrderDate) = MONTH(CURDATE())
             AND YEAR(OrderDate) = YEAR(CURDATE())";
$salesQuery = mysqli_query($dbconn, $salesSQL);
$salesRow = mysqli_fetch_assoc($salesQuery);
$totalSales = $salesRow['TotalSales'] ?? 0;

$orderSQL = "SELECT COUNT(*) AS TotalOrders 
             FROM orders 
             WHERE OrderStatus IN (0,1)
             AND MONTH(OrderDate) = MONTH(CURDATE())
             AND YEAR(OrderDate) = YEAR(CURDATE())";
$orderQuery = mysqli_query($dbconn, $orderSQL);
$orderRow = mysqli_fetch_assoc($orderQuery);
$totalOrders = $orderRow['TotalOrders'] ?? 0;

$productSQL = "SELECT COUNT(*) AS TotalProducts FROM menu WHERE IsDisplayed = 1";
$productQuery = mysqli_query($dbconn, $productSQL);
$productRow = mysqli_fetch_assoc($productQuery);
$totalProducts = $productRow['TotalProducts'] ?? 0;

$staffSQL = "SELECT COUNT(*) AS TotalStaff FROM staff";
$staffQuery = mysqli_query($dbconn, $staffSQL);
$staffRow = mysqli_fetch_assoc($staffQuery);
$totalStaff = $staffRow['TotalStaff'] ?? 0;

$chartQuery = mysqli_query($dbconn, $chartSQL);

$labels = [];
$salesData = [];

while($row = mysqli_fetch_assoc($chartQuery))
{
    if($view == "weekly")
    {
        $labels[] = substr($row['LabelName'], 0, 3);
    }
    else
    {
        $labels[] = $row['LabelName'];
    }

    $salesData[] = (float)$row['SalesAmount'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard | E-Kueh KL</title>
    <link rel="stylesheet" href="admin.css?v=20">
</head>

<body>

<?php include("admin_sidebar.php"); ?>

<div class="floating-report-group">
   

    <a href="admin_report.php?type=monthly" class="floating-report-btn monthly-report-btn">
        🖨 Print Report
    </a>
</div>

<div class="admin-main">

    <div class="admin-top">

        <div>
               <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | E-Kueh KL</title>

    <link rel="stylesheet" href="admin.css?v=5">
        </div>

        <div class="dashboard-profile">
            <img src="<?php echo htmlspecialchars($profileImage); ?>" alt="Profile">

            <div>
                <h3><?php echo htmlspecialchars($staffName); ?></h3>
                <p>System Owner</p>
            </div>
        </div>

    </div>

    <div class="dashboard-cards">

        <div class="dash-card">
            <h3>TOTAL SALES</h3>
            <h1>RM <?php echo number_format($totalSales, 2); ?></h1>
        </div>

        <div class="dash-card">
            <h3>REMAINING ORDERS</h3>
            <h1><?php echo $totalOrders; ?></h1>
        </div>

        <div class="dash-card">
            <h3>ACTIVE PRODUCTS</h3>
            <h1><?php echo $totalProducts; ?></h1>
        </div>

        <div class="dash-card">
            <h3>ACTIVE STAFF</h3>
            <h1><?php echo $totalStaff; ?></h1>
        </div>

    </div>

    <div class="chart-box">

        <div class="chart-header">
            <h2><?php echo $chartTitle; ?></h2>

            <div class="chart-toggle">

            <button
                class="<?php if($view=='weekly') echo 'active'; ?>"
                onclick="window.location='admin_dashboard.php?view=weekly'">
                Weekly
            </button>

            <button
                class="<?php if($view=='monthly') echo 'active'; ?>"
                onclick="window.location='admin_dashboard.php?view=monthly'">
                Monthly
            </button>

        </div>
        </div>

        <canvas id="salesChart"></canvas>

    </div>

    <div class="table-box">

        <h2>Recent Orders</h2>

        <table>

            <tr>
                <th>Order ID</th>
                <th>Date</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
            </tr>

            <?php
            $recentSQL = "SELECT orders.*, customer.CustomerName
                          FROM orders
                          JOIN customer
                          ON orders.CustomerID = customer.CustomerID
                          WHERE MONTH(orders.OrderDate) = MONTH(CURDATE())
                          AND YEAR(orders.OrderDate) = YEAR(CURDATE())
                          ORDER BY orders.OrderDate DESC
                          LIMIT 5";

            $recentQuery = mysqli_query($dbconn, $recentSQL);

            if(mysqli_num_rows($recentQuery) > 0) {
                while($row = mysqli_fetch_assoc($recentQuery)) {
            ?>

            <tr>
                <td>ORD-<?php echo str_pad($row['OrderID'], 4, "0", STR_PAD_LEFT); ?></td>
                <td><?php echo date("Y-m-d H:i", strtotime($row['OrderDate'])); ?></td>
                <td><?php echo htmlspecialchars($row['CustomerName']); ?></td>
                <td>RM <?php echo number_format($row['TotalPrice'], 2); ?></td>
                <td>
                    <?php
                    if($row['OrderStatus'] == 0) {
                        echo "<span class='status pending'>Pending</span>";
                    } else if($row['OrderStatus'] == 1) {
                        echo "<span class='status confirm'>Approved</span>";
                    } else if($row['OrderStatus'] == 2) {
                        echo "<span class='status cancelled'>Cancelled</span>";
                    } else if($row['OrderStatus'] == 3) {
                        echo "<span class='status delivered'>Arrived</span>";
                    }
                    ?>
                </td>
            </tr>

            <?php
                }
            } else {
            ?>

            <tr>
                <td colspan="5" style="text-align:center; padding:30px;">
                    No recent orders available.
                </td>
            </tr>

            <?php } ?>

        </table>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('salesChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            label: 'Sales (RM)',
            data: <?php echo json_encode($salesData); ?>,
            borderColor: '#2f6842',
            backgroundColor: 'rgba(47,104,66,0.15)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointBackgroundColor: '#2f6842'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

</body>
</html>