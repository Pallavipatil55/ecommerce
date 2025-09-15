<?php
include '../includes/db.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Check if product id is provided
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // First, get product info (to delete image file also if needed)
    $stmt = $conn->prepare("SELECT image FROM products WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($product) {
        // Delete product from DB
        $stmt = $conn->prepare("DELETE FROM products WHERE id = :id");
        $stmt->execute(['id' => $id]);

        // Optionally delete the image file
        $imagePath = "../images/" . $product['image'];
        if (file_exists($imagePath)) {
            unlink($imagePath); // remove file from server
        }

        // Redirect back with success message
        header("Location: manage_products.php?msg=Product+deleted+successfully");
        exit();
    } else {
        header("Location: manage_products.php?msg=Product+not+found");
        exit();
    }
} else {
    header("Location: manage_products.php?msg=Invalid+request");
    exit();
}
?>
