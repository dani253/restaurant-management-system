
<?php
include 'connection.php';
if(isset($_POST['update'])){
    $id =$_POST['ID'];
    $name = $_POST['name'];
    $discription =$_POST['description'];
    $price = $_POST['price'];
    $dis_price = $_POST['discount_price'];
    $category = $_POST['category'];
    
    $image1 = $_FILES['img1'];
    $img_location = $_FILES['img1']['tmp_name'];
    $image_name =$_FILES['img1']['name'];
    $img_des1 = "upload/".$image_name;
    move_uploaded_file($img_location, "upload/".$image_name);
  
    $image2 = $_FILES['img2'];
    $img_location = $_FILES['img2']['tmp_name'];
    $image_name =$_FILES['img2']['name'];
    $img_des2 = "upload/".$image_name;
    move_uploaded_file($img_location, "upload/".$image_name);
  
    $image3 = $_FILES['img3'];
    $img_location = $_FILES['img3']['tmp_name'];
    $image_name =$_FILES['img3']['name'];
    $img_des3 = "upload/".$image_name;
    move_uploaded_file($img_location, "upload/".$image_name);
  
    $image4 = $_FILES['img4'];
    $img_location = $_FILES['img4']['tmp_name'];
    $image_name =$_FILES['img4']['name'];
    $img_des4 = "upload/".$image_name;
    move_uploaded_file($img_location, "upload/".$image_name);
  
    $image5 = $_FILES['img5'];
    $img_location = $_FILES['img5']['tmp_name'];
    $image_name =$_FILES['img5']['name'];
    $img_des5 = "upload/".$image_name;
    move_uploaded_file($img_location, "upload/".$image_name);

    mysqli_query($con,"UPDATE `product` SET `name`='$name',`description`='$discription',`price`='$price',`disprice`='$dis_price',`img1`='$img_des1',`img2`='$img_des2',`img3`='$img_des3',`img4`='$img_des4',`img5`='$img_des5',`category`='$category' WHERE ID =$id");
    header("location:adminpanel.php");

}
?>