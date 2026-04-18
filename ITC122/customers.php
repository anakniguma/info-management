<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .table-card { border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); background: white; border: 1px solid #e0e0e0; }
        .table thead th { background-color: #2c3e50; color: white; font-weight: 500; border-bottom: none; white-space: nowrap; }
        .table tbody td { vertical-align: middle; font-size: 0.9rem; }
        .badge-status { font-size: 0.8rem; padding: 5px 10px; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container-fluid px-4">
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link active" href="customers.php">Customers</a></li>
                <li class="nav-item"><a class="nav-link" href="product.php">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="order.php">Orders</a></li>
                <li class="nav-item"><a class="nav-link" href="order_item.php">Order Items</a></li>
            </ul>
        </div>
    </div>
</nav>
<div class="container-fluid px-4 mb-5">
    <div class="mb-4">
        <a href="index.php" class="btn btn-outline-secondary fw-semibold">&larr; Back to Dashboard</a>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold" style="color: #333;">Customer List</h2>
        <a href="add.php" class="btn btn-primary shadow-sm fw-semibold px-4">+ Add Customer</a>
    </div>
    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead>
                    <tr>
                        <th>Customer ID</th><th>Customer</th><th>Email</th><th>Address</th><th>Status</th><th>Date Processed</th><th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $conn->query("SELECT * FROM customer_masterlist ORDER BY CustomerID DESC");
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $statusBadge = ($row['cStatus'] == 1) ? '<span class="badge bg-success badge-status">Active</span>' : '<span class="badge bg-secondary badge-status">Inactive</span>';
                        echo "<tr>
                            <td class='fw-semibold text-secondary'>{$row['CustomerID']}</td>
                            <td class='fw-bold'>{$row['Customer']}</td>
                            <td>{$row['Email']}</td>
                            <td>{$row['Address']}</td>
                            <td>{$statusBadge}</td>
                            <td>{$row['DateProcessed']}</td>
                            <td class='text-center'>
                                <a href='edit.php?ID={$row['CustomerID']}' class='btn btn-warning btn-sm fw-semibold'>Edit</a>
                                <a href='delete.php?ID={$row['CustomerID']}' class='btn btn-danger btn-sm fw-semibold'>Delete</a>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>