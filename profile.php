<?php 
include 'db.php'; 
include 'layout.php'; 
showHeader("My Profile"); 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_msg = "";

if (isset($_POST['update_profile'])) {
    $new_location = mysqli_real_escape_string($conn, $_POST['location']);
    $new_contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $new_username = mysqli_real_escape_string($conn, $_POST['username']);

    $update_sql = "UPDATE users SET username='$new_username', location='$new_location', contact='$new_contact' WHERE id=$user_id";

    if (mysqli_query($conn, $update_sql)) {
        $_SESSION['username'] = $new_username;
        $success_msg = "Profile updated!";
    }
}

$res = mysqli_query($conn, "SELECT * FROM users WHERE id=$user_id");
$user = mysqli_fetch_assoc($res);
?>

<div class="row justify-content-center">
    <div class="col-md-6 card p-4 shadow-sm">
        <h3 class="mb-4">Edit Profile</h3>
        <?php if($success_msg) echo "<div class='alert alert-success'>$success_msg</div>"; ?>
        <form method="POST">
            <label class="small fw-bold">Username</label>
            <input type="text" name="username" class="form-control mb-3" value="<?php echo $user['username']; ?>" required>
            
            <label class="small fw-bold">Location</label>
            <input type="text" name="location" class="form-control mb-3" value="<?php echo $user['location']; ?>" required>
            
            <label class="small fw-bold">Contact Number</label>
            <input type="text" name="contact" class="form-control mb-3" value="<?php echo $user['contact']; ?>" required>
            
            <button name="update_profile" class="btn btn-success w-100">Save Changes</button>
        </form>
    </div>
</div>

<?php showFooter(); ?>