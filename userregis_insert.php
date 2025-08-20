<?php
include "connection.php";

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['pass'];

    // Check if there is already a registered user
    $single_user_check = mysqli_query($con, "SELECT * FROM web_users");
    
    if (mysqli_num_rows($single_user_check) > 0) {
        echo "<script>
        alert('Only one user is allowed to register.');
        window.location.href = 'user_registration.php';
        </script>";
    } else {
        // Check if email is already taken
        $double_email_query = mysqli_query($con, "SELECT * FROM web_users WHERE email='$email'");
        // Check if username is already taken
        $double_user_query = mysqli_query($con, "SELECT * FROM web_users WHERE name='$name'");

        if (mysqli_num_rows($double_email_query) > 0) {
            echo "<script>
            alert('Email already taken');
            window.location.href = 'user_registration.php';
            </script>";
        } elseif (mysqli_num_rows($double_user_query) > 0) {
            echo "<script>
            alert('Username already taken');
            window.location.href = 'user_registration.php';
            </script>";
        } else {
            // Insert new user
            mysqli_query($con, "INSERT INTO web_users (name, email, password) VALUES ('$name', '$email', '$pass')");
            header("Location: index.php");
            exit(); // Ensure to exit after redirect
        }
    }
}
?>
