<?php
// checkout.php
include 'db_connect.php';

// IMPORTANT: Tell the browser we are sending JSON, not HTML
header('Content-Type: application/json');

// 1. Get all items currently in the cart
$sql = "SELECT product_id, quantity FROM cart";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // 2. Loop through each item and deduct stock
    while ($row = $result->fetch_assoc()) {
        $prod_id = $row['product_id'];
        $qty_to_buy = $row['quantity'];

        // Subtract stock in products table
        // (Using intval makes it slightly safer)
        $update_stock = "UPDATE products SET stock = stock - $qty_to_buy WHERE id = $prod_id";
        $conn->query($update_stock);
    }

    // 3. Clear the cart AFTER stock is updated
    $clear_cart = "DELETE FROM cart";
    
    if ($conn->query($clear_cart) === TRUE) {
        // SUCCESS: Send JSON back to usercart.php
        echo json_encode([
            "status" => "success",
            "message" => "Thank you! Stock updated and order placed."
        ]);
    } else {
        // DATABASE ERROR
        echo json_encode([
            "status" => "error",
            "message" => "Error clearing cart: " . $conn->error
        ]);
    }
} else {
    // CART EMPTY
    echo json_encode([
        "status" => "error",
        "message" => "Your cart is empty!"
    ]);
}
?>