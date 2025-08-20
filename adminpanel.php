<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<!-- Boxicons -->
	<link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

	<!-- My CSS -->
	<link rel="stylesheet" href="style.css">

	<title>AdminHub</title>
	<style>
@import url('https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap');
</style>
    <style>
		
        @import url('https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Poppins:wght@400;500;600;700&display=swap');

* {
	margin: 0;
	padding: 0;
	box-sizing: border-box;
}

a {
	text-decoration: none;
}

li {
	list-style: none;
}
ul {
    padding-left: 0rem;
}

:root {
	--poppins: 'Poppins', sans-serif;
	--lato: 'Lato', sans-serif;

	--light: #ffffff;
	--blue: #3C91E6;
	--light-blue: #CFE8FF;
	--grey: #eee;
	--dark-grey: #AAAAAA;
	--dark: #342E37;
	--red: #DB504A;
	--yellow: #FFCE26;
	--light-yellow: #FFF2C6;
	--orange: #FD7238;
	--light-orange: #FFE0D3;
}

html {
	overflow-x: hidden;
}

body.dark {
	--light: #0C0C1E;
	--grey: #060714;
	--dark: #FBFBFB;
}

body {
	background: var(--grey);
	overflow-x: hidden;
}





/* SIDEBAR */
#sidebar {
	position: fixed;
	top: 0;
	left: 0;
	width: 280px;
	height: 100%;
	background: var(--light);
	z-index: 2000;
	font-family: var(--lato);
	transition: .3s ease;
	overflow-x: hidden;
	scrollbar-width: none;
}
#sidebar::--webkit-scrollbar {
	display: none;
}
#sidebar.hide {
	width: 60px;
}
#sidebar .brand {
	font-size: 24px;
	font-weight: 700;
	height: 56px;
	display: flex;
	align-items: center;
	color: var(--blue);
	position: sticky;
	top: 0;
	left: 0;
	background: var(--light);
	z-index: 500;
	padding-bottom: 20px;
	box-sizing: content-box;
}
#sidebar .brand .bx {
	min-width: 60px;
	display: flex;
	justify-content: center;
}
#sidebar .side-menu {
	width: 100%;
	margin-top: 48px;
}
#sidebar .side-menu li {
	height: 48px;
	background: transparent;
	margin-left: 6px;
	border-radius: 48px 0 0 48px;
	padding: 4px;
}
#sidebar .side-menu li.active {
	background: var(--grey);
	position: relative;
}
#sidebar .side-menu li.active::before {
	content: '';
	position: absolute;
	width: 40px;
	height: 40px;
	border-radius: 50%;
	top: -40px;
	right: 0;
	box-shadow: 20px 20px 0 var(--grey);
	z-index: -1;
}
#sidebar .side-menu li.active::after {
	content: '';
	position: absolute;
	width: 40px;
	height: 40px;
	border-radius: 50%;
	bottom: -40px;
	right: 0;
	box-shadow: 20px -20px 0 var(--grey);
	z-index: -1;
}
#sidebar .side-menu li a {
	width: 100%;
	height: 100%;
	background: var(--light);
	display: flex;
	align-items: center;
	border-radius: 48px;
	font-size: 16px;
	color: var(--dark);
	white-space: nowrap;
	overflow-x: hidden;
}
#sidebar .side-menu.top li.active a {
	color: var(--blue);
}
#sidebar.hide .side-menu li a {
	width: calc(48px - (4px * 2));
	transition: width .3s ease;
}
#sidebar .side-menu li a.logout {
	color: var(--red);
}
#sidebar .side-menu.top li a:hover {
	color: var(--blue);
}
#sidebar .side-menu li a .bx {
	min-width: calc(60px  - ((4px + 6px) * 2));
	display: flex;
	justify-content: center;
}
/* SIDEBAR */





/* CONTENT */
#content {
	position: relative;
	width: calc(100% - 280px);
	left: 280px;
	transition: .3s ease;
}
#sidebar.hide ~ #content {
	width: calc(100% - 60px);
	left: 60px;
}




/* NAVBAR */
#content nav {
	height: 56px;
	background: var(--light);
	padding: 0 24px;
	display: flex;
	align-items: center;
	grid-gap: 24px;
	font-family: var(--lato);
	position: sticky;
	top: 0;
	left: 0;
	z-index: 1000;
}
#content nav::before {
	content: '';
	position: absolute;
	width: 40px;
	height: 40px;
	bottom: -40px;
	left: 0;
	border-radius: 50%;
	box-shadow: -20px -20px 0 var(--light);
}
#content nav a {
	color: var(--dark);
}
#content nav .bx.bx-menu {
	cursor: pointer;
	color: var(--dark);
}
#content nav .nav-link {
	font-size: 16px;
	transition: .3s ease;
}
#content nav .nav-link:hover {
	color: var(--blue);
}
#content nav form {
	max-width: 400px;
	width: 100%;
	margin-right: auto;
}
#content nav form .form-input {
	display: flex;
	align-items: center;
	height: 36px;
}
#content nav form .form-input input {
	flex-grow: 1;
	padding: 0 16px;
	height: 100%;
	border: none;
	background: var(--grey);
	border-radius: 36px 0 0 36px;
	outline: none;
	width: 100%;
	color: var(--dark);
}
#content nav form .form-input button {
	width: 36px;
	height: 100%;
	display: flex;
	justify-content: center;
	align-items: center;
	background: var(--blue);
	color: var(--light);
	font-size: 18px;
	border: none;
	outline: none;
	border-radius: 0 36px 36px 0;
	cursor: pointer;
}
#content nav .notification {
	font-size: 20px;
	position: relative;
}
#content nav .notification .num {
	position: absolute;
	top: -6px;
	right: -6px;
	width: 20px;
	height: 20px;
	border-radius: 50%;
	border: 2px solid var(--light);
	background: var(--red);
	color: var(--light);
	font-weight: 700;
	font-size: 12px;
	display: flex;
	justify-content: center;
	align-items: center;
}
#content nav .profile img {
	width: 36px;
	height: 36px;
	object-fit: cover;
	border-radius: 50%;
}
#content nav .switch-mode {
	display: block;
	min-width: 50px;
	height: 25px;
	border-radius: 25px;
	background: var(--grey);
	cursor: pointer;
	position: relative;
}
#content nav .switch-mode::before {
	content: '';
	position: absolute;
	top: 2px;
	left: 2px;
	bottom: 2px;
	width: calc(25px - 4px);
	background: var(--blue);
	border-radius: 50%;
	transition: all .3s ease;
}
#content nav #switch-mode:checked + .switch-mode::before {
	left: calc(100% - (25px - 4px) - 2px);
}
/* NAVBAR */





/* MAIN */
#content main {
	width: 100%;
	padding: 36px 24px;
	font-family: var(--poppins);
	max-height: calc(100vh - 56px);
	overflow-y: auto;
}
#content main .head-title {
	display: flex;
	align-items: center;
	justify-content: space-between;
	grid-gap: 16px;
	flex-wrap: wrap;
}
#content main .head-title .left h1 {
	font-size: 36px;
	font-weight: 600;
	margin-bottom: 10px;
	color: var(--dark);
}
#content main .head-title .left .breadcrumb {
	display: flex;
	align-items: center;
	grid-gap: 16px;
}
#content main .head-title .left .breadcrumb li {
	color: var(--dark);
}
#content main .head-title .left .breadcrumb li a {
	color: var(--dark-grey);
	pointer-events: none;
}
#content main .head-title .left .breadcrumb li a.active {
	color: var(--blue);
	pointer-events: unset;
}
#content main .head-title .btn-download {
	height: 36px;
	padding: 0 16px;
	border-radius: 36px;
	background: var(--blue);
	color: var(--light);
	display: flex;
	justify-content: center;
	align-items: center;
	grid-gap: 10px;
	font-weight: 500;
}




#content main .box-info {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
	grid-gap: 24px;
	margin-top: 36px;
}
#content main .box-info li {
	padding: 24px;
	background: var(--light);
	border-radius: 20px;
	display: flex;
	align-items: center;
	grid-gap: 24px;
}
#content main .box-info li .bx {
	width: 80px;
	height: 80px;
	border-radius: 10px;
	font-size: 36px;
	display: flex;
	justify-content: center;
	align-items: center;
}
#content main .box-info li:nth-child(1) .bx {
	background: var(--light-blue);
	color: var(--blue);
}
#content main .box-info li:nth-child(2) .bx {
	background: var(--light-yellow);
	color: var(--yellow);
}
#content main .box-info li:nth-child(3) .bx {
	background: var(--light-orange);
	color: var(--orange);
}
#content main .box-info li .text h3 {
	font-size: 24px;
	font-weight: 600;
	color: var(--dark);
}
#content main .box-info li .text p {
	color: var(--dark);	
}





><;#content main .table-data {
	flex-wrap: wrap;
	grid-gap: px;
	margin-top: 24px;
	width: 100%;
	color: var(--dark);
}
#content main .table-data > div {
	border-radius: 20px;
	background: var(--light);
	padding: 24px;
	overflow-x: auto;
	font-size:11px;

}
#content main .table-data .head {
	display: flex;
	align-items: center;
	grid-gap: 16px;
	margin-bottom: 24px;
}
#content main .table-data .head h3 {
	margin-right: auto;
	font-size: 24px;
	font-weight: 600;
}
#content main .table-data .head .bx {
	cursor: pointer;
}

#content main .table-data .order {
	flex-grow: 1;
	flex-basis: 500px;
}
#content main .table-data .order table {
	width: 100%;
	border-collapse: collapse;
}
#content main .table-data .order table th {
	padding-bottom: 12px;
	font-size: 13px;
	text-align: left;
	border-bottom: 1px solid var(--grey);
}
#content main .table-data .order table td {
	padding: 16px 0;
}
#content main .table-data .order table tr td:first-child {
	align-items: center;
	grid-gap: 12px;
	padding-left: 6px;
}
#content main .table-data .order table td img {
	width: 20px;
	height: 20px;
	border-radius: 50%;
	object-fit: cover;
}
#content main .table-data .order table tbody tr:hover {
	background: var(--grey);
}
#content main .table-data .order table tr td .status {
	font-size: 10px;
	padding: 6px 16px;
	color: var(--light);
	border-radius: 20px;
	font-weight: 700;
}
#content main .table-data .order table tr td .status.completed {
	background: var(--blue);
}
#content main .table-data .order table tr td .status.process {
	background: var(--yellow);
}
#content main .table-data .order table tr td .status.pending {
	background: var(--orange);
}


#content main .table-data .todo {
	flex-grow: 1;
	flex-basis: 300px;
}
#content main .table-data .todo .todo-list {
	width: 100%;
}
#content main .table-data .todo .todo-list li {
	width: 100%;
	margin-bottom: 16px;
	background: var(--grey);
	border-radius: 10px;
	padding: 14px 20px;
	display: flex;
	justify-content: space-between;
	align-items: center;
}
#content main .table-data .todo .todo-list li .bx {
	cursor: pointer;
}
#content main .table-data .todo .todo-list li.completed {
	border-left: 10px solid var(--blue);
}
#content main .table-data .todo .todo-list li.not-completed {
	border-left: 10px solid var(--orange);
}
#content main .table-data .todo .todo-list li:last-child {
	margin-bottom: 0;
}
/* MAIN */
/* CONTENT */









@media screen and (max-width: 768px) {
	#sidebar {
		width: 200px;
	}

	#content {
		width: calc(100% - 60px);
		left: 200px;
	}

	#content nav .nav-link {
		display: none;
	}
}






@media screen and (max-width: 576px) {
	#content nav form .form-input input {
		display: none;
	}

	#content nav form .form-input button {
		width: auto;
		height: auto;
		background: transparent;
		border-radius: none;
		color: var(--dark);
	}

	#content nav form.show .form-input input {
		display: block;
		width: 100%;
	}
	#content nav form.show .form-input button {
		width: 36px;
		height: 100%;
		border-radius: 0 36px 36px 0;
		color: var(--light);
		background: var(--red);
	}

	#content nav form.show ~ .notification,
	#content nav form.show ~ .profile {
		display: none;
	}

	#content main .box-info {
		grid-template-columns: 1fr;
	}

	#content main .table-data .head {
		min-width: 420px;
	}
	#content main .table-data .order table {
		min-width: 420px;
	}
	#content main .table-data .todo .todo-list {
		min-width: 420px;
	}
}
#message{
    /* display:none; */
}
.content{
    display:none;
}
h1 {
            text-align: center;
            color: #333;
        }

        form {
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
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
		.table{
			
			width: 97%;
			font-family: "Nunito", sans-serif;
  font-optical-sizing: auto;
  font-weight: weight;
  font-style: normal;
  margin-left:10px;
			
		}
		.form-select{
			font-size:12px;
			
		}
		
    </style>
</head>
<body>
<?php
include "connection.php";
?>

	<!-- SIDEBAR -->
	<section id="sidebar">
		<a href="#" class="brand">
			<i class='bx bxs-smile'></i>
			<span class="text">7 SPICE</span>
		</a>
		<ul class="side-menu top">
			<li class="active">
				<a href="#" onclick="showDiv(1)">
					<i class='bx bxs-dashboard' ></i>
					<span class="text" >Dashboard</span>
				</a>
			</li>
			<li>
				<a href="#" onclick="showDiv(2)">
					<i class='bx bxs-shopping-bag-alt' ></i>
					<span class="text" > Add Product</span>
				</a>
			</li>
			<li>
				<a href="#" onclick="showDiv(3)">
					<i class='bx bxs-doughnut-chart' ></i>
					<span class="text"  > Store</span>
                   
				</a>
			</li>
			<li>
				<a href="#" onclick="showDiv(4)">
					<i class='bx bxs-message-dots' ></i>
					<span class="text"  >User</span>
				</a>
			</li>
			<!-- <li>
				<a href="#"  onclick="showDiv(5)" >
					<i class='bx bxs-group' ></i>
					<span class="text">Team</span>
				</a>
			</li> -->
		</ul>
		<ul class="side-menu">
		
			<li>
				<a href="admin_login.php" class="logout">
					<i class='bx bxs-log-out-circle' ></i>
					<span class="text">Logout</span>
				</a>
			</li>
		</ul>
	</section>
	<!-- SIDEBAR -->



	<!-- CONTENT -->
	<section id="content">
		<!-- NAVBAR -->
		<nav>
			 <i class='bx bx-menu' ></i>
			<!-- <a href="#" class="nav-link">Categories</a> -->
			 <!-- <form action="#">
				<div class="form-input">
					<input type="search" placeholder="Search...">
					<button type="submit" class="search-btn"><i class='bx bx-search' ></i></button>
				</div>
			</form> -->
			 <!-- <input type="checkbox" id="switch-mode" hidden>
			<label for="switch-mode" class="switch-mode"></label> -->
			<!-- <a href="#" class="notification">
				<i class='bx bxs-bell' ></i>
				<span class="num">8</span>
			</a> 
			<a href="#" class="profile">
				 <img src="img/people.png">
			</a> -->
		</nav>
		<!-- NAVBAR -->

		<!-- MAIN -->
		<main >
			<div class="content" id="div1" style="display: block;">
            <div  class="head-title">
				<div class="left">
					<h1>Dashboard</h1>
					<ul class="breadcrumb">
						<li>
							<a href="#">Dashboard</a>
						</li>
						<li><i class='bx bx-chevron-right' ></i></li>
						<li>
							<a class="active" href="#">Home</a>
						</li>
					</ul>
				</div>
				<!-- <a href="#" class="btn-download">
					<i class='bx bxs-cloud-download' ></i>
					<span class="text">Download PDF</span>
				</a> -->
			</div>
	<?php
$host = 'localhost';
$db = 'babapizza';
$user = 'root';
$pass = '';

$conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Get Today's Sales
$today = date('Y-m-d');
$stmt = $conn->prepare("SELECT COUNT(*) as total_orders, SUM(total_price) as total_sales FROM orders WHERE DATE(order_date) = :today");
$stmt->execute(['today' => $today]);
$todayData = $stmt->fetch(PDO::FETCH_ASSOC);

// Get Yesterday's Sales
$yesterday = date('Y-m-d', strtotime('-1 day'));
$stmt = $conn->prepare("SELECT COUNT(*) as total_orders, SUM(total_price) as total_sales FROM orders WHERE DATE(order_date) = :yesterday");
$stmt->execute(['yesterday' => $yesterday]);
$yesterdayData = $stmt->fetch(PDO::FETCH_ASSOC);

// Get Monthly Sales (this month)
$month = date('m');
$year = date('Y');
$stmt = $conn->prepare("SELECT COUNT(*) as total_orders, SUM(total_price) as total_sales FROM orders WHERE MONTH(order_date) = :month AND YEAR(order_date) = :year");
$stmt->execute(['month' => $month, 'year' => $year]);
$monthlyData = $stmt->fetch(PDO::FETCH_ASSOC);

// Get Last Month's Sales (for comparison)
$lastMonth = date('m', strtotime('first day of last month'));
$lastYear = date('Y', strtotime('first day of last month'));
$stmt = $conn->prepare("SELECT COUNT(*) as total_orders, SUM(total_price) as total_sales FROM orders WHERE MONTH(order_date) = :lastMonth AND YEAR(order_date) = :lastYear");
$stmt->execute(['lastMonth' => $lastMonth, 'lastYear' => $lastYear]);
$lastMonthData = $stmt->fetch(PDO::FETCH_ASSOC);

// Get Total Sales (all time)
$stmt = $conn->prepare("SELECT COUNT(*) as total_orders, SUM(total_price) as total_sales FROM orders");
$stmt->execute();
$totalData = $stmt->fetch(PDO::FETCH_ASSOC);
?>
			<ul class="box-info">
				<li>
				<img src="img/order.gif" width='70px' alt=""> 
				<span class="text">
					
						<h3> <?= $todayData['total_orders'] ?></h3>
						<p>Today Order</p>
					</span>
					

				</li>
				<li>
					<img src="img/sale.gif" width='70px' alt="">
					<span class="text">
						<h3> <?= $todayData['total_sales'] ?? 0 ?> </h3>
						<p>Today Sale</p>
					</span>
					

				</li>
				<li>
				
				<img src="img/order.gif" width='70px' alt=""> 
				<span class='text'>
						<h3><?= $yesterdayData['total_orders'] ?></h3>
						<p>Yesterday's Orders</p>
					</span>
				</li>

				<li>
				
				<img src="img/sale.gif" width='70px' alt="">
				<span class='text'>
						<h3><?= $yesterdayData['total_sales'] ?? 0 ?></h3>
						<p>Yesterday's Sales</p>
					</span>

				</li>
				<li>
				
				<img src="img/order.gif" width='70px' alt=""> 
				<span class='text'>
						<h3> <?= $monthlyData['total_orders'] ?></h3>
						<p>Monthly Order</p>
					</span>
				</li>
				<li>
				
				<img src="img/sale.gif" width='70px' alt="">
				<span class='text'>
						<h3> <?= $monthlyData['total_sales'] ?? 0 ?></h3>
						<p>Monthly Sales</p>
					</span>

				</li>

				<li>
				
				<img src="img/order.gif" width='70px' alt=""> 
				<span class='text'>
						<h3><?= $lastMonthData['total_orders'] ?> </h3>
						<p>Last Month'Order</p>
					</span>

				</li>

				<li>
				
				<img src="img/sale.gif" width='70px' alt="">
				<span class='text'>
						<h3>  <?= $lastMonthData['total_sales'] ?? 0 ?></h3>
						<p>Last Month's Sales</p>
					</span>

				</li>

				<li>
				
				<img src="img/order.gif" width='70px' alt=""> 
				<span class='text'>
						<h3> <?= $totalData['total_orders'] ?></h3>
						<p>Total Order</p>
					</span>

				</li>

				<li>
				
				<img src="img/sale.gif" width='70px' alt="">
				<span class='text'>
						<h3><?= $totalData['total_sales'] ?? 0 ?></h3>
						<p>Total Sales</p>
					</span>

				</li>

			</ul>


			<div class="table-data">
				<div class="order">
					<div class="head">
						<h3>Recent Orders</h3>
						
					</div>
					<table class="table table-bordered">
  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">Product</th>
      <th scope="col">Price</th>
	  <th scope="col">Date</th>
	  <!-- <th scope="col">Payment status</th> -->
	  <th scope="col">Delete</th>


    
    </tr>
  </thead>
  <tbody>
  <?php
	include 'connection.php';
	// $userID=$_SESSION["userID"];
	$result = mysqli_query($con,"SELECT * FROM `orders` ");
     while($row = mysqli_fetch_array($result)) {
		echo "
		        <form action='deleteorder.php' method='POST'>

			<tr>
				<td scope='row'>1</td>
				<td>{$row['total_products']}</td>
				<td>{$row['total_price']}</td>
				<td>{$row['placed_on']}</td>

<td>
<a href='deleteorder.php? ID=$row[id]'><img class='ms-2' src='img/remove.png' width='20px' alt=''></a></td>
	           <td></td>

</select></td>
				
			</tr>
			</form>
		";
	}
?>

  </tbody>
</table>
                    
				</div>
                
            </div>

				<!--  -->
              
		</main>

        <div class="content" id="div2">
    <form action="insert.php" method="POST" enctype="multipart/form-data">
        <label for="name">Product Name:</label>
        <input type="text" id="name" name="name" >

		<!-- <label for="name">Discription</label>
        <input type="text" id="name" name="description" > -->

        <label for="price">Price:</label>
        <input type="number" id="price" name="price" step="0.01" >

        <!-- <label for="discount_price">Discount Price:</label>
        <input type="number" id="discount_price" name="discount_price" step="0.01"> -->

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
            <input type="file" id="image1" name="img1" accept="image/*" required>
            <!-- <input type="file" id="image2" name="img2" accept="image/*" >
            <input type="file" id="image3" name="img3" accept="image/*" >
            <input type="file" id="image4" name="img4" accept="image/*" >
            <input type="file" id="image5" name="img5" accept="image/*" > -->
        </div>
        <button name="submit" class="btn btn-success">Submit</button>
		</form>

        </div>
		
                <div class="content" id="div3">
				<table class="table">
    <thead>
        <tr>
            <th scope="col">ID</th>
            <th scope="col">Name</th>
			<!-- <th scope="col">Discription</th> -->
            <th scope="col">Price</th>
            <!-- <th scope="col">Dis_Price</th> -->
            <th scope="col">Image </th>
            <!-- <th scope="col">Image 2</th>
            <th scope="col">Image 3</th>
            <th scope="col">Image 4</th>
            <th scope="col">Image 5</th> -->
            <th scope="col">Category</th>
			<th scope="col">Edit</th>
			<th scope="col">Delete</th>
			
        </tr>
    </thead>
    <tbody>
	<?php
    include "connection.php";////////////////////////////////////////////////////////////////////kkk
    $record = mysqli_query($con, "SELECT * FROM `product`");
	 while ($row = mysqli_fetch_array($record)) {
            echo "
     <form action='update.php' method='POST' enctype='multipart/form-data'>
	 	        <tr>

      <th scope='row'>$row[ID]</th>
      <td>$row[name]</td>
      <td>$row[price]</td>
      <td><img src='$row[img1]' width='50px'></td>   
      <td>$row[category]</td>
	  <td><a href='update.php? id=$row[ID]'><img src='img/pen.png' width='30px' alt=''></a></td>
	  <td><a href='delete.php? ID=$row[ID]'><img src='img/remove.png' width='30px' alt=''></a></td>
       

    </tr>
	</form>
";}
   ?>
	  <!-- <td><img src='$row[img2]' width='50px'></td>
      <td><img src='$row[img3]' width='50px'></td>
      <td><img src='$row[img4]' width='50px'></td>
      <td><img src='$row[img5]' width='50px'></td> -->
    </tbody>
</table>
				</div>
    <div class="content" id="div4">
	<table class="table">
  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">User</th>
      <th scope="col">Email</th>
	  <th scope="col">Password</th>
      <th scope="col">Delete</th>

    </tr>
  </thead>
  <tbody>
  <?php
    // Include the database connection
    include "connection.php";

    // Query to get all records from the `web_user` table
    $result = mysqli_query($con, 'SELECT * FROM `web_users`');
    
    // Loop through the result and display each row in the table
    while ($row = mysqli_fetch_array($result)) {
        echo "
        		        <form action='userdelete.php' method='POST'>

        <tr>
            <th scope='row'>{$row['userId']}</th> <!-- Replace with the actual unique column (ID) -->
            <td>{$row['name']}</td> <!-- Replace with actual column name for first name -->
            <td>{$row['email']}</td> <!-- Replace with actual column name for last name -->
            <td>{$row['password']}</td> <!-- Replace with actual column name for username -->
            <td><a href='userdelete.php?ID={$row['userId']}'><img src='img/remove.png' width='30px' alt='Delete'></a></td>
        </tr>
        </form>
        ";
    }

    // Close the database connection (optional but good practice)
    mysqli_close($con);
?>

  </tbody>
</table>
	</div>
   
		<!-- MAIN -->
	</section>
	<!-- CONTENT -->
	

	<script src="script.js"></script>
    <script>
        const allSideMenu = document.querySelectorAll('#sidebar .side-menu.top li a');

allSideMenu.forEach(item=> {
	const li = item.parentElement;

	item.addEventListener('click', function () {
		allSideMenu.forEach(i=> {
			i.parentElement.classList.remove('active');
		})
		li.classList.add('active');
	})
});




// TOGGLE SIDEBAR
const menuBar = document.querySelector('#content nav .bx.bx-menu');
const sidebar = document.getElementById('sidebar');

menuBar.addEventListener('click', function () {
	sidebar.classList.toggle('hide');
})







const searchButton = document.querySelector('#content nav form .form-input button');
const searchButtonIcon = document.querySelector('#content nav form .form-input button .bx');
const searchForm = document.querySelector('#content nav form');

searchButton.addEventListener('click', function (e) {
	if(window.innerWidth < 576) {
		e.preventDefault();
		searchForm.classList.toggle('show');
		if(searchForm.classList.contains('show')) {
			searchButtonIcon.classList.replace('bx-search', 'bx-x');
		} else {
			searchButtonIcon.classList.replace('bx-x', 'bx-search');
		}
	}
})





if(window.innerWidth < 768) {
	sidebar.classList.add('hide');
} else if(window.innerWidth > 576) {
	searchButtonIcon.classList.replace('bx-x', 'bx-search');
	searchForm.classList.remove('show');
}


window.addEventListener('resize', function () {
	if(this.innerWidth > 576) {
		searchButtonIcon.classList.replace('bx-x', 'bx-search');
		searchForm.classList.remove('show');
	}
})



const switchMode = document.getElementById('switch-mode');

switchMode.addEventListener('change', function () {
	if(this.checked) {
		document.body.classList.add('dark');
	} else {
		document.body.classList.remove('dark');
	}
})
    </script>
      <script>
        function showMessage() {
            document.getElementById('message').style.display = 'block';
        }
    </script>
      <script>
        function showDiv(divNumber) {
            // Hide all divs
            const divs = document.querySelectorAll('.content');
            divs.forEach(div => {
                div.style.display = 'none';
            });

            // Show the selected div
            const selectedDiv = document.getElementById('div' + divNumber);
            selectedDiv.style.display = 'block';
        }
    </script>
	    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function checkNotifications() {
        $.ajax({
            url: 'check_notifications.php', // PHP script to fetch notifications
            method: 'GET',
            success: function(data) {
                if (data.new_notification) {
                    alert("New notification: " + data.message); // Show notification alert
                    // Optionally update the UI with the notification message
                }
            }
        });
    }

    // Check for notifications every 10 seconds
    setInterval(checkNotifications, 10000);
</script>
