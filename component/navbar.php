<?php
// navbar.php
include_once 'db_connect.php'; // Ensure database connection

// Get cart count
$cart_count = 0;
$cart_sql = "SELECT SUM(quantity) as total FROM cart";
$cart_result = $conn->query($cart_sql);
if ($cart_result->num_rows > 0) {
    $row = $cart_result->fetch_assoc();
    $cart_count = $row['total'] ? $row['total'] : 0;
}
?>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="productlist.php" style="color: #39FF14;">
      Grocerithm
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        
        <li class="nav-item">
          <a class="nav-link" href="productlist.php">Products</a>
        </li>
        
        <li class="nav-item">
          <a class="nav-link btn btn-sm ms-2 px-3 text-white" 
             href="usercart.php" 
             style="background-color: #39FF14; border-radius: 50rem;">
             Cart <span class="badge bg-white text-dark ms-1 rounded-pill"><?php echo $cart_count; ?></span>
          </a>
        </li>

      </ul>
    </div>
  </div>
</nav>