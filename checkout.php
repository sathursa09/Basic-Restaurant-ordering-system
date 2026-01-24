<?php
include 'db.php';
mysqli_query($conn, "DELETE FROM cart");
?>

<h2>Order Placed Successfully!</h2>
<p>Thank you for your order.</p>

<a href="menu.php">Back to Menu</a>
