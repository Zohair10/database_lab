<?php
require_once '../connection/connection.php';

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$stock_filter = $_GET['stock_filter'] ?? '';

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND name LIKE :search";
    $params[':search'] = "%$search%";
}

if (!empty($category)) {
    $sql .= " AND category = :category";
    $params[':category'] = $category;
}

if ($stock_filter === 'low') {
    $sql .= " AND quantity < 10";
} elseif ($stock_filter === 'out') {
    $sql .= " AND quantity = 0";
}

$sql .= " ORDER BY id DESC";

try {
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $category_sql = "SELECT category, COUNT(*) as count FROM products GROUP BY category ORDER BY category";
    $category_stmt = $conn->query($category_sql);
    $categories = $category_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $low_stock_sql = "SELECT COUNT(*) as count FROM products WHERE quantity < 10 AND quantity > 0";
    $low_stock_stmt = $conn->query($low_stock_sql);
    $low_stock_count = $low_stock_stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    $out_of_stock_sql = "SELECT COUNT(*) as count FROM products WHERE quantity = 0";
    $out_of_stock_stmt = $conn->query($out_of_stock_sql);
    $out_of_stock_count = $out_of_stock_stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
} catch (PDOException $e) {
    $error = 'Unable to load products.';
    $products = [];
    $categories = [];
    $low_stock_count = 0;
    $out_of_stock_count = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <span class="navbar-brand">Product Inventory Management</span>
            <div class="navbar-nav ms-auto">
                <a class="nav-link active" href="read.php">View Inventory</a>
                <a class="nav-link" href="create.php">Add Product</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-3">
        <?php if ($low_stock_count > 0 || $out_of_stock_count > 0): ?>
        <div class="alert alert-warning alert-dismissible fade show">
            <strong>Stock Alerts:</strong>
            <?php if ($low_stock_count > 0): ?>
                <?php echo $low_stock_count; ?> product(s) running low (less than 10 units).
            <?php endif; ?>
            <?php if ($out_of_stock_count > 0): ?>
                <?php echo $out_of_stock_count; ?> product(s) out of stock!
            <?php endif; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <div class="row mb-3">
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h3><?php echo count($products); ?></h3>
                        <p class="mb-0 text-muted">Total Products</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="text-warning"><?php echo $low_stock_count; ?></h3>
                        <p class="mb-0 text-muted">Low Stock Items</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="text-danger"><?php echo $out_of_stock_count; ?></h3>
                        <p class="mb-0 text-muted">Out of Stock</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="search" placeholder="Search product..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="category">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat['category']); ?>" <?php echo $category === $cat['category'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['category']); ?> (<?php echo $cat['count']; ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="stock_filter">
                            <option value="">All Stock</option>
                            <option value="low" <?php echo $stock_filter === 'low' ? 'selected' : ''; ?>>Low Stock</option>
                            <option value="out" <?php echo $stock_filter === 'out' ? 'selected' : ''; ?>>Out of Stock</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-dark w-100">Filter</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Product List</h5>
            </div>
            <div class="card-body p-0">
                <?php if (empty($products)): ?>
                    <div class="text-center p-5">
                        <h4>No Products Found</h4>
                        <p>Start by adding your first product.</p>
                        <a href="create.php" class="btn btn-dark">Add First Product</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Product Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($product['id']); ?></td>
                                    <td><strong><?php echo htmlspecialchars($product['name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($product['category']); ?></td>
                                    <td>$<?php echo number_format($product['price'], 2); ?></td>
                                    <td><?php echo htmlspecialchars($product['quantity']); ?></td>
                                    <td>
                                        <?php if ($product['quantity'] == 0): ?>
                                            <span class="badge bg-danger">Out of Stock</span>
                                        <?php elseif ($product['quantity'] < 10): ?>
                                            <span class="badge bg-warning text-dark">Low Stock</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">In Stock</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="update.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="delete.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?');">Delete</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
