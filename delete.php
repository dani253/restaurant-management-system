<?php

    $id=$_GET['ID'];
include 'connection.php';
mysqli_query($con,"DELETE FROM product WHERE ID =$id");
header("location:adminpanel.php");

?>