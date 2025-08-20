<?php
include "connection.php";

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['pass'];

    // Check if there is already an admin registered
    $admin_check = mysqli_query($con, "SELECT * FROM admin");

    if (mysqli_num_rows($admin_check) > 0) {
        echo "<script>
        alert('Only one admin account is allowed.');
        window.location.href = 'admin_login.php';
        </script>";
    } else {
        // Insert new admin
        mysqli_query($con, "INSERT INTO admin (name, email, password) VALUES ('$name', '$email', '$pass')");
        header("Location: adminpanel.php");
        exit(); // Ensure to exit after redirect
    }
}
?>
