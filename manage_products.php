<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db_connect.php';

// Delete Product
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    header("Location: manage_products.php");
    exit();
}

// Fetch Products
$products = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Admin Panel</title>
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
            margin-top: 0px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: rgba(255,255,255,0.8);
            color: black;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }

        .btn {
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 5px;
            color: white;
        }

        .edit-btn {
            background-color: #0288d1;
        }

        .delete-btn {
            background-color: #d32f2f;
        }

        .add-btn {
            background-color: #388e3c;
            margin-bottom: 15px;
            display: inline-block;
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
        <h1>Manage Products</h1>
        <a href="add_product.php" class="btn add-btn">+ Add Product</a>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($products)): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['name'] ?></td>
                        <td>Rs.<?= $row['price'] ?>.00</td>
                        <td><img src="uploaded_img/<?= $row['image'] ?>" width="60" height="60"></td>
                        <td>
                            <a href="edit_product.php?id=<?= $row['id'] ?>" class="btn edit-btn">Edit</a>
                            <a href="manage_products.php?delete=<?= $row['id'] ?>" class="btn delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
