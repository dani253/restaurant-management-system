<?php
include "connection.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the item ID and new quantity from the POST request
    $item_id = $_POST['id'];
    $new_quantity = $_POST['quantity'];

    // Validate the new quantity
    if ($new_quantity > 0) {
        // Update the cart item in the database
        $update_query = "UPDATE cart SET quantity = '$new_quantity' WHERE id = '$id'";
        $result = mysqli_query($con, $update_query);

        if ($result) {
            // Redirect back to the view cart page or display a success message
            header('Location: viewcart.php');
            exit();
        } else {
            echo "Error updating cart: " . mysqli_error($con);
        }
    } else {
        echo "Invalid quantity.";
    }
} else {
    echo "Invalid request method.";
}
?>
