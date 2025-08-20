<?php
include 'nav.php';
include 'connection.php';

$total = 0; // Initialize total variable

// Get the user id from session or set it manually for testing
$user_id = $_SESSION['userID'] ?? 1; 

// Check if the form is submitted
if (isset($_POST['checkout'])) {
    $name = "Customer Name"; // Replace with actual user data or session data
    $number = "0000000000"; // Replace with actual user data
    $email = "example@example.com"; // Replace with actual user email
    $method = "Cash on Delivery"; // Replace with actual payment method
    $address = "Customer Address"; // Replace with actual address
    $placed_on = date("Y-m-d");
    $payment_status = "pending";
    $order_date = date("Y-m-d H:i:s");
    $created_at = date("Y-m-d H:i:s");

    $cart_query = mysqli_query($con, "SELECT * FROM cart WHERE user_id = $user_id");

    $total_products = "";
    $total_price = 0;
     //create order and get order no.
     if (mysqli_query($con, "INSERT INTO orderstest (order_status) VALUES ('pending')")) {
        $order_no = $con->insert_id;
        echo "Order No: " . $order_no;
    } else {
        echo "Error: " . mysqli_error($con);
    }

    while ($row = mysqli_fetch_assoc($cart_query)) {
        /* New modified code*/ 
       
        // inserting order into orderitems table
        $product_id = $row['pid'];
        $quantity = $row['quantity'];
        $price = $row['price']; // Assuming cart table has this, or pull from products table if needed
        $total = $price * $quantity;
    
        // Insert into order_items
        $insert_item = "INSERT INTO order_items (order_no, product_id, quantity, price, total) 
                        VALUES ($order_no, $product_id, $quantity, $price, $total)";
        
        if (!mysqli_query($con, $insert_item)) {
            echo "Error inserting item: " . mysqli_error($con);
        }

        








        $product_line = $row['name'] . " (" . $row['quantity'] . ")";
        $total_products .= $product_line . ", ";
        $total_price += ($row['price'] * $row['quantity']);
    }

    $total_products = rtrim($total_products, ", ");
    $total_amount = $total_price;

    // Insert order data into the pending table
    $insert = mysqli_query($con, "INSERT INTO pending_data 
        (user_id, name, number, total_products, total_price, total_amount, placed_on, payment_status, order_date, created_at)
        VALUES 
        ('$user_id', '$name', '$number',   '$total_products', '$total_price', '$total_amount', '$placed_on', '$payment_status', '$order_date', '$created_at')");

    if ($insert) {
        // After successfully inserting the order, redirect to the orders page
        header("Location: table.php");
        exit();
    } else {
        echo "<script>alert('Failed to place order.');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        .cart {
            max-width: 100%;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            font-family: "Poppins", system-ui;
            font-weight: 300;
            font-style: normal;
        }

        h1 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .product-image {
            width: 50px;
            height: auto;
        }

        .qty-input {
            width: 60px;
        }

        .cart-total {
            text-align: right;
            font-size: 1.2em;
            margin-top: 20px;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            padding: 20px;
        }

        .checkout-box {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
            width: 300px;
        }

        h2 {
            margin-bottom: 20px;
        }

        .checkout-button {
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .checkout-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <div class="cart">
        <h1>Your Cart</h1>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Remove</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $record = mysqli_query($con, "SELECT * FROM `cart` WHERE user_id = $user_id");

                while ($row = mysqli_fetch_array($record)) {
                    $subtotal = $row['price'] * $row['quantity'];
                    $total += $subtotal;

                    echo "
                    <tr>
                        <td>{$row['id']}</td>
                        <td><img src='{$row['image']}' alt='Product Image' class='product-image'></td>
                        <td>{$row['name']}</td>
                        <td>{$row['price']}</td>
                        <td>{$row['quantity']}</td>
                        <td class='total-price'>$subtotal</td>
                        <td><a href='deletecart.php?ID={$row['id']}'><img src='img/remove.png' width='30px' alt=''></a></td>
                    </tr>
                    ";
                }
                ?>
            </tbody>
        </table>

        <div class="container">
            <div class="checkout-box">
                <h2>Checkout</h2>
                <p>Your total is: <span id="final-total"><?php echo $total; ?></span></p>
                <form method="POST" action="">
                    <button class="checkout-button" name="checkout">Proceed to Checkout</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
