<?php
if(session_status() == PHP_SESSION_NONE)
{
    session_start();
}

$cartCount = 0;

if(isset($_SESSION['CustomerID']) && isset($_SESSION['cart']) && is_array($_SESSION['cart']))
{
    foreach($_SESSION['cart'] as $qty)
    {
        if(is_numeric($qty))
        {
            $cartCount += $qty;
        }
    }
}
?>

<header class="header">

    <button class="menu-toggle" onclick="toggleSidebar()">
        ☰
    </button>

    <div class="logo-container">

        <img src="images/logo.png"
             alt="E-Kueh KL Logo"
             class="brand-logo">

        <div class="brand-text">
            <h2>E-Kueh KL</h2>
        </div>

    </div>

    <div class="header-right">

        <?php
        if(!isset($hideSearch))
        {
        ?>
            <?php
        if(!isset($hideSearch))
        {
        ?>
            <form action="search.php" method="get" class="search-form">
                <input 
                    type="text" 
                    name="keyword" 
                    placeholder="Search kuih..."
                    value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
            </form>
        <?php
        }
        ?>
        <?php
        }
        ?>

        <?php
        if(isset($_SESSION['CustomerID']))
        {
        ?>
            <a href="logout.php"
               class="icon"
               onclick="return confirm('Are you sure you want to log out?');">
                👤
            </a>
        <?php
        }
        else
        {
        ?>
            <a href="login.php" class="icon">
                👤
            </a>
        <?php
        }
        ?>

        <a href="cart.php" class="cart">
            🛒

            <?php
            if(isset($_SESSION['CustomerID']) && $cartCount > 0)
            {
            ?>
                <span><?php echo $cartCount; ?></span>
            <?php
            }
            ?>

        </a>

    </div>

</header>