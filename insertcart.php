<?php
session_start();
if(isset($_POST["addcart"] )){
    if($_SESSION["userID"]){
    $userID=$_SESSION["userID"];
    $name=$_POST['name'];
    $price=$_POST['price'];
    $qty=$_POST['qty'];
    $img=$_POST['img1'];
    $pid= $_POST['pid'];
    include "connection.php";
    $sqlINSERTCART="INSERT INTO `cart`(`user_id`, `pid`, `name`, `price`, `quantity`, `image`) VALUES ('$userID','$pid','$name','$price','$qty','$img')";
       if(!mysqli_query($con,$sqlINSERTCART)){
        echo "<script>
        alert('failed to insert records');
        </script>";
       }
       else{
        echo "<script>
        alert('added to cart records');
        </script>";
        header("Location:index.php");
       }
                                                            
         
    }
    else{
        header("Location:userlogin.php");
    }
}


?>
