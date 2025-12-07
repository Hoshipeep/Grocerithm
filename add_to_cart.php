<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_POST['product_id'];
    $quantity = intval($_POST['quantity']); // Ensure it's a number

    // 1. Check if product already exists in the cart
    $check_sql = "SELECT * FROM cart WHERE product_id = $product_id";
    $result = $conn->query($check_sql);

    if ($result->num_rows > 0) {
        // 2. If it exists, UPDATE the quantity instead of adding a new row
        $update_sql = "UPDATE cart SET quantity = quantity + $quantity WHERE product_id = $product_id";
        if ($conn->query($update_sql) === TRUE) {
            echo "<script>alert('Cart updated successfully!'); window.location.href='productlist.php';</script>";
        } else {
            echo "Error updating record: " . $conn->error;
        }
    } else {
        // 3. If it doesn't exist, INSERT a new row
        $insert_sql = "INSERT INTO cart (product_id, quantity) VALUES ($product_id, $quantity)";
        if ($conn->query($insert_sql) === TRUE) {
            echo "<script>alert('Item added to cart!'); window.location.href='productlist.php';</script>";
        } else {
            echo "Error: " . $insert_sql . "<br>" . $conn->error;
        }
    }
} else {
    // If someone tries to open this file directly without posting data
    header("Location: productlist.php");
    exit();
}
?>