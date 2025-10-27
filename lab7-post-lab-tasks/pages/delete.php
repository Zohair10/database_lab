<?php
require_once '../connection/connection.php';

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

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_delete'])) {
    try {
        $sql = "DELETE FROM products WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            header('Location: read.php?deleted=1');
            exit;
        }
    } catch (PDOException $e) {
        $error = 'Error deleting product!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Product</title>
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
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <h4 class="mb-0">Delete Product</h4>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <div class="alert alert-warning">
                    <h5>Are you sure?</h5>
                    <p class="mb-0">This action cannot be undone. The product will be permanently removed.</p>
                </div>
                
                <?php if ($product): ?>
                    <table class="table">
                        <tr>
                            <th width="30%">Product ID:</th>
                            <td><?php echo htmlspecialchars($product['id']); ?></td>
                        </tr>
                        <tr>
                            <th>Product Name:</th>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                        </tr>
                        <tr>
                            <th>Category:</th>
                            <td><?php echo htmlspecialchars($product['category']); ?></td>
                        </tr>
                        <tr>
                            <th>Price:</th>
                            <td>$<?php echo number_format($product['price'], 2); ?></td>
                        </tr>
                        <tr>
                            <th>Current Stock:</th>
                            <td><?php echo htmlspecialchars($product['quantity']); ?> units</td>
                        </tr>
                    </table>
                    
                    <form method="POST" class="d-inline">
                        <button type="submit" name="confirm_delete" value="1" class="btn btn-danger" onclick="return confirm('Are you absolutely sure?');">
                            Yes, Delete Product
                        </button>
                        <a href="read.php" class="btn btn-secondary">No, Go Back</a>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
