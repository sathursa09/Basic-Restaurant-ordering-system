<?php
include 'db.php';

if (!isset($_GET['id'])) {
    die("Invalid request");
}

$id = intval($_GET['id']);

mysqli_query($conn, "DELETE FROM cart WHERE cart_id = $id");

header("Location: cart.php");
exit;
?>
