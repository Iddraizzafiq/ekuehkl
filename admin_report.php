<?php
session_start();
include("dbconn.php");

$type = $_GET['type'] ?? 'weekly';

if($type == 'monthly')
{
    $reportTitle = "Monthly Sales Report";

    $chartSQL = "
    SELECT 
        DATE_FORMAT(OrderDate, '%Y-%m') AS SalesPeriod,
        DATE_FORMAT(OrderDate, '%M %Y') AS PeriodLabel,
        SUM(TotalPrice) AS TotalSales
    FROM orders
    WHERE OrderStatus = 3
    GROUP BY DATE_FORMAT(OrderDate, '%Y-%m')
    ORDER BY SalesPeriod DESC
    LIMIT 12
    ";
}
else
{
    $type = 'weekly';
    $reportTitle = "Weekly Sales Report";

    $chartSQL = "
    SELECT 
        DATE(OrderDate) AS SalesPeriod,
        DAYNAME(OrderDate) AS PeriodLabel,
        SUM(TotalPrice) AS TotalSales
    FROM orders
    WHERE OrderStatus = 3
    AND OrderDate >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(OrderDate)
    ORDER BY DATE(OrderDate)
    ";
}

$salesSQL = "SELECT SUM(TotalPrice) AS TotalSales 
             FROM orders 
             WHERE OrderStatus = 3";

$salesQuery = mysqli_query($dbconn, $salesSQL);
$salesRow = mysqli_fetch_assoc($salesQuery);
$totalSales = $salesRow['TotalSales'] ?? 0;

$orderSQL = "SELECT COUNT(*) AS TotalOrders 
             FROM orders 
             WHERE OrderStatus != 2";

$orderQuery = mysqli_query($dbconn, $orderSQL);
$orderRow = mysqli_fetch_assoc($orderQuery);
$totalOrders = $orderRow['TotalOrders'] ?? 0;

$productSQL = "SELECT COUNT(*) AS TotalProducts 
               FROM menu 
               WHERE IsDisplayed = 1";

$productQuery = mysqli_query($dbconn, $productSQL);
$productRow = mysqli_fetch_assoc($productQuery);
$totalProducts = $productRow['TotalProducts'] ?? 0;

$recentSQL = "SELECT orders.*, customer.CustomerName
              FROM orders
              JOIN customer ON orders.CustomerID = customer.CustomerID
              ORDER BY orders.OrderDate DESC
              LIMIT 10";

$recentQuery = mysqli_query($dbconn, $recentSQL);
$chartQuery = mysqli_query($dbconn, $chartSQL);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $reportTitle; ?> | E-Kueh KL</title>
    <link rel="stylesheet" href="admin.css">

    <style>
        body{
            background:#f8f3ea;
            color:#214f32;
        }

        .report-container{
            width:90%;
            margin:40px auto;
            background:white;
            padding:40px;
            border-radius:18px;
        }

        .report-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            border-bottom:2px solid #dfd3bd;
            padding-bottom:20px;
            margin-bottom:30px;
        }

        .report-actions{
            margin-bottom:25px;
            text-align:right;
        }

        .print-btn,
        .type-btn{
            background:#214f32;
            color:white;
            border:none;
            padding:12px 20px;
            border-radius:10px;
            font-weight:bold;
            cursor:pointer;
            text-decoration:none;
            margin-left:8px;
            display:inline-block;
        }

        .type-btn.inactive{
            background:#8a7a68;
        }

        .summary-grid{
            display:grid;
            grid-template-columns:repeat(3, 1fr);
            gap:20px;
            margin-bottom:35px;
        }

        .summary-card{
            background:#fffaf1;
            padding:22px;
            border-radius:15px;
            border:1px solid #dfd3bd;
        }

        .summary-card h3{
            font-size:14px;
            color:#8a7a68;
        }

        .summary-card h2{
            margin-top:10px;
        }

        .report-table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        .report-table th{
            background:#214f32;
            color:white;
            padding:12px;
            text-align:left;
        }

        .report-table td{
            padding:12px;
            border-bottom:1px solid #eee;
        }

        .section-title{
            margin-top:35px;
            color:#214f32;
        }

        @media print{
            .report-actions{
                display:none;
            }

            body{
                background:white;
            }

            .report-container{
                width:100%;
                margin:0;
                padding:20px;
                border-radius:0;
            }
        }
    </style>
</head>

<body>

<div class="report-container">

    <div class="report-actions">

        <a href="admin_dashboard.php" class="back-btn">
            ← Back to Dashboard
        </a>

        <a href="admin_report.php?type=weekly"
           class="type-btn <?php if($type != 'weekly') echo 'inactive'; ?>">
            Weekly
        </a>

        <a href="admin_report.php?type=monthly"
           class="type-btn <?php if($type != 'monthly') echo 'inactive'; ?>">
            Monthly
        </a>

        <button onclick="window.print()" class="print-btn">
            Print Report
        </button>

    </div>

    <div class="report-header">
        <div>
            <h1>E-Kueh KL <?php echo $reportTitle; ?></h1>
            <p>Admin dashboard summary and order report</p>
        </div>

        <div>
            <p><strong>Date:</strong> <?php echo date("d M Y"); ?></p>
        </div>
    </div>

    <div class="summary-grid">

        <div class="summary-card">
            <h3>Total Sales</h3>
            <h2>RM <?php echo number_format($totalSales, 2); ?></h2>
        </div>

        <div class="summary-card">
            <h3>Total Orders</h3>
            <h2><?php echo $totalOrders; ?></h2>
        </div>

        <div class="summary-card">
            <h3>Active Products</h3>
            <h2><?php echo $totalProducts; ?></h2>
        </div>

    </div>

    <h2 class="section-title">
        <?php echo ucfirst($type); ?> Sales Analytics
    </h2>

    <table class="report-table">
        <tr>
            <th>Period</th>
            <th>Label</th>
            <th>Sales</th>
        </tr>

        <?php
        if(mysqli_num_rows($chartQuery) > 0)
        {
            while($chart = mysqli_fetch_assoc($chartQuery))
            {
        ?>
            <tr>
                <td><?php echo $chart['SalesPeriod']; ?></td>
                <td><?php echo $chart['PeriodLabel']; ?></td>
                <td>RM <?php echo number_format($chart['TotalSales'], 2); ?></td>
            </tr>
        <?php
            }
        }
        else
        {
        ?>
            <tr>
                <td colspan="3">No completed sales yet.</td>
            </tr>
        <?php
        }
        ?>
    </table>

    <h2 class="section-title">Recent Orders</h2>

    <table class="report-table">
        <tr>
            <th>Order ID</th>
            <th>Date</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
        </tr>

        <?php
        if(mysqli_num_rows($recentQuery) > 0)
        {
            while($row = mysqli_fetch_assoc($recentQuery))
            {
                if($row['OrderStatus'] == 0) {
                    $status = "Pending";
                } elseif($row['OrderStatus'] == 1) {
                    $status = "Approved";
                } elseif($row['OrderStatus'] == 2) {
                    $status = "Cancelled";
                } else {
                    $status = "Arrived";
                }
        ?>
            <tr>
                <td>ORD-<?php echo str_pad($row['OrderID'], 4, "0", STR_PAD_LEFT); ?></td>
                <td><?php echo date("Y-m-d H:i", strtotime($row['OrderDate'])); ?></td>
                <td><?php echo htmlspecialchars($row['CustomerName']); ?></td>
                <td>RM <?php echo number_format($row['TotalPrice'], 2); ?></td>
                <td><?php echo $status; ?></td>
            </tr>
        <?php
            }
        }
        else
        {
        ?>
            <tr>
                <td colspan="5">No recent orders available.</td>
            </tr>
        <?php
        }
        ?>
    </table>

</div>

</body>
</html>