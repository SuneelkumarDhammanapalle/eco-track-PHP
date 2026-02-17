<?php
include 'db.php';
session_start();

if(isset($_SESSION['user_id']) && isset($_GET['id'])) {
    $item_id = (int)$_GET['id'];
    $uid = $_SESSION['user_id'];

    // Change status to Lent. This removes it from index.php
    $sql = "UPDATE items SET status='Lent' WHERE id=$item_id AND user_id=$uid";
    
    if(mysqli_query($conn, $sql)) {
        header("Location: dashboard.php?msg=accepted");
        exit();
    }
}
header("Location: dashboard.php");
?>