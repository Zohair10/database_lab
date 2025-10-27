<?php
require_once '../connection/connection.php';

$message = '';
$error = '';
$product = null;
$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: read.php');
    exit;
}

try {
    $sql = "SELECT * FROM products WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$product) {
        header('Location: read.php');
        exit;
    }
} catch (PDOException $e) {
    $error = 'Unable to find this product.';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = $_POST['category'] ?? '';
    $price = $_POST['price'] ?? '';
    $quantity = $_POST['quantity'] ?? '';
    
    if (empty($name) || empty($category) || empty($price) || empty($quantity)) {
        $error = 'Please fill in all fields!';
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = 'Price must be a positive number!';
    } elseif (!is_numeric($quantity) || $quantity < 0) {
        $error = 'Quantity cannot be negative!';
    } else {
        try {
            $sql = "UPDATE products SET name = :name, category = :category, price = :price, quantity = :quantity WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':category', $category);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':quantity', $quantity);
            $stmt->bindParam(':id', $id);
            
            if ($stmt->execute()) {
                $message = 'Product updated successfully!';
                $product['name'] = $name;
                $product['category'] = $category;
                $product['price'] = $price;
                $product['quantity'] = $quantity;
            }
        } catch (PDOException $e) {
            $error = 'Error updating product!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">Product Inventory Management</span>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="read.php">View Inventory</a>
                <a class="nav-link" href="create.php">Add Product</a>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h4 class="mb-0">Update Product</h4>
            </div>
            <div class="card-body">
                <?php if ($message): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if ($product): ?>
                    <div class="alert alert-info">
                        <strong>Product ID:</strong> <?php echo htmlspecialchars($product['id']); ?> | 
                        <strong>Current Stock:</strong> <?php echo htmlspecialchars($product['quantity']); ?> units
                    </div>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Product Name *</label>
                            <input type="text" class="form-control" name="name" required value="<?php echo htmlspecialchars($product['name']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Category *</label>
                            <select class="form-select" name="category" required>
                                <?php
                                $categories = ['Electronics', 'Clothing', 'Food & Beverage', 'Home & Garden', 
                                              'Sports & Outdoors', 'Books & Media', 'Health & Beauty', 
                                              'Toys & Games', 'Office Supplies', 'Other'];
                                foreach ($categories as $cat):
                                ?>
                                <option value="<?php echo $cat; ?>" <?php echo $product['category'] === $cat ? 'selected' : ''; ?>>
                                    <?php echo $cat; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Price ($) *</label>
                            <input type="number" class="form-control" name="price" step="0.01" min="0.01" required value="<?php echo htmlspecialchars($product['price']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Quantity in Stock *</label>
                            <input type="number" class="form-control" name="quantity" min="0" required value="<?php echo htmlspecialchars($product['quantity']); ?>">
                            <small class="text-warning">Warning: Stock below 10 units triggers low stock alert</small>
                        </div>
                        
                        <button type="submit" class="btn btn-dark">Update Product</button>
                        <a href="read.php" class="btn btn-secondary">Cancel</a>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
