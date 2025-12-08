<?php
include 'db_connect.php';

// Initialize totals
$grand_total = 0;
$item_count = 0;

// FETCH DATA
$sql = "SELECT c.id as cart_id, c.quantity, p.name, p.price, p.image, p.category 
        FROM cart c 
        JOIN products p ON c.product_id = p.id";
$result = $conn->query($sql);
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shopping Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="css/usercart.css?v=<?php echo time(); ?>">
  </head>
  <body>
    
    <?php include 'component/navbar.php'; ?>

    <div class="container my-5 cart-container">
        <div class="row g-4">
            
            <div class="col-lg-8">
                <div class="cart-details-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="cart-title">Shopping Cart</h2>
                        <span class="text-muted"><?php echo $result->num_rows; ?> Items</span>
                    </div>

                    <div class="row text-uppercase fw-bold text-muted small pb-2 border-bottom cart-header-row">
                        <div class="col-5">Product Details</div>
                        <div class="col-2 text-center">Quantity</div>
                        <div class="col-2 text-end">Price</div>
                        <div class="col-3 text-end">Total</div>
                    </div>

                    <?php
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            $row_total = $row['price'] * $row['quantity'];
                            $grand_total += $row_total;
                            $item_count += $row['quantity'];
                    ?>
                    <div class="row align-items-center py-3 border-bottom cart-item">
                        <div class="col-5 d-flex align-items-center">
                            <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>" class="cart-product-img me-3">
                            <div>
                                <div class="fw-bold cart-product-name"><?php echo $row['name']; ?></div>
                                <div class="text-muted small cart-product-meta"><?php echo $row['category']; ?></div>
                                <a href="remove_item.php?id=<?php echo $row['cart_id']; ?>" 
                                   class="small remove-link"
                                   onclick="return confirm('Are you sure you want to remove this item?');">Remove</a>
                            </div>
                        </div>
                        <div class="col-2 text-center">
                            <div class="d-inline-flex border rounded quantity-control">
                                <a href="update_cart.php?id=<?php echo $row['cart_id']; ?>&action=minus" class="btn btn-sm quantity-btn">-</a>
                                <input type="text" value="<?php echo $row['quantity']; ?>" class="form-control form-control-sm text-center quantity-input border-0" readonly style="width: 40px; background: transparent;">
                                <a href="update_cart.php?id=<?php echo $row['cart_id']; ?>&action=plus" class="btn btn-sm quantity-btn">+</a>
                            </div>
                        </div>
                        <div class="col-2 text-end cart-price">₱<?php echo number_format($row['price'], 2); ?></div>
                        <div class="col-3 text-end fw-bold cart-total">₱<?php echo number_format($row_total, 2); ?></div>
                    </div>
                    <?php 
                        } 
                    } else {
                        echo "<div class='text-center py-5'>
                                <h5 class='text-muted'>Your cart is empty</h5>
                                <a href='productlist.php' class='btn btn-sm btn-primary mt-2' style='background-color: #32CD32; border:none;'>Start Shopping</a>
                              </div>";
                    }
                    ?>
                    <div class="mt-4">
                        <a href="productlist.php" class="continue-shopping-link">&larr; Continue Shopping</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="order-summary-card p-4">
                    <h3 class="order-summary-title mb-4">Order Summary</h3>
                    <div class="d-flex justify-content-between summary-line my-3">
                        <span class="text-muted">ITEMS <?php echo $item_count; ?></span>
                        <span class="fw-bold">₱<?php echo number_format($grand_total, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between summary-line mb-3">
                        <span class="text-muted">SHIPPING</span>
                        <select class="form-select shipping-select" style="width: auto;">
                            <option value="5">Standard - ₱5.00</option>
                            <option value="10">Express - ₱10.00</option>
                        </select>
                    </div>
                    <div class="total-cost-section pt-4 mt-4 border-top">
                        <div class="d-flex justify-content-between summary-line fw-bold fs-5">
                            <span>TOTAL COST</span>
                            <span>₱<?php echo number_format($grand_total > 0 ? $grand_total + 5 : 0, 2); ?></span>
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <?php if ($grand_total > 0) { ?>
                            <form id="checkoutForm">
                                <button type="submit" class="btn checkout-btn w-100">CHECKOUT</button>
                            </form>
                        <?php } else { ?>
                            <button class="btn checkout-btn w-100" disabled>CHECKOUT</button>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="checkoutModal" class="custom-modal-overlay">
        <div class="custom-modal-card">
            <div class="modal-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                    <path d="M9 16l2 2 4-4" stroke-width="2.5"></path> 
                </svg>
            </div>
            <h3 class="modal-title">Order Placed!</h3>
            <p id="checkoutMessage" class="modal-text">Thank you for your purchase. Your order has been processed.</p>
            
            <div class="modal-actions">
                <a href="productlist.php" class="btn-modal-primary">Back to Home</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const checkoutForm = document.getElementById('checkoutForm');
        const modal = document.getElementById('checkoutModal');

        if(checkoutForm) {
            checkoutForm.addEventListener('submit', function(e) {
                e.preventDefault(); // Stop page reload

                const btn = this.querySelector('button');
                const originalText = btn.innerText;
                btn.innerText = "Processing...";
                btn.disabled = true;

                // Call the backend
                fetch('checkout.php', {
                    method: 'POST'
                })
                .then(response => response.json())
                .then(data => {
                    btn.innerText = originalText;
                    btn.disabled = false;

                    if(data.status === 'success') {
                        // Show Modal
                        document.getElementById('checkoutMessage').innerText = data.message;
                        modal.classList.add('active');
                    } else {
                        alert("Error: " + data.message);
                    }
                })
                .catch(error => {
                    btn.innerText = originalText;
                    btn.disabled = false;
                    console.error('Error:', error);
                    alert("Something went wrong. Check console.");
                });
            });
        }
    });
    </script>
  </body>
</html>