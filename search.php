<?php
session_start();
include("dbconn.php");

$keyword = "";

if(isset($_GET['keyword']))
{
    $keyword = mysqli_real_escape_string($dbconn, $_GET['keyword']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Result | E-Kueh KL</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<main class="main-content" id="mainContent">

    <section class="allkuih-header">
        <h1>Search Result</h1>

        <?php
        if($keyword != "")
        {
        ?>
            <p>Showing result for "<?php echo htmlspecialchars($keyword); ?>"</p>
        <?php
        }
        else
        {
        ?>
            <p>Please enter a kuih name to search.</p>
        <?php
        }
        ?>
    </section>

    <section class="kuih-grid">

        <?php
        if($keyword != "")
        {
            $sql = "SELECT * FROM menu
                    WHERE IsDisplayed = 1
                    AND MenuDesc LIKE '%$keyword%'";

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

                            <p class="price">
                                RM <?php echo number_format($row['MenuPrice'], 2); ?>
                            </p>

                            <?php
                            if(isset($_SESSION['CustomerID']))
                            {
                            ?>
                                <form action="addtocart.php" method="post">
                                    <input 
                                        type="hidden" 
                                        name="MenuID" 
                                        value="<?php echo $row['MenuID']; ?>">

                                    <button type="submit" class="add-cart-btn">
                                        🛒 Add To Cart
                                    </button>
                                </form>
                            <?php
                            }
                            else
                            {
                            ?>
                                <a href="login.php"
                                   class="add-cart-btn"
                                   onclick="alert('Please login first to add items into cart.');">
                                    🛒 Add To Cart
                                </a>
                            <?php
                            }
                            ?>

                        </div>

                    </div>

        <?php
                }
            }
            else
            {
        ?>
                <div class="empty-menu">
                    <h2>No kuih found 🍃</h2>
                    <p>Try searching another kuih name.</p>
                </div>
        <?php
            }
        }
        ?>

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