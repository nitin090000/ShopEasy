<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_admin();
require_once '../includes/header.php';

function count_rows($conn, $table) {
    $r = $conn->query("SELECT COUNT(*) AS c FROM $table");
    return (int)$r->fetch_assoc()['c'];
}
$sales = (float)$conn->query("SELECT COALESCE(SUM(total),0) AS s FROM orders WHERE status <> 'Cancelled'")->fetch_assoc()['s'];

$stats = [
    ['Products',   count_rows($conn, 'products'),   'bi-box-seam',   '#4f46e5', 0, ''],
    ['Categories', count_rows($conn, 'categories'), 'bi-tags',       '#0ea5e9', 0, ''],
    ['Orders',     count_rows($conn, 'orders'),     'bi-receipt',    '#f59e0b', 0, ''],
    ['Total Sales', $sales,                         'bi-currency-rupee', '#22c55e', 2, '₹'],
];
$low = $conn->query("SELECT name, stock FROM products WHERE stock <= 5 ORDER BY stock ASC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
?>

<h2 class="mb-3">Admin Dashboard</h2>
<?php require_once '../includes/admin_nav.php'; ?>
<?php flash_show(); ?>

<div class="row g-3 mb-4">
<?php foreach ($stats as $s): ?>
    <div class="col-6 col-lg-3">
        <div class="card stat-card shadow-sm"><div class="card-body d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:<?= $s[3] ?>"><i class="bi <?= $s[2] ?>"></i></div>
            <div>
                <div class="text-muted small"><?= $s[0] ?></div>
                <div class="fs-4 fw-bold" data-count="<?= $s[1] ?>" data-decimals="<?= $s[4] ?>" data-prefix="<?= $s[5] ?>">0</div>
            </div>
        </div></div>
    </div>
<?php endforeach; ?>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card shadow-sm h-100"><div class="card-body">
            <h5>Quick actions</h5>
            <a href="product_form.php" class="btn btn-primary me-2 mb-2"><i class="bi bi-plus-lg me-1"></i>Add product</a>
            <a href="categories.php" class="btn btn-outline-primary mb-2"><i class="bi bi-tags me-1"></i>Manage categories</a>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm h-100"><div class="card-body">
            <h5>Low stock alert</h5>
            <?php if ($low): ?>
                <ul class="list-group list-group-flush">
                <?php foreach ($low as $l): ?>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <?= e($l['name']) ?>
                        <span class="badge <?= $l['stock'] == 0 ? 'text-bg-danger' : 'text-bg-warning' ?>"><?= $l['stock'] ?> left</span>
                    </li>
                <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-muted mb-0">All products are well stocked.</p>
            <?php endif; ?>
        </div></div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
