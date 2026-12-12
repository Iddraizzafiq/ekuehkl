<?php
session_start();

$isLoggedIn = isset($_SESSION['CustomerID']);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | E-Kueh KL</title>
    <link rel="stylesheet" href="welcome.css?v=5">
    
</head>

<body>

<section class="welcome-hero">

    <div class="welcome-overlay"></div>

    <div class="welcome-navbar">

   <div class="welcome-brand">
    <img src="images/logo.png" alt="Logo">

    <div>
        <h2>E-KUEH KL</h2>
        <p>Traditional Malay Kuih</p>
    </div>
</div>

   <div class="welcome-menu">

    <a href="#about">About Us</a>

    
    
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
   

</div>

</div>

    <div class="welcome-content">
        <h1>Honouring Tradition<br>In Every Celebration</h1>

        <p>
            Freshly made traditional kuih for your family gatherings,
            events and daily cravings. Taste the sweetness of tradition
            with E-Kueh KL.
        </p>

        <div class="welcome-buttons">

            <?php if($isLoggedIn) { ?>

                <a href="allkuih.php" class="welcome-main-btn">
                    Start Order Now
                </a>

            <?php } else { ?>

                <a href="login.php" class="welcome-main-btn">
                    Login To Order
                </a>

                <a href="register.php" class="welcome-outline-btn">
                    Create Account & Get Free Delivery
                </a>

            <?php } ?>

        </div>

</section>
<section class="about-section" id="about">

    <div class="about-container">

        <div class="about-text">
            <h2>About E-Kueh KL</h2>

            <p>
                E-Kueh KL brings authentic Malaysian traditional kuih
                to your doorstep. We are passionate about preserving
                heritage recipes while making ordering convenient for
                modern customers.
            </p>

            <p>
                Every kuih is prepared with care using quality
                ingredients to ensure freshness, taste and
                satisfaction in every bite.
            </p>
        </div>

        <div class="about-image">
            <img src="images/about-kuih.jpg" alt="Traditional Kuih">
        </div>

    </div>

</section>

<section class="cta-section">

    <h2>Ready To Taste Tradition?</h2>

    <p>
        Browse our collection of delicious traditional kuih today.
    </p>

    <a href="allkuih.php" class="cta-btn">
        View All Kuih
    </a>

</section>

</body>
</html>