<?php
require 'config1.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['add_product'])) {
            $name = $_POST['name'];
            $category = $_POST['category'];
            $price = $_POST['price'];
            $stock = $_POST['stock'];
            $supplier = $_POST['supplier'];
            $description = $_POST['description'];
            
            $sql = "INSERT INTO products (name, category, price, stock, supplier, description, created_at) 
                    VALUES (:name, :category, :price, :stock, :supplier, :description, NOW())";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':name' => $name,
                ':category' => $category,
                ':price' => $price,
                ':stock' => $stock,
                ':supplier' => $supplier,
                ':description' => $description
            ]);
        } elseif (isset($_POST['update_product']) && !empty($_POST['id'])) {
            $name = $_POST['name'];
            $category = $_POST['category'];
            $price = $_POST['price'];
            $stock = $_POST['stock'];
            $supplier = $_POST['supplier'];
            $description = $_POST['description'];
            $id = $_POST['id'];
            
            $sql = "UPDATE products SET name = :name, category = :category, price = :price, stock = :stock, supplier = :supplier, description = :description WHERE id = :id";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':name' => $name,
                ':category' => $category,
                ':price' => $price,
                ':stock' => $stock,
                ':supplier' => $supplier,
                ':description' => $description,
                ':id' => $id
            ]);
        } elseif (isset($_POST['action']) && $_POST['action'] === 'delete' && !empty($_POST['id'])) {
            $id = $_POST['id'];
            
            $sql = "DELETE FROM products WHERE id = :id";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
        }
        
        header('Location: index1.php');
        exit;
    } catch (PDOException $e) {
        echo "Database error: " . $e->getMessage();
        exit;
    }
} else {
    header('Location: index1.php');
    exit;
}
?>