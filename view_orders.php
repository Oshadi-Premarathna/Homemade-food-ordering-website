<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$sql = "SELECT orders.id AS order_id, users.name AS customer_name, products.name AS product_name, 
               orders.quantity, orders.total_price, orders.status, orders.payment_status, orders.order_date
        FROM orders
        JOIN users ON orders.user_id = users.id
        JOIN products ON orders.product_id = products.id
        ORDER BY orders.id DESC";



$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Orders - Food Paradise</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-image: url('images/download (1).jpeg.jpg');
            background-size: cover;
            background-position: center;
        }

        .overlay {
            backdrop-filter: blur(5px);
            min-height: 100vh;
            display: flex;
             background-color: rgba(0,0,0,0.4); /* helps to see light text */
        }

        .sidebar {
            width: 250px;
            background-color: rgba(183, 28, 28, 0.9);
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
            background-color: #d32f2f;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: background-color 0.3s;
        }

        .sidebar a:hover {
            background-color: #b71c1c;
        }

        .main {
            flex-grow: 1;
            padding: 40px;
            color: #fff;
        }

        table {
            width: 100%;
            background-color: #ffffffdd;
            color: #333;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #d32f2f;
            color: white;
        }

        h1 {
            margin-bottom: 20px;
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
            <h1>Customer Orders</h1>
            <table>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['order_id'] ?></td>
                        <td><?= $row['customer_name'] ?></td>
                        <td><?= $row['product_name'] ?></td>
                        <td><?= $row['quantity'] ?></td>
                        <td>Rs. <?= number_format($row['total_price'], 2) ?></td>
                        <td>Rs. <?= number_format($row['total_price'], 2) ?></td>
                        <td><?= ucfirst($row['payment_status']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>
