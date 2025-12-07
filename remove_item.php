<?php
include 'db_connect.php';

if (isset($_GET['id'])) {
    $cart_id = intval($_GET['id']);
    
    // Delete the specific item from the cart
    $sql = "DELETE FROM cart WHERE id = $cart_id";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: usercart.php"); // Go back to cart
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    header("Location: usercart.php");
}
?>