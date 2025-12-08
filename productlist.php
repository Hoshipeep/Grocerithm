<?php
include 'db_connect.php'; // 1. Connect to database
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product Catalog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="css/productlist.css?v=<?php echo time(); ?>">
  </head>
  <body>
    
    <?php include 'component/navbar.php'; ?>

    <div class="container my-5 product-catalog">
        <div class="row">
            <div class="col-12 text-center my-4">
                <h1 class="catalog-header">Our Latest Products</h1>
            </div>
        </div>
        
        <div class="row g-4" id="product-list">
            <?php
            $sql = "SELECT * FROM products";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
            ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="product-card h-100">
                        <div class="product-image-container">
                            <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>" class="product-image">
                        </div>
                        
                        <div class="product-details p-3 d-flex flex-column">
                            
                            <div class="mb-3">
                                <h5 class="product-name"><?php echo $row['name']; ?></h5>
                                <p class="product-meta mb-0"><?php echo $row['category']; ?></p>
                            </div>
                            
                            <div class="mt-auto">
                                <div class="mb-2">
                                    <span class="product-price">₱<?php echo number_format($row['price'], 2); ?></span>
                                </div>

                                <form class="add-to-cart-form">
                                    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                    
                                    <div class="d-flex align-items-center justify-content-between">
                                        <?php if ($row['stock'] > 0) { ?>
                                            <div class="me-2">
                                                <input type="number" name="quantity" value="1" min="1" max="<?php echo $row['stock']; ?>" class="form-control text-center" style="width: 70px;">
                                                <div style="font-size: 0.7rem;" class="text-muted text-center mt-1">
                                                    <?php echo $row['stock']; ?> left
                                                </div>
                                            </div>
                                            <button type="submit" class="btn add-to-cart-btn w-100">Add to Cart</button>
                                        <?php } else { ?>
                                            <button type="button" class="btn btn-secondary w-100" disabled>Out of Stock</button>
                                        <?php } ?>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            <?php
                }
            } else {
                echo "<p class='text-center'>No products found.</p>";
            }
            ?>
        </div>
    </div>

    <div id="customModal" class="custom-modal-overlay">
        <div class="custom-modal-card">
            <div class="modal-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>
            <h3 class="modal-title">Success!</h3>
            <p id="modalMessage" class="modal-text">Item has been added to your cart.</p>
            
            <div class="modal-actions">
                <button type="button" class="btn-modal-secondary" id="closeModalBtn">Keep Shopping</button>
                <a href="usercart.php" class="btn-modal-primary">Go to Cart</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const forms = document.querySelectorAll('.add-to-cart-form');
        const modal = document.getElementById('customModal');
        const closeModalBtn = document.getElementById('closeModalBtn');

        // Function to close the custom modal
        function closeModal() {
            modal.classList.remove('active');
        }

        // Event: Close button clicked
        if(closeModalBtn) {
            closeModalBtn.addEventListener('click', closeModal);
        }

        // Event: Click outside the card (on the background overlay)
        if(modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeModal();
                }
            });
        }

        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault(); 

                const formData = new FormData(this);

                fetch('add_to_cart.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if(data.status === 'success') {
                        // 1. Set the message text
                        document.getElementById('modalMessage').innerText = data.message;
                        
                        // 2. Show the Custom Modal by adding the CSS class
                        modal.classList.add('active');
                    } else {
                        alert("Error: " + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            });
        });
    });
    </script>

  </body>
</html>