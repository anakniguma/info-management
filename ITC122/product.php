<?php include 'db.php';

if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id = :id");
    $stmt->execute([':id' => $_GET['delete']]);
    header("Location: product.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['product_id'])) {
        $stmt = $conn->prepare("UPDATE products SET name=:name, description=:desc, price=:price, stock=:stock WHERE product_id=:id");
        $stmt->execute([':name' => $_POST['name'], ':desc' => $_POST['description'], ':price' => $_POST['price'], ':stock' => $_POST['stock'], ':id' => $_POST['product_id']]);
    } else {
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock) VALUES (:name, :desc, :price, :stock)");
        $stmt->execute([':name' => $_POST['name'], ':desc' => $_POST['description'], ':price' => $_POST['price'], ':stock' => $_POST['stock']]);
    }
    header("Location: product.php");
    exit();
}

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = :id");
    $stmt->execute([':id' => $_GET['edit']]);
    $editData = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background-color: #f4f6f9; }</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container-fluid px-4">
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="customers.php">Customers</a></li>
                <li class="nav-item"><a class="nav-link active" href="product.php">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="order.php">Orders</a></li>
                <li class="nav-item"><a class="nav-link" href="order_item.php">Order Items</a></li>
            </ul>
        </div>
    </div>
</nav>
<div class="container-fluid px-4">
    <div class="mb-4">
        <a href="index.php" class="btn btn-outline-secondary fw-semibold">&larr; Back to Dashboard</a>
    </div>
    <h2 class="fw-bold mb-3" style="color: #333;"><?= $editData ? 'Edit Product' : 'Add New Product' ?></h2>
    <form method="POST" class="mb-5 w-50 p-4 bg-white border rounded shadow-sm">
        <input type="hidden" name="product_id" value="<?= $editData['product_id'] ?? '' ?>">
        <input class="form-control mb-2" name="name" placeholder="Product Name" value="<?= $editData['name'] ?? '' ?>" required>
        <input class="form-control mb-2" name="description" placeholder="Description" value="<?= $editData['description'] ?? '' ?>">
        <input class="form-control mb-2" type="number" step="0.01" name="price" placeholder="Price" value="<?= $editData['price'] ?? '' ?>" required>
        <input class="form-control mb-3" type="number" name="stock" placeholder="Stock Quantity" value="<?= $editData['stock'] ?? '' ?>" required>
        <button type="submit" class="btn <?= $editData ? 'btn-warning' : 'btn-success' ?> fw-semibold">
            <?= $editData ? 'Update Product' : 'Save Product' ?>
        </button>
        <?php if($editData): ?> <a href="product.php" class="btn btn-secondary">Cancel</a> <?php endif; ?>
    </form>
    <h2 class="fw-bold mb-3" style="color: #333;">Product List</h2>
    <div class="border rounded overflow-hidden shadow-sm bg-white mb-5">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-dark">
                <tr><th>ID</th><th>Name</th><th>Description</th><th>Price</th><th>Stock</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php
                $stmt = $conn->query("SELECT * FROM products ORDER BY product_id DESC");
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>
                        <td>{$row['product_id']}</td>
                        <td class='fw-bold'>{$row['name']}</td>
                        <td>{$row['description']}</td>
                        <td>₱{$row['price']}</td>
                        <td>{$row['stock']}</td>
                        <td>
                            <a href='?edit={$row['product_id']}' class='btn btn-warning btn-sm fw-semibold'>Edit</a>
                            <a href='?delete={$row['product_id']}' class='btn btn-danger btn-sm fw-semibold' onclick='return confirm(\"Delete this product?\")'>Delete</a>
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