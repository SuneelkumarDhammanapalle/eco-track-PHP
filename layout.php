<?php
function showHeader($title) {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    echo '
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Eco-Track | '.$title.'</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body { background-color: #f4f7f6; display: flex; flex-direction: column; min-height: 100vh; }
            main { flex: 1; padding: 40px 0; }
            .navbar-brand { font-weight: 800; letter-spacing: -1px; }
            .card { border: none; border-radius: 12px; transition: transform 0.2s; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
            .card:hover { transform: translateY(-5px); }
            footer { background: #1a1a1a; color: #aaa; padding: 30px 0; margin-top: auto; }
            .nav-link { font-weight: 500; }
        </style>
    </head>
    <body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">🌿 ECO-TRACK</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto align-items-center">';
                    
                    // Public Links
                    echo '<a class="nav-link" href="index.php">Browse</a>';
                    echo '<a class="nav-link" href="about.php">About Us</a>';

                    if(isset($_SESSION['user_id'])) {
                        // Logged-in Links
                        echo '<a class="nav-link" href="add_item.php">Add Item</a>';
                        echo '<a class="nav-link text-white fw-bold" href="dashboard.php">My Items</a>';
                        echo '<a class="nav-link" href="profile.php" title="Edit Profile">⚙️ Profile</a>';
                        echo '<a class="btn btn-sm btn-outline-light ms-lg-3 mt-2 mt-lg-0" href="logout.php">Logout</a>';
                    } else {
                        // Guest Links
                        echo '<a class="nav-link" href="login.php">Login</a>';
                        echo '<a class="btn btn-sm btn-light ms-lg-3 mt-2 mt-lg-0" href="register.php">Register</a>';
                    }
                    
    echo '      </div>
            </div>
        </div>
    </nav>
    <main class="container">';
}

function showFooter() {
    echo '
    </main>
    <footer class="text-center">
        <div class="container">
            <p class="mb-1">&copy; 2026 Eco-Track Sustainability Project </p><br>
            <p>Email:ecotrackindia@gmail.com</p>
            <small class="text-muted">Built with PHP, MySQL, and Community Spirit</small>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>';
}
?>