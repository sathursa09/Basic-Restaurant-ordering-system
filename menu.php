<?php
include 'db.php';
$result = mysqli_query($conn, "SELECT * FROM food_items");
?>

<h2>Food Menu</h2>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <form method="post" action="add_to_cart.php">
        <b><?= $row['food_name'] ?></b><br>
        Price: Rs. <?= $row['price'] ?><br>
        Category: <?= $row['category'] ?><br>

        <input type="hidden" name="food_id" value="<?= $row['food_id'] ?>">
        Quantity:
        <input type="number" name="quantity" value="1" min="1">
        <button type="submit">Add to Order</button>
    </form>
    <hr>
<?php } ?>

<a href="cart.php">View Cart</a>
