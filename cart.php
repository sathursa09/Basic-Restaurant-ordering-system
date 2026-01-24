<?php
include 'db.php';

$result = mysqli_query($conn,
"SELECT cart.cart_id, food_items.food_name, food_items.price, cart.quantity
 FROM cart
 JOIN food_items ON cart.food_id = food_items.food_id"
);
?>

<h2>Your Order</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Food</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Total</th>
    <th>Action</th>
</tr>

<?php
$grand_total = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $total = $row['price'] * $row['quantity'];
    $grand_total += $total;
?>
<tr>
    <td><?= $row['food_name'] ?></td>
    <td><?= $row['price'] ?></td>
    <td>
        <form method="post" action="update_cart.php">
            <input type="hidden" name="cart_id" value="<?= $row['cart_id'] ?>">
            <input type="number" name="quantity" value="<?= $row['quantity'] ?>" min="1">
            <button type="submit">Update</button>
        </form>
    </td>
    <td><?= $total ?></td>
    <td>
        <a href="delete_cart.php?id=<?= $row['cart_id'] ?>">Remove</a>
    </td>
</tr>
<?php } ?>
</table>

<h3>Total Bill: Rs. <?= $grand_total ?></h3>

<a href="menu.php">Back to Menu</a>
