<?php
session_start();
include 'connection.php';

// Cart item count (unique items only based on 'id' column)
$cartCount = 0;

if (isset($_SESSION['userID'])) {
    $userID = $_SESSION['userID'];
    $result = mysqli_query($con, "SELECT COUNT(DISTINCT id) as totalItems FROM cart WHERE user_id = '$userID'");
    if ($row = mysqli_fetch_assoc($result)) {
        $cartCount = $row['totalItems'] ?? 0;
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>7 Spice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins&display=swap');
    * {
        margin: 0;
        padding: 0;
    }

    .navbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.5rem 1rem;
        font-family: "Poppins", sans-serif;
    }

    .navbar-toggler {
        order: 1;
    }

    .navbar-brand {
        margin: 0 auto;
    }

    .cart-circle {
        width: 20px;
        height: 20px;
        background-color: red;
        color: white;
        font-size: 12px;
        border-radius: 50%;
        position: absolute;
        top: 0;
        right: 0;
        transform: translate(50%, -50%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: "Poppins", sans-serif;
    }

    @media (max-width: 990px) {
        .navbar {
            flex-direction: row;
            justify-content: center;
        }

        .navbar-toggler {
            position: absolute;
            left: -10px;
            top: 50%;
            transform: translateY(-50%);
            order: -1;
        }

        .navbar-brand {
            margin: 0 auto;
            order: 0;
        }

        .container {
            position: relative;
        }
    }

    @media (max-width: 656px) {
        .navbar-toggler {
            left: 10px;
        }
    }
    </style>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg">
      <div class="container position-relative">
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar">
          <span class="navbar-toggler-icon"></span>
        </button>
        <a class="navbar-brand mx-auto" href="#"><p>7 SPICE</p></a>

        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar">
          <div class="offcanvas-header">
            <h5 class="offcanvas-title">7 SPICE</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
          </div>
          <div class="offcanvas-body">
            <ul class="navbar-nav justify-content-center flex-grow-1 pe-3 mt-1 gap-4">
              <li class="nav-item">
                <a class="nav-link active" href="index.php">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link active" href="table.php">Table</a>
              </li>
              <li class="nav-item">
                <a class="nav-link active" href="order.php">Order</a>
              </li>
             
              <!-- Add more links if needed -->
            </ul>
          </div>
        </div>

        <!-- Cart Icon with Item Count -->
        <a href="viewcart.php" class="position-relative">
          <img class="mt-3" src="img/shopping-bag.png" width="25px" alt="Cart">
          <div class="cart-circle"><?php echo $cartCount; ?></div>
        </a>
      </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
