<?php include '../connection/connection.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h2 class="card-title mb-0">Update Employee</h2>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label for="id" class="form-label">Employee ID</label>
                                <input type="number" name="id" id="id" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="department" class="form-label">New Department</label>
                                <input type="text" name="department" id="department" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="salary" class="form-label">New Salary</label>
                                <input type="number" step="0.01" name="salary" id="salary" class="form-control">
                            </div>
                            <button type="submit" name="update" class="btn btn-warning">
                                Update Employee
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    if (isset($_POST['update'])) {
        $id = $_POST['id'];
        $department = $_POST['department'];
        $salary = $_POST['salary'];

        $updates = [];
        if (!empty($department)) $updates[] = "department='$department'";
        if (!empty($salary)) $updates[] = "salary='$salary'";
        
        if (count($updates) > 0) {
            $updateStr = implode(",", $updates);
            $sql = "UPDATE employees SET $updateStr WHERE id=$id";
            $conn->query($sql);
            echo "<div class='container mt-3'><div class='alert alert-success'>Employee updated successfully!</div></div>";
        }
    }
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
