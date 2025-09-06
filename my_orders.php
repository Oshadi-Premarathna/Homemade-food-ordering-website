<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Cancel order if requested
if (isset($_GET['cancel_id'])) {
    $cancel_id = $_GET['cancel_id'];
    $conn->query("DELETE FROM orders WHERE id = $cancel_id AND user_id = $user_id");
    header("Location: my_orders.php");
    exit();
}

$sql = "SELECT o.id, p.name, p.price, o.quantity, o.status, o.payment_status
        FROM orders o
        JOIN products p ON o.product_id = p.id
        WHERE o.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders - Food Paradise</title>
    <style>
   body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    position: relative;
    min-height: 100vh;
    overflow: hidden;
    }

body::before {
    content: "";
    background: url('images/download (1).jpeg.jpg') no-repeat center center fixed;
    background-size: cover;
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    z-index: -1;
    filter: blur(8px);
    transform: scale(1.1); /* prevent edge blur cutoff */
}


.btn-menu {
    display: inline-block;
    background-color: #81c784; /* green shade */
    color: white;
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    position: absolute;
    top: 25px;
    left: 150px; /* 🟢 just next to Dashboard button */
    box-shadow: 0 0 5px rgba(0,0,0,0.2);
    transition: 0.3s;
}

.btn-menu:hover {
    background-color: #66bb6a;
    color: #fffde7;
}

            

.btn-menu {
    display: inline-block;
    background-color: #81c784; /* green shade */
    color: white;
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    position: absolute;
    top: 25px;
    left: 150px; /* 🟢 just next to Dashboard button */
    box-shadow: 0 0 5px rgba(0,0,0,0.2);
    transition: 0.3s;
}

.btn-menu:hover {
    background-color: #66bb6a;
    color: #fffde7;
}

.header {
          background-color: #b71c1c;
          color: white;
          text-align: center;
          padding: 20px;
          margin-top: 0px;
          position: relative; /* important for positioning the button */
         }

 .btn-dashboard {
    display: inline-block;
    background-color: #ffca28;
    color: #b71c1c;
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    position: absolute;
    top: 25px;
    left: 25px; /* 👈 move to left corner */
    box-shadow: 0 0 5px rgba(0,0,0,0.2);
    transition: 0.3s;
}

.btn-dashboard:hover {
    background-color: #fdd835;
    color: #880e4f;
}

.btn-menu {
    display: inline-block;
    background-color: #81c784; /* green shade */
    color: white;
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    position: absolute;
    top: 25px;
    left: 180px; /* 🟢 just next to Dashboard button */
    box-shadow: 0 0 5px rgba(0,0,0,0.2);
    transition: 0.3s;
}

.btn-menu:hover {
    background-color: #66bb6a;
    color: #fffde7;
}

        h2 {
            text-align: center;
            color: #b71c1c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ffd54f;
            text-align: center;
        }

        th {
            background-color: #ffca28;
            color: #b71c1c;
        }

        .btn-cancel {
            background-color: #e53935;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-pay {
            background-color: #43a047;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="header">
    <a href="user_dashboard.php" class="btn-dashboard">🏠 Dashboard</a>
    <a href="view_menu.php" class="btn-menu">🍽 Our Menu</a>
    <h1>My Orders</h1>
</div>


<table>
    <tr>
        <th>Product</th>
        <th>Qty</th>
        <th>Total</th>
        <th>Status</th>
        <th>Payment</th>
        <th>Action</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= $row['quantity'] ?></td>
            <td>Rs <?= number_format($row['price'] * $row['quantity'], 2) ?></td>
            <td><?= $row['status'] ?></td>
           
            <td>
                <?php if ($row['payment_status'] == 'unpaid'): ?>
                    <a href="pay.php?order_id=<?= $row['id'] ?>" class="btn-pay">Pay Now</a>
                <?php else: ?>
                    <span style="color: green; font-weight: bold;">Unpaid</span>
                <?php endif; ?>
            </td>
            <td>
                <a href="my_orders.php?cancel_id=<?= $row['id'] ?>" class="btn-cancel" onclick="return confirm('Are you sure?')">Cancel</a>
                <?php if ($row['payment_status'] == 'Unpaid'): ?>
                    <a href="pay.php?order_id=<?= $row['id'] ?>" class="btn-pay">Pay Now</a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

</body>
</html>