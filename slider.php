<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Product Cards</title>
  <style>
    body {
      font-family: 'Arial', sans-serif;
      margin: 0;
      padding: 20px;
      background-color: #f2f2f2;
    }

    .product-container {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
    }

    .product-card {
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      text-align: center;
      padding: 50px;
      height:200px;
      transition: transform 0.3s;
	  cursor: pointer;
    }

    .product-card:hover {
      transform: translateY(-5px);
    }

    .product-card img {
      /* width: 100%; */
      height: 100%;
      object-fit: cover;
      border-radius: 4px;
    }

    .price {
      font-size: 16px;
      font-weight: bold;
      margin: 10px 0;
      color: #333;
    }

    .buy-btn {
      background-color: black;
     
      color: rgb(255, 255, 255);
      padding: 8px 12px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
      transition: 0,3s ease;
    }

    .buy-btn:hover {
      background-color: #5f5f5f;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
      .product-container {
        grid-template-columns: repeat(5, 1fr);
      }
    }

    @media (max-width: 768px) {
      .product-container {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 480px) {
      .product-container {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  <div class="product-container">
    <!-- Repeat this card for 10+ products -->
    <div class="product-card">
	<a href="burger.php"><img src="img/burger.gif" alt="Product" /></a>
    </div>

    <!-- Copy more cards below -->
    <!-- For demonstration, add 10 cards -->
    <a href="pizza.php">    <div class="product-card"><img src="img/pizza.gif" alt="Product" /></div>	</a>
	<a href="fries.php">    <div class="product-card"><img src="img/fries.gif" alt="Product" /></div>	</a>
	<a href="drink.php">    <div class="product-card"><img src="img/cold-drink.gif" alt="Product" /></div>	</a>
	<a href="deal.php">    <div class="product-card"><img src="img/ice-cream.gif" alt="Product" /></div></a>
	<a href="deal.php">    <div class="product-card"><img src="img/pasta.png" alt="Product" /></div></a>
	<a href="deal.php">    <div class="product-card"><img src="img/fried-chicken.gif" alt="Product" /></div></a>
	<a href="deal.php">    <div class="product-card"><img src="img/sandwich.gif" alt="Product" /></div></a>
	<a href="deal.php">    <div class="product-card"><img src="img/deal.png" alt="Product" /></div></a>


  </div>

</body>
</html>
