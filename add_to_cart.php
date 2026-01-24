<?php
include 'db.php';

if (!isset($_POST['food_id']) || !isset($_POST['quantity'])) {
    die("Invalid request");
}

$food_id = intval($_POST['food_id']);
$quantity = intval($_POST['quantity']);

$check = mysqli_query($conn, "SELECT * FROM cart WHERE food_id = $food_id");

if (mysqli_num_rows($check) > 0) {
    mysqli_query($conn, 
        "UPDATE cart 
         SET quantity = quantity + $quantity 
         WHERE food_id = $food_id"
    );
} else {
    mysqli_query($conn, 
        "INSERT INTO cart (food_id, quantity) 
         VALUES ($food_id, $quantity)"
    );
}

header("Location: cart.php");
exit;
?>
