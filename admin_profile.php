<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];
$result = $conn->query("SELECT * FROM admin WHERE id = $admin_id");
$admin = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Profile</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        body, html {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background-image: url('images/download (1).jpeg.jpg');
            background-size: cover;
            background-position: center;
        }

        .overlay {
            backdrop-filter: blur(5px);
            width: 100%;
            height: 100vh;
            display: flex;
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
            padding: 40px;
            color: #fff;
        }

        .profile-box {
            background-color: rgba(255, 255, 255, 0.1);
            padding: 30px;
            border-radius: 15px;
            max-width: 500px;
        }

        .profile-box img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
        }

        .profile-box h2 {
            margin-bottom: 10px;
        }

        .profile-box p {
            margin: 5px 0;
        }

        .btn-edit {
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #ff7043;
            border: none;
            color: white;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-edit:hover {
            background-color: #f4511e;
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
            <div class="profile-box">
                <center>
                    <img src="images/<?= htmlspecialchars($admin['profile']) ?>" alt="Admin Profile">
                    <h2><?= htmlspecialchars($admin['name']) ?></h2>
                    <p>Email: <?= htmlspecialchars($admin['email']) ?></p>
                    <button class="btn-edit">Edit Profile</button>
                </center>
            </div>
        </div>
    </div>
</body>
</html>
