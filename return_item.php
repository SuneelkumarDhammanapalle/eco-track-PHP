<?php
include 'db.php';
session_start();

if(isset($_SESSION['user_id']) && isset($_GET['id'])) {
    $item_id = (int)$_GET['id'];
    $uid = $_SESSION['user_id'];

    // Update status only if the logged-in user actually owns the item
    $sql = "UPDATE items SET status='Available' WHERE id=$item_id AND user_id=$uid";
    
    if(mysqli_query($conn, $sql)) {
        header("Location: dashboard.php?msg=returned");
        exit();
    }
}
header("Location: dashboard.php");
?>