<?php include '../connection/connection.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-danger">
                    <div class="card-header bg-danger text-white">
                        <h2 class="card-title mb-0">Delete Employee</h2>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label for="id" class="form-label">Employee ID</label>
                                <input type="number" name="id" id="id" class="form-control" required>
                            </div>
                            <button type="submit" name="delete" class="btn btn-danger">
                                Delete Employee
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    if (isset($_POST['delete'])) {
        $id = $_POST['id'];
        $sql = "DELETE FROM employees WHERE id=$id";
        $conn->query($sql);
        echo "<div class='container mt-3'><div class='alert alert-success'>Employee deleted successfully!</div></div>";
    }
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
