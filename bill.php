<?php
session_start();
include 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get paid orders for the user
$sql = "SELECT o.id AS order_id, p.name, p.price, o.quantity, (p.price * o.quantity) AS total
        FROM orders o
        JOIN products p ON o.product_id = p.id
        WHERE o.user_id = ? AND o.payment_status = 'Paid'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Bill - Food Paradise</title>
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

        .bill-container {
            max-width: 800px;
            margin: 50px auto;
            background-color: #fff8e1;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: #d32f2f;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #ffd54f;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #ffeb3b;
            color: #b71c1c;
        }

        td {
            background-color: #fffde7;
        }

        .total-row td {
            font-weight: bold;
            background-color: #fff9c4;
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
            background-color: #e53935;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="bill-container">
    <h2>Your Payment Receipt</h2>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Order ID</th>
                <th>Food Name</th>
                <th>Price (Rs)</th>
                <th>Quantity</th>
                <th>Total (Rs)</th>
            </tr>
            <?php
            $grand_total = 0;
            while ($row = $result->fetch_assoc()):
                $grand_total += $row['total'];
            ?>
                <tr>
                    <td><?= $row['order_id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= number_format($row['price'], 2) ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td><?= number_format($row['total'], 2) ?></td>
                </tr>
            <?php endwhile; ?>
            <tr class="total-row">
                <td colspan="4">Grand Total</td>
                <td>Rs <?= number_format($grand_total, 2) ?></td>
            </tr>
        </table>
    <?php else: ?>
        <p style="text-align:center; color:#b71c1c;">No paid orders found.</p>
    <?php endif; ?>

    <div style="text-align:center;">
        <a href="user_dashboard.php" class="back-btn">Back to Dashboard</a>
    </div>
</div>

</body>
</html>
