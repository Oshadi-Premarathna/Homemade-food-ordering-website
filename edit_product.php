<?php
include 'db_connect.php';

$message = "";
$product = null;

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch product data
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $name = $_POST["name"];
    $description = $_POST["description"];
    $price = $_POST["price"];

    $image_name = $product['image']; // default existing

    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $target_dir = "images/";
        $image_name = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
    }

    $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, image=? WHERE id=?");
    $stmt->bind_param("ssdsi", $name, $description, $price, $image_name, $id);
    
    if ($stmt->execute()) {
        $message = "Product updated successfully!";
        header("Location: manage_products.php");
        exit();
    } else {
        $message = "Error updating product.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: url('images/download (1).jpeg.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .overlay {
            backdrop-filter: blur(6px);
            background-color: rgba(255, 255, 255, 0.3);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        form {
            background: #fff;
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
        img {
            max-width: 100px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
<div class="overlay">
    <form method="POST" enctype="multipart/form-data">
        <h2>Edit Product</h2>
        <input type="hidden" name="id" value="<?= $product['id'] ?>">
        <input type="text" name="name" value="<?= $product['name'] ?>" required>
        <textarea name="description" required><?= $product['description'] ?></textarea>
        <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required>
        <?php if ($product['image']): ?>
            <img src="images/<?= $product['image'] ?>" alt="Current Image">
        <?php endif; ?>
        <input type="file" name="image" accept="image/*">
        <input type="submit" value="Update Product">
        <?php if ($message): ?>
            <p><?= $message ?></p>
        <?php endif; ?>
    </form>
</div>
</body>
</html>
