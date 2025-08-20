<?php
include 'connection.php';

    $id=$_GET['userId'];
mysqli_query($con,"DELETE FROM web_users WHERE Id =$id");
header("location:viewcart.php");

?>