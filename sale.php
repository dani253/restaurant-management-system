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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Sales Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f4f4f4;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        .card {
            background: #f9f9f9;
            border-left: 5px solid #007bff;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .card h2 {
            font-size: 20px;
            margin-bottom: 10px;
            color: #444;
        }

        .card p {
            font-size: 16px;
            color: #555;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Sales Summary</h1>

    <!-- Today's Orders -->
    <div class="card">
        <h2>Today's Orders</h2>
        <p>Orders: <?= $todayData['total_orders'] ?> | Sales: Rs. <?= $todayData['total_sales'] ?? 0 ?></p>
    </div>

    <!-- Yesterday's Orders -->
    <div class="card">
        <h2>Yesterday's Orders</h2>
        <p>Orders: <?= $yesterdayData['total_orders'] ?> | Sales: Rs. <?= $yesterdayData['total_sales'] ?? 0 ?></p>
    </div>

    <!-- Monthly Sales (Current Month) -->
    <div class="card">
        <h2>Monthly Sales (<?= date('F') ?>)</h2>
        <p>Orders: <?= $monthlyData['total_orders'] ?> | Sales: Rs. <?= $monthlyData['total_sales'] ?? 0 ?></p>
    </div>

    <!-- Last Month's Sales -->
    <div class="card">
        <h2>Last Month's Sales</h2>
        <p>Orders: <?= $lastMonthData['total_orders'] ?> | Sales: Rs. <?= $lastMonthData['total_sales'] ?? 0 ?></p>
    </div>

    <!-- Total Sales (All Time) -->
    <div class="card">
        <h2>Total Sales</h2>
        <p>Orders: <?= $totalData['total_orders'] ?> | Sales: Rs. <?= $totalData['total_sales'] ?? 0 ?></p>
    </div>

</div>

</body>
</html>
