<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include("dbconn.php");

$currentPage = basename($_SERVER['PHP_SELF']);

$staffID = $_SESSION['StaffID'] ?? 0;
$staffName = "Admin";
$staffPicture = "default.jpg";

if ($staffID != 0) {
    $sql = "SELECT StaffName, StaffPicture 
            FROM staff 
            WHERE StaffID = '$staffID'";

    $query = mysqli_query($dbconn, $sql);

    if ($query && mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);

        $staffName = $data['StaffName'];

        if (!empty($data['StaffPicture'])) {
            $staffPicture = $data['StaffPicture'];
        }
    }
}

$profileImage = "staff/" . $staffPicture;

if (!file_exists($profileImage)) {
    $profileImage = "staff/default.jpg";
}
?>

<button class="admin-menu-toggle" onclick="toggleAdminSidebar()">
    ☰
</button>

<div class="admin-sidebar" id="adminSidebar">

    <div class="admin-logo">
        <h1>E-Kueh KL</h1>
        <p>Admin Console</p>
    </div>

    <div class="admin-menu">

        <a href="admin_dashboard.php"
           class="admin-link <?php if($currentPage == 'admin_dashboard.php') echo 'active'; ?>">
            📊 Dashboard
        </a>

        <a href="admin_orders.php"
           class="admin-link <?php if($currentPage == 'admin_orders.php' || $currentPage == 'admin_order_details.php') echo 'active'; ?>">
            📋 Orders List
        </a>

        <a href="admin_product.php"
           class="admin-link <?php if($currentPage == 'admin_product.php' || $currentPage == 'add_product.php' || $currentPage == 'edit_product.php') echo 'active'; ?>">
            📦 Product Inventory
        </a>

        <a href="logout.php"
           class="admin-link admin-logout"
           onclick="return confirm('Are you sure you want to logout?');">
            🚪 Logout
        </a>

    </div>

    <a href="edit_profile.php" class="admin-profile">

        <img src="<?php echo htmlspecialchars($profileImage); ?>" alt="Admin Profile">

        <div>
            <h3><?php echo htmlspecialchars($staffName); ?></h3>
            <p>System Owner</p>
        </div>

    </a>

</div>

<div class="admin-overlay" id="adminOverlay" onclick="toggleAdminSidebar()"></div>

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