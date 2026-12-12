<?php
session_start();
include("dbconn.php");

if(!isset($_SESSION['StaffID']))
{
    echo "
    <script>
        alert('Please login first!');
        window.location='login.php';
    </script>";
    exit();
}

$StaffID = $_SESSION['StaffID'];

$sql = "SELECT * FROM staff WHERE StaffID='$StaffID'";
$query = mysqli_query($dbconn, $sql);

if(!$query || mysqli_num_rows($query) == 0)
{
    echo "
    <script>
        alert('Staff profile not found!');
        window.location='admin_dashboard.php';
    </script>";
    exit();
}

$staff = mysqli_fetch_assoc($query);

if(isset($_POST['updateProfile']))
{
    $StaffName = mysqli_real_escape_string($dbconn, $_POST['StaffName']);
    $StaffPassword = mysqli_real_escape_string($dbconn, $_POST['StaffPassword']);

    $StaffPicture = $staff['StaffPicture'];

    if(!empty($_FILES['StaffPicture']['name']))
    {
        if(!is_dir("staff"))
        {
            mkdir("staff", 0777, true);
        }

        $StaffPicture = time() . "_" . basename($_FILES['StaffPicture']['name']);
        $tmpName = $_FILES['StaffPicture']['tmp_name'];

        move_uploaded_file($tmpName, "staff/" . $StaffPicture);
    }

    $update = "UPDATE staff
               SET StaffName='$StaffName',
                   StaffPassword='$StaffPassword',
                   StaffPicture='$StaffPicture'
               WHERE StaffID='$StaffID'";

    mysqli_query($dbconn, $update);

    $_SESSION['StaffName'] = $StaffName;
    $_SESSION['StaffPicture'] = $StaffPicture;

    echo "
    <script>
        alert('Profile updated successfully!');
        window.location='admin_dashboard.php';
    </script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | E-Kueh KL</title>
    <link rel="stylesheet" href="admin.css">
</head>

<body>

<div class="admin-main">

    <div class="admin-top">
        <div>
            <h1>Edit Profile</h1>
            <p>Update your admin profile information.</p>
        </div>

        <a href="admin_dashboard.php" class="add-product-btn">← Back</a>
    </div>

    <div class="edit-form-card">

        <form method="post" enctype="multipart/form-data">

            <div class="profile-picture-section">

                <label for="StaffPicture">

                    <img
                        id="previewImage"
                        src="<?php 
                            if(!empty($staff['StaffPicture']))
                            {
                                echo 'staff/' . htmlspecialchars($staff['StaffPicture']);
                            }
                            else
                            {
                                echo 'staff/default.png';
                            }
                        ?>"
                        class="profile-preview">

                    <div class="change-overlay">
                        📷 Change Photo
                    </div>

                </label>

                <input
                    type="file"
                    id="StaffPicture"
                    name="StaffPicture"
                    accept="image/*"
                    onchange="previewProfile(event)"
                    hidden>

            </div>

            <label>Staff Name</label>
            <input 
                type="text" 
                name="StaffName" 
                value="<?php echo htmlspecialchars($staff['StaffName']); ?>" 
                required>

            <label>Password</label>
            <input 
                type="text" 
                name="StaffPassword" 
                value="<?php echo htmlspecialchars($staff['StaffPassword']); ?>" 
                required>

            <button type="submit" name="updateProfile">
                Save Profile
            </button>

        </form>

    </div>

</div>

<script>
function previewProfile(event)
{
    const image = document.getElementById('previewImage');
    image.src = URL.createObjectURL(event.target.files[0]);
}
</script>

</body>
</html>