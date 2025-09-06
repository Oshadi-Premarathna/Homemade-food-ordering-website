<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - Food Paradise</title>
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html, body {
      height: 100%;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background-image: url('images/download (1).jpeg.jpg');
      background-size: cover;
      background-position: center;
    }

    .overlay {
      backdrop-filter: blur(6px);
      width: 100%;
      height: 100vh;
      display: flex;
      background-color: rgba(0,0,0,0.4); /* helps to see light text */
    }

    .sidebar {
      width: 250px;
      background-color: rgba(183, 28, 28, 0.95);
      padding: 20px;
      color: white;
    }

    .sidebar h2 {
      text-align: center;
      margin-bottom: 30px;
    }

    .sidebar a {
      display: block;
      padding: 12px;
      margin: 10px 0;
      background-color: #ffc300; 
      color: white;
      text-decoration: none;
      border-radius: 8px;
      transition: background-color 0.3s;
    }

    .sidebar a:hover {
      background-color: #d32f2f;
    }

    .main {
      flex-grow: 1;
      padding: 60px;
      color: #fff;
    }

    .main h1 {
      font-size: 36px;
      margin-bottom: 20px;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.8);
    }

    .main p {
      font-size: 18px;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.7);
    }
  </style>
</head>
<body>

  <div class="overlay">
    <div class="sidebar">
      <h2>Admin Panel</h2>
      <a href="admin_dashboard.php"><i class='bx bx-home'></i> Dashboard</a>
      <a href="manage_products.php"><i class='bx bx-food-menu'></i> Manage Products</a>
      <a href="view_orders.php"><i class='bx bx-cart'></i> View Orders</a>
      <a href="payments.php"><i class='bx bx-credit-card'></i> Payments</a>
      <a href="admin_profile.php"><i class='bx bx-user'></i> Admin Profile</a>
      <a href="logout.php"><i class='bx bx-log-out'></i> Logout</a>
    </div>

    <div class="main">
      <h1>Welcome to Admin Dashboard</h1>
      <p>Monitor all activities, manage products, and keep track of orders and payments.</p>
    </div>
  </div>

</body>
</html>
