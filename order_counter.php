<?php
// Include the connection to the database
include 'connection.php';

// SQL query to count the number of orders
$query = "SELECT COUNT(*) as orders FROM orders";

// Execute the query
$result = mysqli_query($con, $query);

// Fetch the result as an associative array
$data = mysqli_fetch_assoc($result);

// Get the order count from the result
$order_count = $data['orders'];

// Display the order count
echo "Total Orders: " . $order_count;
?>
