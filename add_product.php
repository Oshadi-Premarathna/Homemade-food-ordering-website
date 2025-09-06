<?php
include 'db_connect.php';

$message = "";
$showExit = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $description = $_POST["description"];
    $price = $_POST["price"];

    // Upload image
    $image_name = "";
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $target_dir = "images/";
        $image_name = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // uploaded successfully
        } else {
            $message = "Failed to upload image.";
        }
    }

    // Insert into DB
    $stmt = $conn->prepare("INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $name, $description, $price, $image_name);
    if ($stmt->execute()) {
        $message = "Product added successfully!";
        $showExit = true;
    } else {
        $message = "Error adding product.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product - Food Paradise</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: url('images/food-bg.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        .overlay {
            backdrop-filter: blur(6px);
            background-color: rgba(255, 255, 255, 0.25);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        form {
            background: #ffffffdd;
            padding: 30px;
            max-width: 500px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
        }

        h2 {
            color: #d32f2f;
            text-align: center;
        }

        input, textarea {
            width: 100%;
            margin-bottom: 15px;
            padding: 10px;
            font-size: 14px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        input[type="submit"] {
            background-color: #e53935;
            color: white;
            font-weight: bold;
            cursor: pointer;
            border: none;
        }

        .message {
            text-align: center;
            font-weight: bold;
            color: green;
            margin-top: 15px;
        }

        .exit-btn {
            display: block;
            margin: 20px auto 0;
            text-align: center;
            background-color: green;
            color: white;
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: bold;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .exit-btn:hover {
            background-color: darkgreen;
        }
    </style>
</head>
<body>
<div class="overlay">
    <form method="POST" enctype="multipart/form-data">
        <h2>Add New Product</h2>

        <input type="text" name="name" placeholder="Product Name" required>
        <textarea name="description" placeholder="Description" required></textarea>
        <input type="number" step="0.01" name="price" placeholder="Price (Rs.)" required>
        <input type="file" name="image" accept="image/*" required>

        <input type="submit" value="Add Product">

        <?php if ($message): ?>
            <p class="message"><?= $message ?></p>
        <?php endif; ?>

        <?php if ($showExit): ?>
            <a class="exit-btn" href="manage_products.php">Exit</a>
        <?php endif; ?>
    </form>
</div>
</body>
</html>
