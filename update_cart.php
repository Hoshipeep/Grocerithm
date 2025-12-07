<?php
// update_cart.php
include 'db_connect.php';

if (isset($_GET['id']) && isset($_GET['action'])) {
    $cart_id = intval($_GET['id']);
    $action = $_GET['action'];

    // 1. Get current cart quantity AND actual product stock
    $sql = "SELECT c.quantity, p.stock, c.product_id 
            FROM cart c 
            JOIN products p ON c.product_id = p.id 
            WHERE c.id = $cart_id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $current_qty = $row['quantity'];
        $stock_limit = $row['stock'];

        // 2. Determine new quantity
        if ($action == 'plus') {
            // Only increase if we have enough stock
            if ($current_qty < $stock_limit) {
                $new_qty = $current_qty + 1;
            } else {
                // Optional: You could redirect with an error message here
                $new_qty = $current_qty; 
            }
        } elseif ($action == 'minus') {
            // Don't let it go below 1
            if ($current_qty > 1) {
                $new_qty = $current_qty - 1;
            } else {
                $new_qty = 1; 
            }
        }

        // 3. Update the database
        $update_sql = "UPDATE cart SET quantity = $new_qty WHERE id = $cart_id";
        $conn->query($update_sql);
    }
}

// Redirect back to cart
header("Location: usercart.php");
exit();
?>