<?php
include 'db.php';

if (!isset($_POST['cart_id']) || !isset($_POST['quantity'])) {
    die("Invalid request");
}

$cart_id = intval($_POST['cart_id']);
$quantity = intval($_POST['quantity']);

mysqli_query(
    $conn,
    "UPDATE cart SET quantity = $quantity WHERE cart_id = $cart_id"
);

header("Location: cart.php");
exit;
?>
