<?php
include 'db_connect.php';

// Set header to return JSON format
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_POST['product_id'];
    $quantity = intval($_POST['quantity']); 

    // 1. Check if product exists
    $check_sql = "SELECT * FROM cart WHERE product_id = $product_id";
    $result = $conn->query($check_sql);

    if ($result->num_rows > 0) {
        // 2. Update
        $update_sql = "UPDATE cart SET quantity = quantity + $quantity WHERE product_id = $product_id";
        if ($conn->query($update_sql) === TRUE) {
            echo json_encode(["status" => "success", "message" => "Cart updated successfully!"]);
        } else {
            echo json_encode(["status" => "error", "message" => $conn->error]);
        }
    } else {
        // 3. Insert
        $insert_sql = "INSERT INTO cart (product_id, quantity) VALUES ($product_id, $quantity)";
        if ($conn->query($insert_sql) === TRUE) {
            echo json_encode(["status" => "success", "message" => "Item added to cart!"]);
        } else {
            echo json_encode(["status" => "error", "message" => $conn->error]);
        }
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid Request"]);
}
?>