<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | E-Kueh KL</title>
    <link rel="stylesheet" type="text/css" href="login.css?v=20">
</head>

<body>

<div class="login-page">

    <div class="left">
        <img src="images/kuih-banner.jpg" class="login-image">
    </div>

    <div class="right">

        <h3 class="logo">E-Kueh KL</h3>

        <h1>Create Account</h1>

        <p class="subtitle">
            Register as customer to start ordering kuih.
        </p>

        <form class="form-box active" method="post" action="register0.php">

            <label>Full Name</label>
            <input
                type="text"
                name="CustomerName"
                placeholder="Enter your full name"
                required>

            <label>Email</label>
            <input
                type="email"
                name="CustomerEmail"
                placeholder="example@email.com"
                required>

            <label>Phone Number</label>
            <input
                type="text"
                name="CustomerNum"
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

            <label>Address</label>
            <input
                type="text"
                name="CustomerAddress"
                placeholder="Street Name"
                required>

            <label>City</label>

<select name="CustomerCity" class="form-input" required>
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

<small class="delivery-note">Delivery is currently available only within Selangor & Kuala Lumpur.
</small>

            <label>Postcode</label>
            <input
                type="text"
                name="Postcode"
                placeholder="43000"
                maxlength="5"
                oninput="this.value=this.value.replace(/[^0-9]/g,'');"
                required>

            <label>Password</label>
            <input
                type="password"
                name="CustomerPass"
                placeholder="Minimum 7 characters & 1 special character"
                pattern="^(?=.*[^A-Za-z0-9]).{7,}$"
                required>

            <small class="password-note">
                Password must contain at least 7 characters and at least 1 special character.
            </small>

            <button type="submit" name="register" class="btn">
                Create Account
            </button>

            <div class="note">
                Already have an account?
                <a href="login.php">Login here</a>
            </div>

        </form>

    </div>

</div>

</body>
</html>