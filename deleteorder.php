<?php
  $id=$_GET['ID'];
  include 'connection.php';
  mysqli_query($con,"DELETE FROM orders WHERE ID =$id");
  header("location:adminpanel.php");
?>