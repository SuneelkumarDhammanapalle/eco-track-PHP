<?php
include 'db.php';
session_start();

if(isset($_SESSION['user_id']) && isset($_GET['id'])) {
    $item_id = (int)$_GET['id'];
    $my_id = $_SESSION['user_id'];

    $sql = "UPDATE items SET status='Pending', borrower_id=$my_id WHERE id=$item_id";
    mysqli_query($conn, $sql);
}
header("Location: index.php");
?>