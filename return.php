<?php
include 'db.php';
$id = $_GET['id'];
mysqli_query($conn, "UPDATE items SET status = 'Available' WHERE id = '$id'");
header("Location: dashboard.php");
?>