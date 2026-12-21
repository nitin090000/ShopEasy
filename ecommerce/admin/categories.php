<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_admin();

// ---- Handle form submissions (before any HTML) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        if (strlen($name) < 2 || strlen($name) > 100) {
            flash_set('danger', 'Category name must be 2 to 100 characters.');
        } else {
            $stmt = $conn->prepare("SELECT id FROM categories WHERE name = ?");
            $stmt->bind_param("s", $name);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                flash_set('danger', 'That category already exists.');
            } else {
                $ins = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
                $ins->bind_param("s", $name);
                $ins->execute();
                flash_set('success', 'Category added.');
            }
        }
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare("SELECT COUNT(*) AS c FROM products WHERE category_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $count = $stmt->get_result()->fetch_assoc()['c'];
        if ($count > 0) {
            flash_set('danger', 'Cannot delete: this category still has products. Move or delete them first.');
        } else {
            $del = $conn->prepare("DELETE FROM categories WHERE id = ?");
            $del->bind_param("i", $id);
            $del->execute();
            flash_set('success', 'Category deleted.');
        }
    }

    header("Location: categories.php");
    exit;
}

$cats = $conn->query("SELECT c.id, c.name, COUNT(p.id) AS total
                      FROM categories c LEFT JOIN products p ON p.category_id = c.id
                      GROUP BY c.id, c.name ORDER BY c.name")->fetch_all(MYSQLI_ASSOC);

require_once '../includes/header.php';
?>

<h2 class="mb-3">Categories</h2>
<?php require_once '../includes/admin_nav.php'; ?>
<?php flash_show(); ?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm"><div class="card-body">
            <h5>Add Category</h5>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <input type="text" name="name" class="form-control mb-3" placeholder="e.g. Sports" required>
                <button class="btn btn-success w-100"><i class="bi bi-plus-circle-fill me-1"></i>Add Category</button>
            </form>
        </div></div>
    </div>
    <div class="col-md-8">
        <table class="table table-bordered align-middle">
            <thead class="table-light"><tr><th>#</th><th>Name</th><th>Products</th><th style="width:100px">Action</th></tr></thead>
            <tbody>
            <?php foreach ($cats as $c): ?>
                <tr>
                    <td><?= $c['id'] ?></td>
                    <td><?= e($c['name']) ?></td>
                    <td><?= $c['total'] ?></td>
                    <td>
                        <form method="POST" data-confirm="Delete this category?">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <button class="btn btn-sm btn-danger"><i class="bi bi-trash me-1"></i>Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$cats): ?><tr><td colspan="4" class="text-center text-muted">No categories yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
