<?php
include 'connection.php';
$name = mysqli_real_escape_string($con, $_POST['username']);
$pass = mysqli_real_escape_string($con, $_POST['password']);

$result = mysqli_query($con, "SELECT * FROM `admin` WHERE name='$name' AND password='$pass'");
if(mysqli_num_rows($result)>0) {
    session_start();
    $row=mysqli_fetch_assoc($result);
    $_SESSION["userID"]=$row["userId"];
    echo "<script>
    alert('Login successful');
    window.location.href = 'adminpanel.php';
    </script>";
} else {
    echo "<script>
    alert('Login failed. Incorrect username or password.');
    window.location.href = 'admin_login.php';
    </script>";
}
?>
