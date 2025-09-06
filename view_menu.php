<?php
session_start();
include 'db_connect.php';

// Optional login check
// if (!isset($_SESSION['user_id'])) {
//     header("Location: login.php");
//     exit();
// }

$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Menu - Food Paradise</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            position: relative;
            min-height: 100vh;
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

        .header {
            background-color: #b71c1c;
            color: white;
            text-align: center;
            padding: 20px;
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

        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            padding: 40px;
        }

        .item {
            background-color: #fff8e1;
            border: 1px solid #ffd54f;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .item img {
            width: 100%;
            max-height: 160px;
            object-fit: cover;
            border-radius: 10px;
        }

        .item h3 {
            color: #d32f2f;
            margin: 10px 0 5px;
        }

        .item p {
            font-size: 14px;
            color: #555;
        }

        .item .price {
            margin-top: 10px;
            font-size: 16px;
            font-weight: bold;
            color: #e65100;
        }

        .btn-order {
            margin-top: 10px;
            padding: 10px 20px;
            background-color: #e53935;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            cursor: pointer;
        }

        .btn-order:hover {
            background-color: #c62828;
        }

        .qty-controls {
            margin-top: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .qty-controls button {
            padding: 4px 10px;
            font-weight: bold;
            font-size: 14px;
            background-color: #ffc107;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .qty-controls button:hover {
            background-color: #ff9800;
        }

        .qty-controls input {
            width: 40px;
            text-align: center;
            margin: 0 5px;
            padding: 4px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
    </style>
</head>
<body>

<div class="header">
    <a href="user_dashboard.php" class="btn-dashboard">🏠 Dashboard</a>
    <h1>Our Delicious Menu</h1>
</div>

<div class="menu">
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="item">
                <?php if (!empty($row['image'])): ?>
                    <img src="images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                <?php else: ?>
                    <img src="images/default-food.jpg" alt="No Image">
                <?php endif; ?>
                <h3><?= htmlspecialchars($row['name']) ?></h3>
                <p><?= htmlspecialchars($row['description']) ?></p>
                <div class="price">Rs <?= number_format($row['price'], 2) ?></div>

                <!-- Quantity + Order Form -->
                <form method="post" action="place_order.php" onsubmit="return calculateTotal(this)">
                    <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                    <input type="hidden" name="price" value="<?= $row['price'] ?>">
                    <input type="hidden" name="total_price" value="">

                    <div class="qty-controls">
                        <button type="button" onclick="decreaseQty(this)">-</button>
                        <input type="number" name="quantity" value="1" min="1" max="99">
                        <button type="button" onclick="increaseQty(this)">+</button>
                    </div>

                    <button type="submit" class="btn-order">Order Now</button>
                </form>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No items found.</p>
    <?php endif; ?>
</div>

<script>
function increaseQty(button) {
    let input = button.parentElement.querySelector('input[name="quantity"]');
    let currentValue = parseInt(input.value);
    if (currentValue < 99) {
        input.value = currentValue + 1;
    }
}

function decreaseQty(button) {
    let input = button.parentElement.querySelector('input[name="quantity"]');
    let currentValue = parseInt(input.value);
    if (currentValue > 1) {
        input.value = currentValue - 1;
    }
}

function calculateTotal(form) {
    let price = parseFloat(form.querySelector('input[name="price"]').value);
    let qty = parseInt(form.querySelector('input[name="quantity"]').value);
    let total = price * qty;

    form.querySelector('input[name="total_price"]').value = total.toFixed(2);
    return true; // continue form submit
}
</script>

</body>
</html>