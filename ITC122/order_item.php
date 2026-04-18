<?php include 'db.php';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("SELECT product_id, quantity FROM order_items WHERE order_item_id = :id");
    $stmt->execute([':id' => $id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($item) {
        $stmt = $conn->prepare("UPDATE products SET stock = stock + :qty WHERE product_id = :pid");
        $stmt->execute([':qty' => $item['quantity'], ':pid' => $item['product_id']]);
        $stmt = $conn->prepare("DELETE FROM order_items WHERE order_item_id = :id");
        $stmt->execute([':id' => $id]);
    }
    header("Location: order_item.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_item_id = $_POST['order_item_id'];
    $order_id = $_POST['order_id'];
    $product_id = $_POST['product_id'];
    $new_quantity = $_POST['quantity'];
    $price = $_POST['price'];

    if (!empty($order_item_id)) {
        $stmt = $conn->prepare("SELECT product_id, quantity FROM order_items WHERE order_item_id = :id");
        $stmt->execute([':id' => $order_item_id]);
        $old_item = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt = $conn->prepare("UPDATE products SET stock = stock + :qty WHERE product_id = :pid");
        $stmt->execute([':qty' => $old_item['quantity'], ':pid' => $old_item['product_id']]);

        $stmt = $conn->prepare("UPDATE order_items SET order_id=:oid, product_id=:pid, quantity=:qty, price=:price WHERE order_item_id=:id");
        $stmt->execute([':oid' => $order_id, ':pid' => $product_id, ':qty' => $new_quantity, ':price' => $price, ':id' => $order_item_id]);

        $stmt = $conn->prepare("UPDATE products SET stock = stock - :qty WHERE product_id = :pid");
        $stmt->execute([':qty' => $new_quantity, ':pid' => $product_id]);
    } else {
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (:oid, :pid, :qty, :price)");
        $stmt->execute([':oid' => $order_id, ':pid' => $product_id, ':qty' => $new_quantity, ':price' => $price]);

        $stmt = $conn->prepare("UPDATE products SET stock = stock - :qty WHERE product_id = :pid");
        $stmt->execute([':qty' => $new_quantity, ':pid' => $product_id]);
    }
    header("Location: order_item.php");
    exit();
}

$orders = $conn->query("SELECT order_id FROM orders ORDER BY order_id DESC")->fetchAll(PDO::FETCH_ASSOC);
$products = $conn->query("SELECT product_id, name, price, stock FROM products")->fetchAll(PDO::FETCH_ASSOC);

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM order_items WHERE order_item_id = :id");
    $stmt->execute([':id' => $_GET['edit']]);
    $editData = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Order Items</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background-color: #f4f6f9; }</style>
    <script>
        function updatePrice() {
            var select = document.getElementById('productSelect');
            var price = select.options[select.selectedIndex].getAttribute('data-price');
            document.getElementById('priceInput').value = price;
        }
    </script>
</head>
<body class="container-fluid mt-4">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container-fluid px-4">
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="customers.php">Customers</a></li>
                <li class="nav-item"><a class="nav-link" href="product.php">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="order.php">Orders</a></li>
                <li class="nav-item"><a class="nav-link active" href="order_item.php">Order Items</a></li>
            </ul>
        </div>
    </div>
</nav>
<div class="container-fluid px-4">
    <div class="mb-4">
        <a href="index.php" class="btn btn-outline-secondary fw-semibold">&larr; Back to Dashboard</a>
    </div>
    <h2 class="fw-bold mb-3" style="color: #333;"><?= $editData ? 'Edit Order Item' : 'Add Item to Order' ?></h2>
    <form method="POST" class="mb-5 w-50 p-4 bg-white border rounded shadow-sm">
        <input type="hidden" name="order_item_id" value="<?= $editData['order_item_id'] ?? '' ?>">
        <label class="form-label fw-semibold">Select Order ID</label>
        <select name="order_id" class="form-select mb-2" required>
            <option value="">Choose Order...</option>
            <?php foreach($orders as $o): ?>
                <option value="<?= $o['order_id'] ?>" <?= ($editData['order_id'] ?? '') == $o['order_id'] ? 'selected' : '' ?>>Order #<?= $o['order_id'] ?></option>
            <?php endforeach; ?>
        </select>
        <label class="form-label fw-semibold">Select Product</label>
        <select name="product_id" id="productSelect" class="form-select mb-2" onchange="updatePrice()" required>
            <option value="" data-price="">Choose Product...</option>
            <?php foreach($products as $p): ?>
                <option value="<?= $p['product_id'] ?>" data-price="<?= $p['price'] ?>" <?= ($editData['product_id'] ?? '') == $p['product_id'] ? 'selected' : '' ?>>
                    <?= $p['name'] ?> (₱<?= $p['price'] ?>) - Stock: <?= $p['stock'] ?>
                </option>
            <?php endforeach; ?>
        </select>
        <label class="form-label fw-semibold mt-2">Quantity</label>
        <input class="form-control mb-2" type="number" name="quantity" value="<?= $editData['quantity'] ?? '1' ?>" required min="1">
        <label class="form-label fw-semibold mt-2">Locked Price</label>
        <input class="form-control mb-4" type="number" step="0.01" name="price" id="priceInput" value="<?= $editData['price'] ?? '' ?>" required>
        <button type="submit" class="btn <?= $editData ? 'btn-warning' : 'btn-success' ?> fw-semibold">Save Item</button>
        <?php if($editData): ?> <a href="order_item.php" class="btn btn-secondary">Cancel</a> <?php endif; ?>
    </form>
    <h2 class="fw-bold mb-3" style="color: #333;">Order Items List</h2>
    <div class="border rounded overflow-hidden shadow-sm bg-white mb-5">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-dark">
                <tr><th>Item ID</th><th>Order #</th><th>Product Name</th><th>Qty</th><th>Price Locked</th><th>Subtotal</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php
                $stmt = $conn->query("SELECT oi.order_item_id, oi.order_id, p.name as product_name, oi.quantity, oi.price, (oi.quantity * oi.price) as subtotal FROM order_items oi JOIN products p ON oi.product_id = p.product_id ORDER BY oi.order_item_id DESC");
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $formatted_price = number_format($row['price'], 2);
                    $formatted_subtotal = number_format($row['subtotal'], 2);
                    echo "<tr>
                        <td>{$row['order_item_id']}</td>
                        <td class='fw-bold text-primary'>#{$row['order_id']}</td>
                        <td>{$row['product_name']}</td>
                        <td>{$row['quantity']}</td>
                        <td>₱{$formatted_price}</td>
                        <td class='fw-bold text-success'>₱{$formatted_subtotal}</td>
                        <td>
                            <a href='?edit={$row['order_item_id']}' class='btn btn-warning btn-sm fw-semibold'>Edit</a>
                            <a href='?delete={$row['order_item_id']}' class='btn btn-danger btn-sm fw-semibold' onclick='return confirm(\"Remove item from order? This restores product stock.\")'>Delete</a>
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