<?php
session_start();

if(!isset($_SESSION['CustomerID']))
{
    echo "
    <script>
        alert('Please login first before checkout.');
        window.location='login.php';
    </script>";
    exit();
}

include("dbconn.php");

if(empty($_SESSION['cart']))
{
    echo "
    <script>
        alert('Your cart is empty.');
        window.location='cart.php';
    </script>";
    exit();
}

$CustomerID = $_SESSION['CustomerID'];

/* CHECK FIRST ORDER DISCOUNT */
$customerSQL = "SELECT IsFirstOrderUsed FROM customer WHERE CustomerID='$CustomerID'";
$customerQuery = mysqli_query($dbconn, $customerSQL);
$customer = mysqli_fetch_assoc($customerQuery);

$subtotal = 0;

foreach($_SESSION['cart'] as $MenuID => $qty)
{
    $sql = "SELECT * FROM menu WHERE MenuID='$MenuID'";
    $query = mysqli_query($dbconn, $sql);
    $row = mysqli_fetch_assoc($query);

    if($row)
    {
        $subtotal += $row['MenuPrice'] * $qty;
    }
}

$deliveryFee = 5.00;
$discount = 0.00;

if($customer['IsFirstOrderUsed'] == 0)
{
    $discount = 5.00;
}

$total = $subtotal + $deliveryFee - $discount;

if(isset($_POST['placeOrder']))
{
    $name = $_POST['DeliveryName'];
    $phone = $_POST['DeliveryPhone'];
    $address = $_POST['DeliveryAddress'];
    $city = $_POST['DeliveryCity'];
    $postcode = $_POST['DeliveryPostcode'];

    if(!is_dir("payment_proof"))
    {
        mkdir("payment_proof", 0777, true);
    }

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];

    $proofName = $_FILES['PaymentProof']['name'];
    $proofTmp = $_FILES['PaymentProof']['tmp_name'];
    $proofSize = $_FILES['PaymentProof']['size'];

    $proofExt = strtolower(pathinfo($proofName, PATHINFO_EXTENSION));

    if(!in_array($proofExt, $allowedExtensions))
    {
        echo "
        <script>
            alert('Only JPG, JPEG, PNG and PDF receipts are allowed.');
            window.history.back();
        </script>";
        exit();
    }

    if($proofSize > 5 * 1024 * 1024)
    {
        echo "
        <script>
            alert('Receipt file must be less than 5MB.');
            window.history.back();
        </script>";
        exit();
    }

    $newProofName = time() . "_" . preg_replace('/[^A-Za-z0-9._-]/', '_', $proofName);

    move_uploaded_file($proofTmp, "payment_proof/" . $newProofName);

    $orderSQL = "INSERT INTO orders
                 (
                    OrderDate,
                    OrderStatus,
                    TotalPrice,
                    DeliveryFee,
                    CustomerID,
                    DeliveryName,
                    DeliveryPhone,
                    DeliveryAddress,
                    DeliveryCity,
                    DeliveryPostcode,
                    PaymentProof,
                    PaymentStatus
                 )
                 VALUES
                 (
                    NOW(),
                    0,
                    '$total',
                    '$deliveryFee',
                    '$CustomerID',
                    '$name',
                    '$phone',
                    '$address',
                    '$city',
                    '$postcode',
                    '$newProofName',
                    'Pending'
                 )";

    $orderQuery = mysqli_query($dbconn, $orderSQL);

    if($orderQuery)
    {
        $OrderID = mysqli_insert_id($dbconn);

        foreach($_SESSION['cart'] as $MenuID => $qty)
        {
            $menuSQL = "SELECT * FROM menu WHERE MenuID='$MenuID'";
            $menuQuery = mysqli_query($dbconn, $menuSQL);
            $menu = mysqli_fetch_assoc($menuQuery);

            if($menu)
            {
                $soldPrice = $menu['MenuPrice'];
                $detailSubtotal = $soldPrice * $qty;

                $detailSQL = "INSERT INTO orderdetails
                              (
                                OrderID,
                                MenuID,
                                DetailQty,
                                SoldPrice,
                                DetailSubTotal
                              )
                              VALUES
                              (
                                '$OrderID',
                                '$MenuID',
                                '$qty',
                                '$soldPrice',
                                '$detailSubtotal'
                              )";

                mysqli_query($dbconn, $detailSQL);
            }
        }

        /* MARK FIRST ORDER DISCOUNT AS USED */
        if($customer['IsFirstOrderUsed'] == 0)
        {
            mysqli_query($dbconn, "
                UPDATE customer
                SET IsFirstOrderUsed = 1
                WHERE CustomerID = '$CustomerID'
            ");
        }

        unset($_SESSION['cart']);

        echo "
        <script>
            alert('Order placed successfully! Please wait for admin payment approval.');
            window.location='home.php';
        </script>";
        exit();
    }
    else
    {
        echo "Error: " . mysqli_error($dbconn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | E-Kueh KL</title>
    <link rel="stylesheet" href="style.css?v=3">
</head>

<body>

<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<main class="main-content">

    <h1 class="cart-title">Checkout</h1>

    <section class="checkout-page">

        <div class="checkout-form-box">

            <h2>Delivery Details</h2>

            <form method="post" action="" enctype="multipart/form-data">

                <label>Full Name</label>
                <input type="text" name="DeliveryName" placeholder="Enter receiver name" required>

                <label>Phone Number</label>
                <input
                type="text"
                name="DeliveryPhone"
                placeholder="000-000-0000"
                maxlength="12"
                oninput="
                    this.value=this.value
                    .replace(/[^0-9]/g,'')
                    .replace(/(\d{3})(\d{0,3})(\d{0,4})/,function(match,p1,p2,p3){
                        return p1 + (p2 ? '-' + p2 : '') + (p3 ? '-' + p3 : '');
                    });
                "
                required>
                <label>Delivery Address</label>
                <textarea name="DeliveryAddress" placeholder="Enter full delivery address" required></textarea>

                <label>City</label>
                <select name="DeliveryCity" class="checkout-city" required>
                    <option value="">Select Your City</option>

                    <optgroup label="Selangor">
                        <option>Shah Alam</option>
                        <option>Petaling Jaya</option>
                        <option>Subang Jaya</option>
                        <option>Klang</option>
                        <option>Puchong</option>
                        <option>Kajang</option>
                        <option>Bangi</option>
                        <option>Selayang</option>
                        <option>Rawang</option>
                        <option>Cyberjaya</option>
                        <option>Ampang</option>
                    </optgroup>

                    <optgroup label="Kuala Lumpur">
                        <option>Kuala Lumpur</option>
                        <option>Cheras</option>
                        <option>Setapak</option>
                        <option>Wangsa Maju</option>
                        <option>Kepong</option>
                        <option>Sentul</option>
                        <option>Bukit Jalil</option>
                    </optgroup>
                </select>
                
                <br>
                <small class="auto-discount-note">
                    Delivery is currently available only within Selangor & Kuala Lumpur.
                </small>

                <label>Postcode</label>
                <input type="text" name="DeliveryPostcode" maxlength="5" placeholder="Example: 43000" required>

                <br>
                </br>

                <h2>Payment</h2>

                <div class="qr-box">
                    <p>Scan this QR code to make payment</p>
                    <img src="payment/qr.jpg" alt="Payment QR">
                </div>

                <label>Upload Payment Proof</label>
                <input type="file" name="PaymentProof" accept=".jpg,.jpeg,.png,.pdf" required>

                <div class="upload-guideline">
                    <br>
                    <strong>Upload Requirements</strong>

                    <ul>
                        <li>JPG, JPEG, PNG or PDF only</li>
                        <li>Maximum file size: 5MB</li>
                        <li>Upload a clear payment receipt</li>
                    </ul>
                </div>

                <button type="submit"
                        name="placeOrder"
                        class="place-order-btn"
                        onclick="return confirm('Submit this order?');">
                    Submit Order
                </button>

            </form>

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
                <p>RM <?php echo number_format($total, 2); ?></p>
            </div>

            <p class="auto-discount-note">
                <?php
                if($customer['IsFirstOrderUsed'] == 0)
                {
                    echo "RM5 first order discount applied.";
                }
                else
                {
                    echo "First order discount has already been used.";
                }
                ?>
            </p>

        </div>

    </section>

</main>

<?php include("footer.php"); ?>

</body>
</html>