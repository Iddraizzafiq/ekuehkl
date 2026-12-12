<!DOCTYPE html>
<html>
<head>
    <title>E-Kueh KL Login</title>
    <link rel="stylesheet" type="text/css" href="login.css">
</head>

<body>

<div class="login-page">

    <div class="left">
        <img src="images/kuih-banner.jpg" class="login-image">
    </div>

    <div class="right">

        <h3 class="logo">E-Kueh KL</h3>

        <h1>Login Account</h1>
        <p class="subtitle">
            Welcome back! Please login to continue.
        </p>

        <div class="tabs">
            <button class="tab active" onclick="showForm('customer', event)">
                Customer
            </button>

            <button class="tab" onclick="showForm('admin', event)">
                Admin
            </button>
        </div>

        <form class="form-box active" id="customer" method="post" action="login0.php">

            <input type="hidden" name="role" value="customer">

            <label>Email</label>
            <input type="email" name="email" placeholder="you@gmail.com" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" required>

            <button type="submit" class="btn">
                Login as Customer
            </button>

            <a href="auth.php" class="google-btn">
                Login with Google
            </a>

            <div class="note">
                New customer?
                <a href="register.php">Create Account</a>
            </div>

        </form>

        <form class="form-box" id="admin" method="post" action="login0.php">

            <input type="hidden" name="role" value="admin">

            <label>Staff Token</label>
            <input type="text" name="email" placeholder="Enter staff token" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" required>

            <button type="submit" class="btn">
                Login as Admin
            </button>

            <div class="note">
                Authorised staff only
            </div>

        </form>

    </div>

</div>

<script>
function showForm(type, event)
{
    document.querySelectorAll('.form-box').forEach(function(form){
        form.classList.remove('active');
    });

    document.querySelectorAll('.tab').forEach(function(tab){
        tab.classList.remove('active');
    });

    document.getElementById(type).classList.add('active');
    event.target.classList.add('active');
}
</script>

</body>
</html>