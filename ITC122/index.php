<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; padding-top: 50px; }
        .dashboard-card { background-color: #ffffff; border: 1px solid #e0e0e0; border-radius: 8px; padding: 30px 20px; text-align: center; height: 100%; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .dashboard-card h3 { font-weight: 600; margin-bottom: 15px; }
        .dashboard-card p { color: #6c757d; margin-bottom: 25px; font-size: 0.95rem; }
    </style>
</head>
<body>
<div class="container">
    <h1 class="text-center fw-bold mb-5" style="color: #2c3e50;">Store Management Dashboard</h1>
    <div class="row justify-content-center g-4">
        <div class="col-md-6 col-lg-3">
            <div class="dashboard-card">
                <h3>Customers</h3>
                <p>View and manage client details.</p>
                <a href="customers.php" class="btn btn-secondary w-100 fw-semibold">Open Customers</a>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="dashboard-card">
                <h3>Products</h3>
                <p>Manage inventory and pricing.</p>
                <a href="product.php" class="btn btn-primary w-100 fw-semibold">Open Products</a>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="dashboard-card">
                <h3>Orders</h3>
                <p>View and create new orders.</p>
                <a href="order.php" class="btn btn-success w-100 fw-semibold">Open Orders</a>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="dashboard-card">
                <h3>Order Items</h3>
                <p>Manage specific items in orders.</p>
                <a href="order_item.php" class="btn btn-warning w-100 text-dark fw-semibold">Open Items</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>