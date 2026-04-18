<?php include 'db.php';

if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM orders WHERE order_id = :id");
    $stmt->execute([':id' => $_GET['delete']]);
    header("Location: order.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['order_id'])) {
        $stmt = $conn->prepare("UPDATE orders SET customer_id=:cid, status=:status WHERE order_id=:id");
        $stmt->execute([':cid' => $_POST['customer_id'], ':status' => $_POST['status'], ':id' => $_POST['order_id']]);
    } else {
        $stmt = $conn->prepare("INSERT INTO orders (customer_id, status) VALUES (:cid, :status)");
        $stmt->execute([':cid' => $_POST['customer_id'], ':status' => $_POST['status']]);
    }
    header("Location: order.php");
    exit();
}

$customers = $conn->query("SELECT CustomerID, Customer FROM customer_masterlist")->fetchAll(PDO::FETCH_ASSOC);
$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = :id");
    $stmt->execute([':id' => $_GET['edit']]);
    $editData = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background-color: #f4f6f9; }</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container-fluid px-4">
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="customers.php">Customers</a></li>
                <li class="nav-item"><a class="nav-link" href="product.php">Products</a></li>
                <li class="nav-item"><a class="nav-link active" href="order.php">Orders</a></li>
                <li class="nav-item"><a class="nav-link" href="order_item.php">Order Items</a></li>
            </ul>
        </div>
    </div>
</nav>
<div class="container-fluid px-4">
    <div class="mb-4">
        <a href="index.php" class="btn btn-outline-secondary fw-semibold">&larr; Back to Dashboard</a>
    </div>
    <h2 class="fw-bold mb-3" style="color: #333;"><?= $editData ? 'Edit Order' : 'Create New Order' ?></h2>
    <form method="POST" class="mb-5 w-50 p-4 bg-white border rounded shadow-sm">
        <input type="hidden" name="order_id" value="<?= $editData['order_id'] ?? '' ?>">
        <label class="form-label fw-semibold">Select Customer</label>
        <select name="customer_id" class="form-select mb-3" required>
            <option value="">Choose...</option>
            <?php foreach($customers as $c): ?>
                <option value="<?= $c['CustomerID'] ?>" <?= ($editData['customer_id'] ?? '') == $c['CustomerID'] ? 'selected' : '' ?>>
                    <?= $c['CustomerID'] ?> - <?= $c['Customer'] ?>
                </option>
            <?php endforeach; ?>
        </select>
        <label class="form-label fw-semibold">Status</label>
        <select name="status" class="form-select mb-4">
            <?php
            $statuses = ['PENDING', 'PROCESSING', 'SHIPPED', 'DELIVERED', 'CANCELLED'];
            foreach($statuses as $s) {
                $selected = ($editData['status'] ?? '') == $s ? 'selected' : '';
                echo "<option value='$s' $selected>$s</option>";
            }
            ?>
        </select>
        <button type="submit" class="btn <?= $editData ? 'btn-warning' : 'btn-success' ?> fw-semibold">Save Order</button>
        <?php if($editData): ?> <a href="order.php" class="btn btn-secondary">Cancel</a> <?php endif; ?>
    </form>
    <h2 class="fw-bold mb-3" style="color: #333;">Order List</h2>
    <div class="border rounded overflow-hidden shadow-sm bg-white mb-5">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-dark">
                <tr><th>Order ID</th><th>Customer Name</th><th>Date</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php
                $stmt = $conn->query("SELECT o.order_id, o.order_date, o.status, c.Customer FROM orders o JOIN customer_masterlist c ON o.customer_id = c.CustomerID ORDER BY o.order_id DESC");
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>
                        <td class='fw-bold'>#{$row['order_id']}</td>
                        <td>{$row['Customer']}</td>
                        <td>{$row['order_date']}</td>
                        <td><span class='badge bg-secondary'>{$row['status']}</span></td>
                        <td>
                            <a href='?edit={$row['order_id']}' class='btn btn-warning btn-sm fw-semibold'>Edit</a>
                            <a href='?delete={$row['order_id']}' class='btn btn-danger btn-sm fw-semibold' onclick='return confirm(\"Delete this order?\")'>Delete</a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>