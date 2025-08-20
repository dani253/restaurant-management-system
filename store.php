<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<table class="table">
  <thead>
    <tr>
      <th scope="col">1</th>
      <th scope="col">Name</th>
      <th scope="col">Price</th>
      <th scope="col">Dis_Price</th>
	  <th scope="col">img1</th>
      <th scope="col">img2</th>
      <th scope="col">img3</th>
	  <th scope="col">img4</th>
      <th scope="col">img5</th>
      <th scope="col">imgcategory</th>
	  
    </tr>
  </thead>
  <tbody>
   <?php
    include "connection.php";
    $record = mysqli_query($con, "SELECT * FROM `product`");
	 while ($row = mysqli_fetch_array($record)) {
            echo "
	        <tr>
      <th scope='row'>$row[ID]</th>
      <td>$row[name]</td>
      <td>$row[price]</td>
	  <td>$row[disprice]</td>
      <td><img src='$row[img1]'></td>
      <td><img src='$row[img2]'></td>
      <td><img src='$row[img3]'></td>
      <td><img src='$row[img4]'></td>
      <td><img src='$row[img5]'></td>
      <td>$row[category]</td>


    </tr>
";}
   ?>
	
   
  </tbody>
</table>
</body>
</html>