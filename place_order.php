<?php
session_start();
include 'db_connect.php';

// Make sure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $quantity = intval($_POST['quantity']);
    $product_id = intval($_POST['product_id']);

    // Validate quantity
    if ($quantity <= 0) {
        echo "Invalid quantity.";
        exit();
    }

    // Get product price from DB to prevent tampering
    $stmt = $conn->prepare("SELECT price FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $unit_price = $row['price'];
        $total_price = $unit_price * $quantity;

        // Insert order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, product_id, quantity, total_price, status, payment_status) 
                                VALUES (?, ?, ?, ?, 'Pending', 'Unpaid')");
        $stmt->bind_param("iiid", $user_id, $product_id, $quantity, $total_price);

        if ($stmt->execute()) {
            header("Location: my_orders.php");
            exit();
        } else {
            echo "Error placing order.";
        }
    } else {
        echo "Invalid product.";
    }
}
?>