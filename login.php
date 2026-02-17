<?php 
// 1. Database connection
include 'db.php'; 
// 2. Layout functions
include 'layout.php'; 

// 3. IMPORTANT: Start session at the VERY top
session_start();

if(isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // 4. Check if user exists
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    
    if($row = mysqli_fetch_assoc($result)) {
        // 5. Verify the hashed password
        if(password_verify($password, $row['password'])) {
            
            // 6. Set Session Variables
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];

            // 7. Redirect to dashboard
            header("Location: dashboard.php");
            exit(); // ALWAYS call exit() after a header redirect
            
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No user found with that email.";
    }
}

// Show the header AFTER the redirect logic to prevent "headers already sent" errors
showHeader("Login");
?>

<div class="row justify-content-center">
    <div class="col-md-4">
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h3 class="text-center mb-4">Login</h3>
                <form method="POST">
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-success w-100">Login</button>
                </form>
                <div class="text-center mt-3">
                    <p class="small">New here? <a href="register.php">Create Account</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php showFooter(); ?>