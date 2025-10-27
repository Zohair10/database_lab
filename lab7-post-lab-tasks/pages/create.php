<?php
require_once '../connection/connection.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = $_POST['category'] ?? '';
    $price = $_POST['price'] ?? '';
    $quantity = $_POST['quantity'] ?? '';
    
    if (empty($name) || empty($category) || empty($price) || empty($quantity)) {
        $error = 'Oops! Please fill in all the fields.';
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = 'Price needs to be a positive number!';
    } elseif (!is_numeric($quantity) || $quantity < 0) {
        $error = 'Quantity cannot be negative!';
    } else {
        try {
            $sql = "INSERT INTO products (name, category, price, quantity) VALUES (:name, :category, :price, :quantity)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':category', $category);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':quantity', $quantity);
            
            if ($stmt->execute()) {
                $message = 'Great! Your product has been added to the inventory. 🎉';
                $_POST = array();
            }
        } catch (PDOException $e) {
            $error = 'Something went wrong while adding the product. Please try again!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Product - Inventory Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">Product Inventory Management</span>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="read.php">View Inventory</a>
                <a class="nav-link active" href="create.php">Add Product</a>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h4 class="mb-0">Add New Product</h4>
            </div>
            <div class="card-body">
                <?php if ($message): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Product Name *</label>
                        <input type="text" class="form-control" name="name" required placeholder="Enter product name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Category *</label>
                        <select class="form-select" name="category" required>
                            <option value="">Select a category</option>
                            <option value="Electronics">Electronics</option>
                            <option value="Clothing">Clothing</option>
                            <option value="Food & Beverage">Food & Beverage</option>
                            <option value="Home & Garden">Home & Garden</option>
                            <option value="Sports & Outdoors">Sports & Outdoors</option>
                            <option value="Books & Media">Books & Media</option>
                            <option value="Health & Beauty">Health & Beauty</option>
                            <option value="Toys & Games">Toys & Games</option>
                            <option value="Office Supplies">Office Supplies</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Price ($) *</label>
                        <input type="number" class="form-control" name="price" step="0.01" min="0.01" required placeholder="0.00" value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : ''; ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Quantity in Stock *</label>
                        <input type="number" class="form-control" name="quantity" min="0" required placeholder="0" value="<?php echo isset($_POST['quantity']) ? htmlspecialchars($_POST['quantity']) : ''; ?>">
                    </div>
                    
                    <button type="submit" class="btn btn-dark w-100">Add Product</button>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
