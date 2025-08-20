
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
          form {
            background: white;
            padding: 20px;
            border-radius: 5px;
            /* box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); */
            max-width: 96%;
            margin: auto;
            
        }

        label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
     
        }

        input[type="text"],
        input[type="number"],
        select,
        input[type="file"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        input[type="submit"] {
            background-color: #5cb85c;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            border-radius: 4px;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background-color: #4cae4c;
        }

        .image-upload {
            display: flex;
            flex-direction: column;
        }

        .image-upload input {
            margin-bottom: 10px;
        }

        @media (max-width: 600px) {
            form {
                padding: 15px;
            }
        }
		.content{
			font-family: "Nunito", sans-serif;
  font-optical-sizing: auto;
  font-weight: <weight>;
  font-style: normal;
		}
        .update{
            text-align:center;
                    }
    </style>
</head>
<body>
    <?php
    include 'nav.php';
    ?>
    <?php
        include 'connection.php';
    $id = $_GET['id'];
    $record = mysqli_query($con,"SELECT * FROM `product` WHERE ID = $id");
    $data = mysqli_fetch_array($record);
    
    ?>
    <div class='update'>
        <h4>Update</h4>
    </div>
     <form action="update1.php" method="POST" enctype="multipart/form-data">
     <input type="text" name='ID' value='<?php echo $data['ID']?>'>

        <label for="name">Product Name:</label>
        <input value='<?php echo $data['name']?>' type="text" id="name" name="name" required>

		

        <label for="price">Price:</label>
        <input value='<?php echo $data['price']?>' type="number" id="price" name="price" step="0.01" required>


        <label for="category">Category:</label>
        <select id="category" name="category" required>
            <option value="home">Home</option>
			<option value="menu">Menu</option>
            <option value="deal">Deal</option>
			<option value="burger">Burger</option>
			<option value="pizza">Pizza</option>
			<option value="fries">Fries</option>
			<option value="drink">Drink</option>
			<option value="slider">Slider</option>
        </select>

        <label for="images">Upload Images (5 max):</label>
        <div class="image-upload">
            <input type="file" id="image1" name="img1" accept="image/*" required> <br>
            <img src="<?php echo $data['img1']?>" width='100px' alt="">
           
        </div>
        <button name="update" class="btn btn-success">Update</button>
		</form>
</body>
</html>
<?php

if(isset($_POST['update'])){
    include 'connection.php';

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