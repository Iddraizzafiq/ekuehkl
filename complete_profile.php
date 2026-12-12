<?php
session_start();
include("dbconn.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Profile | E-Kueh KL</title>
   <link rel="stylesheet" href="complete_profile.css?v=2">
</head>

<body>

<div class="profile-box">

    <h1>Complete Your Profile</h1>

    <p>
        Please provide your delivery details before placing an order.
    </p>

    <form method="post" action="save_profile.php">

        <label>Phone Number</label>
        <input
            type="text"
            name="phone"
            placeholder="019-311-3827"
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
        <textarea
            name="address"
            placeholder="House No., Street Name"
            required></textarea>

                 <label>City</label>

<select name="city" class="form-input" required>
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

<small class="delivery-note">
      Delivery is currently available only within Selangor & Kuala Lumpur.
</small>

        <label>Postcode</label>
        <input
            type="text"
            name="postcode"
            placeholder="43000"
            maxlength="5"
            oninput="this.value=this.value.replace(/[^0-9]/g,'');"
            required>

        <button type="submit">
            Save Profile
        </button>

    </form>

</div>

</body>
</html>