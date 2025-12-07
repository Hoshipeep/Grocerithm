<?php
// checkout.php
include 'db_connect.php';

// 1. Get all items currently in the cart
$sql = "SELECT product_id, quantity FROM cart";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // 2. Loop through each item and deduct stock
    while ($row = $result->fetch_assoc()) {
        $prod_id = $row['product_id'];
        $qty_to_buy = $row['quantity'];

        // Subtract stock in products table
        $update_stock = "UPDATE products SET stock = stock - $qty_to_buy WHERE id = $prod_id";
        $conn->query($update_stock);
    }

    // 3. Clear the cart AFTER stock is updated
    $clear_cart = "DELETE FROM cart";
    if ($conn->query($clear_cart) === TRUE) {
        echo "<script>
                alert('Thank you for your purchase! Stock has been updated.');
                window.location.href = 'productlist.php';
              </script>";
    } else {
        echo "Error clearing cart: " . $conn->error;
    }
} else {
    // Cart was empty
    echo "<script>
            alert('Your cart is empty!');
            window.location.href = 'productlist.php';
          </script>";
}
?>