<?php
session_start();

if(!isset($_SESSION['CustomerID']))
{
    echo "
    <script>
        alert('Please login first to access your cart.');
        window.location='login.php';
    </script>
    ";
    exit();
}

include("dbconn.php");

/* REMOVE ITEM */
if(isset($_GET['remove']))
{
    $MenuID = $_GET['remove'];

    if(isset($_SESSION['cart'][$MenuID]))
    {
        unset($_SESSION['cart'][$MenuID]);
    }

    header("Location: cart.php");
    exit();
}

/* INCREASE QUANTITY */
if(isset($_GET['plus']))
{
    $MenuID = $_GET['plus'];

    if(isset($_SESSION['cart'][$MenuID]))
    {
        $_SESSION['cart'][$MenuID]++;
    }

    header("Location: cart.php");
    exit();
}

/* DECREASE QUANTITY */
if(isset($_GET['minus']))
{
    $MenuID = $_GET['minus'];

    if(isset($_SESSION['cart'][$MenuID]))
    {
        $_SESSION['cart'][$MenuID]--;

        if($_SESSION['cart'][$MenuID] <= 0)
        {
            unset($_SESSION['cart'][$MenuID]);
        }
    }

    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart | E-Kueh KL</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php $hideSearch = true ;
include("header.php"); ?>
<?php include("sidebar.php"); ?>

<main class="main-content" id="mainContent">

    <h1 class="cart-title">Your Cart</h1>

    <?php
    if(empty($_SESSION['cart']))
    {
    ?>

        <div class="empty-cart-box">
            <div class="empty-cart-icon">🛒</div>

            <h2>No kuih added yet</h2>

            <p>Browse delicious traditional kuih and start your order.</p>

            <a href="allkuih.php" class="browse-kuih-btn">
                Browse Kuih
            </a>
        </div>

    <?php
    }
    else
    {
        $subtotal = 0;
    ?>

        <section class="cart-page">

            <div class="cart-items">

                <?php
                foreach($_SESSION['cart'] as $MenuID => $qty)
                {
                    $sql = "SELECT * FROM menu WHERE MenuID='$MenuID'";
                    $query = mysqli_query($dbconn, $sql);
                    $row = mysqli_fetch_assoc($query);

                    if($row)
                    {
                        $itemTotal = $row['MenuPrice'] * $qty;
                        $subtotal += $itemTotal;
                ?>

                    <div class="cart-card">

                        <img src="menu/<?php echo $row['MenuPhoto']; ?>" class="cart-img">

                        <div class="cart-detail">
                            <h3><?php echo $row['MenuDesc']; ?></h3>
                            <p>RM <?php echo number_format($row['MenuPrice'], 2); ?> each</p>
                        </div>

                        <div class="qty-control">

                            <a href="cart.php?minus=<?php echo $MenuID; ?>"
                               class="cart-qty-btn">
                                −
                            </a>

                            <span class="cart-qty-number">
                                <?php echo $qty; ?>
                            </span>

                            <a href="cart.php?plus=<?php echo $MenuID; ?>"
                               class="cart-qty-btn">
                                +
                            </a>

                        </div>

                        <div class="item-total">
                            RM <?php echo number_format($itemTotal, 2); ?>
                        </div>

                        <div class="delete-wrapper">

                            <a href="cart.php?remove=<?php echo $MenuID; ?>"
                               class="cart-delete-btn"
                               onclick="return confirm('Remove this item from cart?');">
                                🗑
                            </a>

                        </div>

                    </div>

                <?php
                    }
                }

               $deliveryFee = 5.00;
            $discount = 0.00;

            $CustomerID = $_SESSION['CustomerID'];

            $customerSQL = "SELECT IsFirstOrderUsed 
                            FROM customer 
                            WHERE CustomerID='$CustomerID'";

            $customerQuery = mysqli_query($dbconn, $customerSQL);
            $customer = mysqli_fetch_assoc($customerQuery);

            if($customer['IsFirstOrderUsed'] == 0 || $customer['IsFirstOrderUsed'] === NULL)
            {
                $discount = 5.00;
            }
                $grandTotal = $subtotal + $deliveryFee - $discount;
                ?>

            </div>

            <div class="order-summary">

                <h2>Order Summary</h2>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <p>RM <?php echo number_format($subtotal, 2); ?></p>
                </div>

                <div class="summary-row">
                    <span>Delivery Fee</span>
                    <p>RM <?php echo number_format($deliveryFee, 2); ?></p>
                </div>

                <div class="summary-row discount-row">
                    <span>First Order Discount</span>
                    <p>- RM <?php echo number_format($discount, 2); ?></p>
                </div>

                <hr>

                <div class="summary-row total-row">
                    <span>Total</span>
                    <p>RM <?php echo number_format($grandTotal, 2); ?></p>
                </div>

                <a href="checkout.php"
                   class="place-order-link"
                   onclick="return confirm('Proceed to checkout?');">
                    Proceed To Checkout
                </a>

            </div>

        </section>

    <?php
    }
    ?>

</main>

<?php include("footer.php"); ?>

</body>
</html>