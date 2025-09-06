<?php
session_start();
include 'db_connect.php';

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    // First get the image name to delete from folder
    $stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $stmt->bind_result($image_name);
    $stmt->fetch();
    $stmt->close();

    // Delete image from folder
    if ($image_name && file_exists("images/" . $image_name)) {
        unlink("images/" . $image_name);
    }

    // Delete product from DB
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    if ($stmt->execute()) {
        $_SESSION['message'] = "Product deleted successfully!";
    } else {
        $_SESSION['message'] = "Failed to delete product.";
    }
    $stmt->close();
}

header("Location: manage_products.php");
exit();
?>
