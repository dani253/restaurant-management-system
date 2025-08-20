
<?php
include "nav.php";
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Menu</title>
	<link rel="stylesheet" type="text/css" href="style.css">
    <style>
@import url('https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap');
</style>
	<style>
        @import url('https://fonts.googleapis.com/css2?family=Merriweather+Sans&display=swap');

*{
	margin: 0;
	padding: 0;
	box-sizing: border-box;
}

body{
   
}

h2{
	text-align: center;
	margin-bottom: 5rem;
	font-size: 4rem;
	font-family: "Nunito", serif;
  font-optical-sizing: auto;
  font-weight: 800;
  font-style: normal;
}

.all-products{
    
	display: flex;
	align-items: center;
	justify-content: center;
	flex-wrap: wrap;
    cursor: pointer;
}

.product{
	overflow: hidden;
	background: #ffffff;
	color: #21201e;
	text-align: center;
	width: 300px;
	height: auto;
	padding: 2rem;
	display: flex;
	flex-direction: column;
	align-items: center;
	justify-content: center;
	border-radius: 1.2rem;
	margin: 2rem;
    /* box-shadow: 0px 5px 10px #f96882; */
	


}

.product-price{
	font-family: "Nunito", serif;
  font-optical-sizing: auto;
  font-weight: 400;
  font-style: normal;
	font-size: 18px;
}

.product-title{
	font-family: "Nunito", serif;
  font-optical-sizing: auto;
  font-weight: 700;
  font-style: normal;
	font-size: 18px;
}
.product .product-title, .product .product-price{
	
}

.product:hover img{
	/* scale:  1.1; */
}

.product:hover {
	/* box-shadow: 5px 15px 25px #eeeeee; */
}

.product img {
    width:100% ;
	height: auto;
	transition: all 0.3s;
}
.product img:hover{
	
	transform: scale(1.2);


}

.product a:link, .product a:visited{
	color: #ececec;
	display: inline-block;
	text-decoration: none;
	background-color: #2c3e50;
	padding: 1rem 1rem;
	border-radius: 1rem;
	margin-top: 1rem;
	font-size: 14px;
	transition: all 0.2s;
}
.product-btn{
    color: black;
	display: inline-block;
	text-decoration: none;
	background-color: transparent;
	padding: 1rem 4rem;
	border-radius: 1rem;
	/* margin-top: 1rem; */
	font-size: 14px;
	transition: all 0.2s;
	
    
}
.product-btn:hover{
	color:white;
  background-color:black;
}
.product a:hover{
	/* transform: scale(1.1); */
}
.p{
    display:flex;
    gap: 40px;
    justify-content: center;
	
}
p{
    font-size:15px;
  
}
@media (max-width: 600px) {
    .all-products {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
    }

    .product {
        width: 45%; /* Adjust this to control the width of each card on mobile */
        margin: 1rem 0.5rem; /* Adjust margins as needed */
    }
}
.go{
	display:flex;
	justify-content: center;
    gap: 20px;
}
.goback{
  text-decoration:none;
  font-size:40px;
  color:black;
  margin-top:-30px
}
    </style>
</head>
<body>
	<section class="products">
	<div class="go">
	<h2><a href="index.php" class='goback'><img src="img/left-arrow.png" width='30px' alt=""></a></h2>
	<h2>Burger</h2> 
	</div>        
        	<div class="all-products">
        <?php
include 'connection.php';
$record = mysqli_query($con, "SELECT * FROM product");

while ($row = mysqli_fetch_array($record)) {
    $check_page = $row['category'];
    if ($check_page === 'burger') {
        echo "
			<div class='product'>
            <form action='insertcart.php?imgaddress=$row[img1]' method='POST'>
				 <img src='$row[img1]' width='280px' alt='' >
                    <input type='hidden' name='img1' value='$row[img1]'>
					 <input type='hidden' name='pid' value='$row[ID]'>
				<div class='product-info'>
					<h4 class='product-title'>$row[name]
					</p>
					<div class=''>
                    <p class='product-price'>$row[price]</p>
                    </div>

                     <p><input type='hidden' name='name' value='$row[name]'></p>
                    <p><input type='hidden' name='price' value='$row[price]'></p>
                    <p><input class='alien-item-center' name='qty' type='number' min='1' max='10' value=''></p>
                    <button type='submit' class='product-btn' name='addcart'>Add</button>
				</div>
                </form>
			</div>
            ";
        }
    }
    ?>
		</div>
	</section>

</body>
</html>
