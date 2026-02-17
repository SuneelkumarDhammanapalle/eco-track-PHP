<?php 
include 'db.php'; 
include 'layout.php'; 
showHeader("Register");

$error = ""; 

if(isset($_POST['register'])) {
    // 1. Capture and Sanitize all inputs
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $pass_plain = $_POST['password'];

    // 2. Check if Username or Email already exists
    $check_sql = "SELECT * FROM users WHERE username = '$user' OR email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $check_sql);
    $existing_user = mysqli_fetch_assoc($result);

    if ($existing_user) {
        if ($existing_user['username'] === $user) {
            $error = "This username is already taken.";
        } else {
            $error = "This email is already registered.";
        }
    } else {
        // 3. Hash password and Insert into Database
        $pass_hashed = password_hash($pass_plain, PASSWORD_DEFAULT);
        
        // IMPORTANT: Ensure your table has 'location' and 'contact' columns!
        $insert_sql = "INSERT INTO users (username, email, password, location, contact) 
                       VALUES ('$user', '$email', '$pass_hashed', '$location', '$contact')";
        
        if(mysqli_query($conn, $insert_sql)) {
            header("Location: login.php?registered=true");
            exit();
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-4 card p-4 shadow-sm border-0">
        <h3 class="mb-4 text-center">Register</h3>

        <?php if(!empty($error)): ?>
            <div class="alert alert-danger py-2 small">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Choose a username" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">City / Location</label>
                <input type="text" name="location" class="form-control" placeholder="e.g. Downtown, New York" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Contact Number</label>
                <input type="text" name="contact" class="form-control" placeholder="e.g. +1 234 567 890" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>

            <button name="register" class="btn btn-success w-100 mb-3">Create Account</button>
        </form>
        
        <p class="text-center small">Already have an account? <a href="login.php" class="text-success">Login here</a></p>
    </div>
</div>

<?php showFooter(); ?>