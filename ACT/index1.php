<?php
require 'config1.php';

$sql = "SELECT * FROM products ORDER BY id ASC";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Check if editing a product
$editing = false;
$editProduct = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $sql = "SELECT * FROM products WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$editId]);
    $editProduct = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($editProduct) {
        $editing = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products List</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #e8e8f0;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 2em;
        }
        
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: 500;
        }
        
        input[type="text"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        
        textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        .btn {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .btn:hover {
            background-color: #0056b3;
        }
        
        .btn-cancel {
            background-color: #6c757d;
            margin-top: 10px;
        }
        
        .btn-cancel:hover {
            background-color: #545b62;
        }
        
        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        
        thead {
            background-color: #007bff;
            color: white;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 13px;
        }
        
        tbody tr:hover {
            background-color: #f5f5f59c;
        }
        
        tbody tr:last-child td {
            border-bottom: none;
        }
        
        .text-center {
            text-align: center;
        }
        
        .actions {
            display: flex;
            gap: 10px;
        }
        
        .actions button {
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .edit-btn {
            background-color: #ffc107;
            color: #212529;
        }
        
        .edit-btn:hover {
            background-color: #e0a800;
        }
        
        .delete-btn {
            background-color: #dc3545;
            color: white;
        }
        
        .delete-btn:hover {
            background-color: #c82333;
        }
    </style>
    <script>
        function editProduct(id, name, category, price, stock, supplier, description) {
            document.getElementById('name').value = name;
            document.getElementById('category').value = category;
            document.getElementById('price').value = price;
            document.getElementById('stock').value = stock;
            document.getElementById('supplier').value = supplier;
            document.getElementById('description').value = description;
            document.getElementById('product_id').value = id;
            document.getElementById('submit_btn').name = 'update_product';
            document.getElementById('submit_btn').textContent = 'Update Product';
            document.getElementById('cancel_btn').style.display = 'block';
            window.scrollTo(0, 0);
        }
        
        function cancelEdit() {
            document.getElementById('name').value = '';
            document.getElementById('category').value = '';
            document.getElementById('price').value = '';
            document.getElementById('stock').value = '';
            document.getElementById('supplier').value = '';
            document.getElementById('description').value = '';
            document.getElementById('product_id').value = '';
            document.getElementById('submit_btn').name = 'add_product';
            document.getElementById('submit_btn').textContent = 'Add Product';
            document.getElementById('cancel_btn').style.display = 'none';
        }
    </script>
</head>
<body>
    <div class="container">
        <h1>Products List</h1>
        
        <div class="form-container">
            <form method="POST" action="process.php">
                <input type="hidden" id="product_id" name="id" value="">
                <div class="form-group">
                    <label for="name">Product Name:</label>
                    <input type="text" id="name" name="name" value="<?php echo $editing ? htmlspecialchars($editProduct['Name']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="category">Category:</label>
                    <select id="category" name="category" required>
                        <option value="">Select Category</option>
                        <option value="Electronics" <?php echo $editing && $editProduct['Category'] == 'Electronics' ? 'selected' : ''; ?>>Electronics</option>
                        <option value="Home & Kitchen" <?php echo $editing && $editProduct['Category'] == 'Home & Kitchen' ? 'selected' : ''; ?>>Home & Kitchen</option>
                        <option value="Clothing" <?php echo $editing && $editProduct['Category'] == 'Clothing' ? 'selected' : ''; ?>>Clothing</option>
                        <option value="Sports" <?php echo $editing && $editProduct['Category'] == 'Sports' ? 'selected' : ''; ?>>Sports</option>
                        <option value="Books" <?php echo $editing && $editProduct['Category'] == 'Books' ? 'selected' : ''; ?>>Books</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="price">Price:</label>
                    <input type="number" id="price" name="price" step="0.01" value="<?php echo $editing ? htmlspecialchars($editProduct['Price']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="stock">Stock:</label>
                    <input type="number" id="stock" name="stock" value="<?php echo $editing ? htmlspecialchars($editProduct['Stock']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="supplier">Supplier:</label>
                    <input type="text" id="supplier" name="supplier" value="<?php echo $editing ? htmlspecialchars($editProduct['Supplier']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description:</label>
                    <textarea id="description" name="description" required><?php echo $editing ? htmlspecialchars($editProduct['Description']) : ''; ?></textarea>
                </div>
                
                <button type="submit" id="submit_btn" name="add_product" class="btn"><?php echo $editing ? 'Update Product' : 'Add Product'; ?></button>
                <button type="button" id="cancel_btn" class="btn btn-cancel" onclick="cancelEdit()" style="display: <?php echo $editing ? 'block' : 'none'; ?>;">Cancel Edit</button>
            </form>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Supplier</th>
                    <th>Description</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="9" class="text-center">No products found</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['ID']); ?></td>
                            <td><?php echo htmlspecialchars($product['Name']); ?></td>
                            <td><?php echo htmlspecialchars($product['Category']); ?></td>
                            <td><?php echo number_format($product['Price'], 2); ?></td>
                            <td><?php echo htmlspecialchars($product['Stock']); ?></td>
                            <td><?php echo htmlspecialchars($product['Supplier']); ?></td>
                            <td><?php echo htmlspecialchars($product['Description']); ?></td>
                            <td><?php echo htmlspecialchars($product['Created_at']); ?></td>
                            <td class="actions">
                                <button class="edit-btn" onclick="editProduct(<?php echo $product['ID']; ?>, '<?php echo addslashes($product['Name']); ?>', '<?php echo addslashes($product['Category']); ?>', '<?php echo $product['Price']; ?>', '<?php echo $product['Stock']; ?>', '<?php echo addslashes($product['Supplier']); ?>', '<?php echo addslashes($product['Description']); ?>')">Edit</button>
                                <form method="POST" action="process.php" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                    <input type="hidden" name="id" value="<?php echo $product['ID']; ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <button type="submit" class="delete-btn">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
