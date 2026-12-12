<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar" id="sidebar">

    <div class="sidebar-brand">

        <img src="images/logo.png" class="sidebar-logo" alt="Logo">

        <div>
            <h3>E-Kueh KL</h3>
            <p>Fresh kuih daily</p>
        </div>

    </div>

    <div class="sidebar-menu">

        <a href="home.php"
           class="<?php if($currentPage == 'home.php') echo 'active'; ?>">
            <span></span>
            Home
        </a>

        <a href="allkuih.php"
           class="<?php if($currentPage == 'allkuih.php') echo 'active'; ?>">
            <span></span>
            All Kuih
        </a>

        <a href="cart.php"
           class="<?php if($currentPage == 'cart.php') echo 'active'; ?>">
            <span></span>
            My Cart
        </a>

        <a href="customer_order_history.php">Order History</a>

    </div>

        <div class="sidebar-note">
        <span>Special Offer</span>
        <h3>Free delivery on first order</h3>
        <p>Available for new registered customers only.</p>
    </div>

    <div class="sidebar-support">
        <span>Customer Support</span>
        <p>Need assistance with your order?</p>
        <strong>019-311-3827</strong>
    </div>

    <div class="sidebar-footer">
        <span>© 2026</span>
        <p>E-Kueh KL</p>
    </div>

</div>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<script>
function toggleSidebar()
{
    document.getElementById("sidebar").classList.toggle("show");
    document.getElementById("sidebarOverlay").classList.toggle("show");
    document.getElementById("mainContent").classList.toggle("shrink");
}
</script>