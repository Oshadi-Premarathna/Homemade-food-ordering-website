<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id     = $_SESSION['user_id'];
    $order_id    = intval($_POST['order_id']);
    $card_number = trim($_POST['card_number']);
    $expiry_date = trim($_POST['expiry_date']);
    $cvv         = trim($_POST['cvv']);
    $bank_name   = trim($_POST['bank_name']);
    $branch      = trim($_POST['branch']);

    // INSERT payment record with new fields
    $stmt = $conn->prepare("INSERT INTO payments (user_id, order_id, card_number, expiry_date, cvv, bank_name, branch) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisssss", $user_id, $order_id, $card_number, $expiry_date, $cvv, $bank_name, $branch);

    if ($stmt->execute()) {
        // Update order status
        $update = $conn->prepare("UPDATE orders SET payment_status = 'Paid' WHERE id = ? AND user_id = ?");
        $update->bind_param("ii", $order_id, $user_id);
        $update->execute();

        $success = true;
    } else {
        $message = "Payment failed. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment - Food Paradise</title>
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
            filter: blur(5px);
            transform: scale(1.1);
        }

        .container {
            max-width: 500px;
            margin: 50px auto;
            background: #fff8e1;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: #d32f2f;
        }

        input[type="text"], input[type="submit"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        input[type="submit"] {
            background-color: #e53935;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .success-msg {
            color: green;
            font-weight: bold;
            text-align: center;
            margin: 15px 0;
        }

        .view-bill {
            display: block;
            text-align: center;
            margin-top: 20px;
        }

        .view-bill a {
            background-color: #fbc02d;
            color: #000;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .view-bill a:hover {
            background-color: #fdd835;
        }
    </style>
</head>
<body>

<div class="container">
    <?php if ($success): ?>
        <h2>Payment Confirmation</h2>
        <p class="success-msg">Your payment was successful!</p>
        <div class="view-bill">
            <a href="bill.php?order_id=<?= htmlspecialchars($order_id) ?>">View My Bill</a>
        </div>
    <?php else: ?>
        <h2>Make Payment</h2>
        <form method="post" action="">
            <input type="hidden" name="order_id" value="<?= htmlspecialchars($_GET['order_id'] ?? '') ?>" required>
            <input type="text" name="card_number" placeholder="Card Number" required>
            <input type="text" name="expiry_date" placeholder="MM/YY" required>
            <input type="text" name="cvv" placeholder="CVV" required>
            <input type="text" name="bank_name" placeholder="Bank Name" required>
            <input type="text" name="branch" placeholder="Branch" required>
            <input type="submit" value="Pay Now">
            <?php if (!empty($message)): ?>
                <p style="color: red;"><?= htmlspecialchars($message) ?></p>
            <?php endif; ?>
        </form>
    <?php endif; ?>
</div>

</body>
</html>
