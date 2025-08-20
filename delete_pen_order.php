<?php

    $id=$_GET['ID'];
include 'connection.php';
mysqli_query($con,"DELETE FROM cart WHERE ID =$id");
header("location:pen_order.php");

?>