<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap Product Collection</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .product-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 40px;
        }
        .product-card {
            width: 22rem;
        }
        .card{
          border:none;
        }
    </style>
  </head>
  <body>

    <!-- Uncomment if you want to display a title -->
    <div class="text-center mb-4">
        <h1>Our Collection</h1>
    </div>

    <div class="product-container">
      <?php
      include 'connection.php';
      $record = mysqli_query($con, "SELECT * FROM product");

      while ($row = mysqli_fetch_array($record)) {
          $check_page = $row['category'];
          if ($check_page === 'collection') {
              echo "
              <div class='card product-card'>
                  <img src='$row[img1]' class='card-img-top' alt='Product Image'>
              </div>
              ";
          }
      }
      ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>
