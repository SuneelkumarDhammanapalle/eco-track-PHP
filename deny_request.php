<?php
include 'db.php';
session_start();

if(isset($_SESSION['user_id']) && isset($_GET['id'])) {
    $item_id = (int)$_GET['id'];
    $owner_id = $_SESSION['user_id'];

    // Reset status to Available and clear the borrower_id link
    $sql = "UPDATE items SET status='Available', borrower_id=NULL 
            WHERE id=$item_id AND user_id=$owner_id";
    
    if(mysqli_query($conn, $sql)) {
        header("Location: dashboard.php?msg=denied");
        exit();
    }
}
header("Location: dashboard.php");
?>