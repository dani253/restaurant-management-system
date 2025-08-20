<?php
include "connection.php"; // Include your database connection file
$totalPrice = 0;
$quantity = array();
$products = array();
$combine = array();

if (isset($_POST["confirm"])) {
    session_start();
    $USERID = $_SESSION['userID'];

    // Retrieve form data
    $email = $_POST['checkout-email'] ?? '';
    $firstName = $_POST['fname'] ?? '';
    $lastName = $_POST['lname'] ?? '';
    $address = $_POST['address'] ?? '';
    $city = $_POST['city'] ?? '';
    $postalCode = $_POST['checkout-postal'] ?? '';
    $apartment = $_POST['apartment'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $saveInfo = isset($_POST['checkout-checkbox']) ? 'Yes' : 'No';
    $paymentMethod = $_POST['paymentMethod'] ?? '';
    $sameAsShipping = $_POST['paymentMethod2'] ?? '';

    // Fetch cart items for the user
    $sqlCart = "SELECT * FROM `cart` WHERE `user_id` = $USERID";
    $result = mysqli_query($con, $sqlCart);

    if (mysqli_num_rows($result) > 0) {
        $i = 0;
        while ($row = mysqli_fetch_assoc($result)) {
            $totalPrice += ($row["price"] * $row["quantity"]);
            $quantity[] = $row["quantity"];
            $products[] = $row["name"];
            $combine[] = $products[$i] . " * " . $quantity[$i];
            $i++;
        }

        // Combine ordered items into a string
        $orderedItems = implode(" / ", $combine);

        // Prepare SQL to insert into the orders table
        $sqlInsertOrder = "INSERT INTO `orders` (user_id, name, number, email, method, address, total_products, total_price, placed_on, payment_status) 
        VALUES ('$USERID', '$firstName $lastName', '$phone', '$email', '$paymentMethod', '$address, $city, $postalCode, $apartment', '$orderedItems', '$totalPrice', NOW(), 'Pending')";

        // Execute the query
        if (mysqli_query($con, $sqlInsertOrder)) {
            echo "Order placed successfully!";
            header("Location:invoice.php");
        } else {
            echo "Error: " . mysqli_error($con);
        }
    } else {
        echo "No items in the cart.";
    }
} else {
    header("Location:pen_order.php");

}
?>
