<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_admin();

$imgDir = __DIR__ . '/../assets/images/products/';

// ---- Delete a product ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int)($_POST['id'] ?? 0);

    // Do not delete products that appear in past orders (would erase order history)
    $chk = $conn->prepare("SELECT COUNT(*) AS c FROM order_items WHERE product_id = ?");
    $chk->bind_param("i", $id);
    $chk->execute();
    if ($chk->get_result()->fetch_assoc()['c'] > 0) {
        flash_set('danger', 'This product is part of existing orders and cannot be deleted. Set its stock to 0 instead.');
    } else {
        $sel = $conn->prepare("SELECT image FROM products WHERE id = ?");
        $sel->bind_param("i", $id);
        $sel->execute();
        $row = $sel->get_result()->fetch_assoc();

        $del = $conn->prepare("DELETE FROM products WHERE id = ?");
        $del->bind_param("i", $id);
        $del->execute();

        if ($row && $row['image'] && is_file($imgDir . $row['image'])) {
            unlink($imgDir . $row['image']);
        }
        flash_set('success', 'Product deleted.');
    }
    header("Location: products.php");
    exit;
}

// ---- Search ----
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $like = "%" . $search . "%";
    $stmt = $conn->prepare("SELECT p.*, c.name AS category FROM products p
                            JOIN categories c ON c.id = p.category_id
                            WHERE p.name LIKE ? ORDER BY p.id DESC");
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    $products = $conn->query("SELECT p.*, c.name AS category FROM products p
                              JOIN categories c ON c.id = p.category_id
                              ORDER BY p.id DESC")->fetch_all(MYSQLI_ASSOC);
}

require_once '../includes/header.php';
?>

<h2 class="mb-3">Products</h2>
<?php require_once '../includes/admin_nav.php'; ?>
<?php flash_show(); ?>

<div class="d-flex justify-content-between mb-3">
    <form method="GET" class="d-flex" style="max-width:350px">
        <input type="text" name="q" class="form-control me-2" placeholder="Search products" value="<?= e($search) ?>">
        <button class="btn btn-secondary"><i class="bi bi-search me-1"></i>Search</button>
    </form>
    <a href="product_form.php" class="btn btn-success btn-lg"><i class="bi bi-plus-circle-fill me-1"></i>Add Product</a>
</div>

<div class="table-responsive">
<table class="table table-bordered align-middle">
    <thead class="table-light">
        <tr><th>#</th><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th style="width:150px">Action</th></tr>
    </thead>
    <tbody>
    <?php foreach ($products as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td>
                <?php if ($p['image']): ?>
                    <img src="<?= BASE_URL ?>assets/images/products/<?= e($p['image']) ?>" width="60" height="60" style="object-fit:cover" alt="">
                <?php else: ?>
                    <span class="text-muted small">No image</span>
                <?php endif; ?>
            </td>
            <td><a href="<?= BASE_URL ?>product.php?id=<?= $p['id'] ?>" class="text-decoration-none fw-semibold" target="_blank"><?= e($p['name']) ?></a></td>
            <td><?= e($p['category']) ?></td>
            <td>₹<?= number_format($p['price'], 2) ?><?php $off = discount_percent($p['price'], $p['mrp'] ?? 0); if ($off): ?> <s class="text-muted small">₹<?= number_format($p['mrp'], 2) ?></s> <span class="badge text-bg-success"><?= $off ?>% off</span><?php endif; ?></td>
            <td>
                <?php if ($p['stock'] == 0): ?>
                    <span class="badge bg-danger">Out of stock</span>
                <?php else: ?>
                    <?= $p['stock'] ?>
                <?php endif; ?>
            </td>
            <td>
                <div class="d-flex gap-1">
                    <a href="product_form.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square me-1"></i>Edit</a>
                    <form method="POST" data-confirm="Delete this product? This cannot be undone.">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <button class="btn btn-sm btn-danger"><i class="bi bi-trash me-1"></i>Delete</button>
                    </form>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$products): ?>
        <tr><td colspan="7" class="text-center text-muted">No products found.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>

<?php require_once '../includes/footer.php'; ?>
