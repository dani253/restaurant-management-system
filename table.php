<?php
include "nav.php";
include 'connection.php';

function getname(int $id, $con) {
  $n = mysqli_query($con, "SELECT name FROM product WHERE ID=$id");
  $na = mysqli_fetch_assoc($n);
  $pname = $na['name'];
  return $pname;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $orderNo = $_POST['order_no'];
    $status = $_POST['status'];

    // Update order status in the orderstest table
    $updateQuery = "UPDATE orderstest SET order_status = '$status' WHERE order_no = $orderNo";
    mysqli_query($con, $updateQuery);

    // If status is 'deliver', insert the order data into the orders table
    if ($status == 'deliver') {
        $getItems = mysqli_query($con, "SELECT * FROM order_items WHERE order_no = $orderNo");

        $productSummary = '';
        $total_price = 0;

        while ($item = mysqli_fetch_assoc($getItems)) {
            $productName = getname($item['product_id'], $con);
            $quantity = $item['quantity'];

            // Only adding product name and quantity to the summary
            $productSummary .= "$productName × $quantity, ";
        }

        // Trim trailing comma and space
        $productSummary = rtrim($productSummary, ', ');

        // Calculate total price
        mysqli_data_seek($getItems, 0); // Reset pointer to loop through the items again for price calculation
        while ($item = mysqli_fetch_assoc($getItems)) {
            $total_price += $item['total'];
        }

        // Insert into orders table
        $user_id = 1;
        $name = 'Guest';
        $number = '00000000000';
        $email = 'guest@example.com';
        $method = 'Cash';
        $address = 'N/A';
        $total_amount = $total_price;
        $placed_on = date('Y-m-d');
        $payment_status = 'paid';
        $order_date = $placed_on;
        $created_at = date('Y-m-d H:i:s');

        mysqli_query($con, "INSERT INTO orders (
            user_id, name, number, email, method, address,
            total_products, total_price, total_amount,
            placed_on, payment_status, order_date, created_at
        ) VALUES (
            '$user_id', '$name', '$number', '$email', '$method', '$address',
            '$productSummary', '$total_price', '$total_amount',
            '$placed_on', '$payment_status', '$order_date', '$created_at'
        )");

        header("Location: invoice.php?order_no=$orderNo");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Product Cards</title>
  <style>
    body {
      font-family: 'Arial', sans-serif;
      margin: 0;
      padding: 20px;
      background-color: #f2f2f2;
    }
    .product-container {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
    }
    .product-card {
      background: red;
      color: white;
      border-radius: 20px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      text-align: center;
      padding: 30px;
      height: auto;
      transition: transform 0.3s, background-color 0.3s;
    }
    .product-card:hover {
      transform: translateY(-5px);
    }
    .form-select {
      margin-top: 10px;
      width: 100%;
    }
    .ok-btn {
      margin-top: 10px;
      background-color: black;
      color: white;
      padding: 8px 12px;
      border-radius: 5px;
      font-size: 14px;
      cursor: pointer;
      border: none;
      opacity: 0.5;
    }
    .ok-btn:hover {
      background-color: #444;
    }
    .ok-btn:enabled {
      opacity: 1;
    }
    @media (max-width: 768px) {
      .product-container {
        grid-template-columns: repeat(2, 1fr);
      }
    }
    @media (max-width: 480px) {
      .product-container {
        grid-template-columns: 1fr;
      }
    }
    .invoice-box {
      margin-top: 50px;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.15);
    }
  </style>
</head>
<body>

<div class="product-container">
  <?php
  $orderSQL = "SELECT * FROM orderstest ORDER BY order_no DESC";
  $allOrders = mysqli_query($con, $orderSQL);

  while ($o = mysqli_fetch_assoc($allOrders)) {
      echo "<form action='table.php' method='POST' enctype='multipart/form-data'>";
      $orderNo = $o['order_no'];
      $status = $o['order_status'];
      $result = mysqli_query($con, "SELECT * FROM order_items WHERE order_no = $orderNo");
      $sum = 0;

      echo "<div class='product-card'>";
      echo "<p><strong>Order No:</strong> $orderNo</p>";

      while ($row = mysqli_fetch_assoc($result)) {
          echo "<hr>
              <p><strong>Product ID:</strong>" . getname($row['product_id'], $con) . "</p>
              <p><strong>Quantity:</strong> {$row['quantity']} × Rs.{$row['price']}</p>
              <p><strong>Total:</strong> Rs.{$row['total']}</p>";
          $sum += $row['total'];
      }

      echo "<p>Bill: $sum</p>
          <select class='form-select status-select' name='status'>
            <option value='pending' " . ($status == 'pending' ? 'selected' : '') . ">Pending</option>
            <option value='deliver' " . ($status == 'deliver' ? 'selected' : '') . ">Deliver</option>
            <option value='take_off' " . ($status == 'take_off' ? 'selected' : '') . ">Take Off</option>
            <option value='cancel' " . ($status == 'cancel' ? 'selected' : '') . ">Cancel</option>
          </select>
          <input type='hidden' name='order_no' value='$orderNo'>
          <button class='ok-btn' type='submit' name='update_status' disabled>OK</button>
        </div>
      </form>";
  }
  ?>
</div>

<script>
  const selects = document.querySelectorAll('.status-select');
  const buttons = document.querySelectorAll('.ok-btn');

  selects.forEach((select, index) => {
    const button = buttons[index];
    updateCardColor(select);
    toggleButton(select, button);

    select.addEventListener('change', function () {
      updateCardColor(this);
      toggleButton(this, button);
    });
  });

  function updateCardColor(selectElement) {
    const card = selectElement.closest('.product-card');
    const status = selectElement.value;

    if (status === 'deliver') {
      card.style.backgroundColor = 'rgb(20 247 20)';
    } else if (status === 'take_off') {
      card.style.backgroundColor = 'orange';
    } else if (status === 'cancel') {
      card.style.backgroundColor = 'yellow';
    } else {
      card.style.backgroundColor = 'red';
    }
  }

  function toggleButton(selectElement, button) {
    if (selectElement.value === 'deliver' || selectElement.value === 'take_off' || selectElement.value === 'cancel') {
      button.disabled = false;
    } else {
      button.disabled = true;
    }
  }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
