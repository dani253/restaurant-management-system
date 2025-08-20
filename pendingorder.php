<?php
    // Include database connection
    include 'connection.php';

    // Check if the order ID is passed in the URL
    if (isset($_GET['ID'])) {
        // Get the order ID from the URL
        $order_id = $_GET['ID'];

        // Set the new payment status (e.g., 'Completed')
        $new_payment_status = 'Completed';

        // Update the payment status in the database
        $update_query = "UPDATE orders SET payment_status='$new_payment_status' WHERE id='$order_id'";

        if (mysqli_query($con, $update_query)) {
            // Redirect to the orders page after successful update
            header('Location: adminpanel.php');
            exit();
        } else {
            echo "Error updating record: " . mysqli_error($con);
        }
    } else {
        echo "No order ID provided!";
    }

    // Close the database connection
    mysqli_close($con);
?>
