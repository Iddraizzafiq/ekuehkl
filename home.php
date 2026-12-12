<?php
session_start();
include("dbconn.php");
$keyword = $_GET['keyword'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Kueh KL</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<?php
if(isset($_SESSION['toast']))
{
?>
    <div id="toast" class="toast-message">
        <?php echo $_SESSION['toast']; ?>
    </div>

    <script>
        setTimeout(() => {
            const toast = document.getElementById("toast");
            if(toast){
                toast.classList.add("show");
            }
        }, 100);

        setTimeout(() => {
            const toast = document.getElementById("toast");
            if(toast){
                toast.classList.remove("show");
            }
        }, 2500);
    </script>
<?php
    unset($_SESSION['toast']);
}
?>

<main class="main-content" id="mainContent">

    <?php
    if(isset($_SESSION['success']))
    {
    ?>
        <div class="success-message">
            <?php echo $_SESSION['success']; ?>
        </div>
    <?php
        unset($_SESSION['success']);
    }
    ?>

    <section class="hero">

        <div class="hero-text">

            <span>Heritage Recipes</span>

            <h1>Tradition, baked fresh daily.</h1>

            <p>
                Authentic Malaysian kuih delivered to your door —
                a taste of nostalgia.
            </p>

        </div>

    </section>

    <section class="menu-section">

        <div class="section-title">
            <h2></h2>
            <p>Fresh daily</p>
        </div>

        <div class="kuih-grid">

            <?php
            $sql = "SELECT * FROM menu
        WHERE IsDisplayed = 1";

        if($keyword != '')
        {
            $sql .= " AND MenuDesc LIKE '%$keyword%'";
        }
            $query = mysqli_query($dbconn, $sql);

            if(mysqli_num_rows($query) > 0)
            {
                while($row = mysqli_fetch_assoc($query))
                {
            ?>

                <div class="kuih-card">

                    <img src="menu/<?php echo $row['MenuPhoto']; ?>" alt="Kuih">

                    <div class="card-content">

                        <h3><?php echo $row['MenuDesc']; ?></h3>

                        <div class="price-section">

                            <p>RM <?php echo number_format($row['MenuPrice'], 2); ?></p>

                            <?php
                            if(isset($_SESSION['CustomerID']))
                            {
                            ?>

                                <form action="addtocart.php" method="post">
                                    <input 
                                        type="hidden" 
                                        name="MenuID" 
                                        value="<?php echo $row['MenuID']; ?>">

                                    <button type="submit" class="fresh-tag add-cart-small">
                                        Add to Cart
                                    </button>
                                </form>

                            <?php
                            }
                            else
                            {
                            ?>

                                <a href="login.php"
                                   class="fresh-tag"
                                   onclick="alert('Please login first before adding items to cart.');">
                                    Add to Cart
                                </a>

                            <?php
                            }
                            ?>

                        </div>

                    </div>

                </div>

            <?php
                }
            }
            else
            {
            ?>

                <div class="empty-menu">
                    <h2>No kuih available yet 🍃</h2>
                    <p>Admin will add menu items soon.</p>
                </div>

            <?php
            }
            ?>

        </div>

    </section>

</main>

<?php include("footer.php"); ?>

<script>
document.querySelectorAll("form").forEach(form => {
    form.addEventListener("submit", function() {
        localStorage.setItem("scrollPosition", window.scrollY);
    });
});

window.addEventListener("load", function() {
    const scrollPosition = localStorage.getItem("scrollPosition");

    if (scrollPosition !== null) {
        window.scrollTo(0, parseInt(scrollPosition));
        localStorage.removeItem("scrollPosition");
    }
});
</script>

</body>
</html>