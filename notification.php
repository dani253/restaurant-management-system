<?php
// Place Order PHP Script
include "connection.php";

if (isset($_POST['confirm'])) {
    // Handle order placement logic
    // ...

    // Insert notification
    $message = "A new order has been placed!";
    mysqli_query($con, "INSERT INTO notifications (message) VALUES ('$message')");

    echo "Order placed successfully!";
}

?>