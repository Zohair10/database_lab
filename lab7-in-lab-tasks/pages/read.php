<?php include '../connection/connection.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h2 class="card-title mb-0">Employee List with Salary Breakdown</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Email</th>
                                        <th>Name</th>
                                        <th>Department</th>
                                        <th>Designation</th>
                                        <th>Salary Breakdown</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $result = $conn->query("SELECT * FROM employees");
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            $basic = $row['salary'] * 0.6;
                                            $allowances = $row['salary'] * 0.3; 
                                            $bonus = $row['salary'] * 0.1;
                                            echo "<tr>
                                                    <td>{$row['id']}</td>
                                                    <td>{$row['email']}</td>
                                                    <td>{$row['name']}</td>
                                                    <td>{$row['department']}</td>
                                                    <td>{$row['designation']}</td>
                                                    <td>
                                                        <strong>Total: $" . number_format($row['salary'], 2) . "</strong><br>
                                                        Basic: $" . number_format($basic, 2) . "<br>
                                                        Allowances: $" . number_format($allowances, 2) . "<br>
                                                        Bonus: $" . number_format($bonus, 2) . "
                                                    </td>
                                                  </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='6' class='text-center'>No employees found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
