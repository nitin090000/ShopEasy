<?php
// One page for both Add Product and Edit Product (edit when ?id= is given)
require_once '../config/db.php';
require_once '../includes/auth.php';
require_admin();

$imgDir  = __DIR__ . '/../assets/images/products/';
$id      = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$editing = $id > 0;

$product = ['name' => '', 'category_id' => '', 'description' => '', 'price' => '', 'mrp' => '', 'stock' => '', 'image' => ''];

if ($editing) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row) {
        flash_set('danger', 'Product not found.');
        header("Location: products.php");
        exit;
    }
    $product = $row;
}

$cats   = $conn->query("SELECT id, name FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $price       = $_POST['price'] ?? '';
    $stock       = $_POST['stock'] ?? '';
    $mrp         = trim($_POST['mrp'] ?? '');

    // ---- Validation ----
    if (strlen($name) < 3 || strlen($name) > 200) {
        $errors[] = "Product name must be 3 to 200 characters.";
    }
    $chk = $conn->prepare("SELECT id FROM categories WHERE id = ?");
    $chk->bind_param("i", $category_id);
    $chk->execute();
    $chk->store_result();
    if ($chk->num_rows === 0) {
        $errors[] = "Please select a valid category.";
    }
    if (!is_numeric($price) || $price <= 0) {
        $errors[] = "Price must be a number greater than 0.";
    }
    if (!ctype_digit((string)$stock)) {
        $errors[] = "Stock must be a whole number (0 or more).";
    }
    if ($mrp !== '' && (!is_numeric($mrp) || $mrp < $price)) {
        $errors[] = "MRP must be a number that is not lower than the selling price.";
    }

    // ---- Image check (optional) ----
    $newImage = null;
    $tmpFile  = null;
    $ext      = '';
    if (!empty($_FILES['image']['name'])) {
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "Image upload failed. Try a smaller file.";
        } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {
            $errors[] = "Image must be smaller than 2 MB.";
        } else {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
                $errors[] = "Only JPG, PNG, WEBP or GIF images are allowed.";
            } elseif (@getimagesize($_FILES['image']['tmp_name']) === false) {
                $errors[] = "The uploaded file is not a real image.";
            } else {
                $tmpFile = $_FILES['image']['tmp_name'];
            }
        }
    }

    // ---- Save the image, then the product ----
    if (empty($errors) && $tmpFile) {
        if (!is_dir($imgDir)) {
            mkdir($imgDir, 0755, true);
        }
        $newImage = bin2hex(random_bytes(8)) . '.' . $ext;   // random name, avoids clashes
        if (!move_uploaded_file($tmpFile, $imgDir . $newImage)) {
            $errors[] = "Could not save the image. Check folder permissions.";
            $newImage = null;
        }
    }

    if (empty($errors)) {
        $priceVal  = (float)$price;
        $stockVal  = (int)$stock;
        $mrpVal    = ($mrp === '') ? null : (float)$mrp;
        $imageName = $newImage ?? $product['image'];

        if ($editing) {
            $stmt = $conn->prepare("UPDATE products SET category_id=?, name=?, description=?, price=?, mrp=?, stock=?, image=? WHERE id=?");
            $stmt->bind_param("issddisi", $category_id, $name, $description, $priceVal, $mrpVal, $stockVal, $imageName, $id);
            $stmt->execute();
            // remove the old picture if it was replaced
            if ($newImage && $product['image'] && is_file($imgDir . $product['image'])) {
                unlink($imgDir . $product['image']);
            }
            flash_set('success', 'Product updated.');
        } else {
            $stmt = $conn->prepare("INSERT INTO products (category_id, name, description, price, mrp, stock, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issddis", $category_id, $name, $description, $priceVal, $mrpVal, $stockVal, $imageName);
            $stmt->execute();
            flash_set('success', 'Product added.');
        }
        header("Location: products.php");
        exit;
    }

    // Validation failed: keep what the admin typed
    $product['name']        = $name;
    $product['category_id'] = $category_id;
    $product['description'] = $description;
    $product['price']       = $price;
    $product['stock']       = $stock;
    $product['mrp']         = $mrp;
}

require_once '../includes/header.php';
?>

<h2 class="mb-3"><?= $editing ? 'Edit Product' : 'Add Product' ?></h2>
<?php require_once '../includes/admin_nav.php'; ?>

<?php if (!$cats): ?>
    <div class="alert alert-warning">You need at least one category first. <a href="categories.php">Add a category</a>.</div>
<?php else: ?>

<?php foreach ($errors as $err): ?>
    <div class="alert alert-danger py-2"><?= e($err) ?></div>
<?php endforeach; ?>

<div class="card shadow-sm"><div class="card-body">
<form method="POST" enctype="multipart/form-data">
    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" value="<?= e($product['name']) ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select" required>
                <option value="">-- Select --</option>
                <?php foreach ($cats as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $c['id'] == $product['category_id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" rows="4" class="form-control"><?= e($product['description']) ?></textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label">Price (₹)</label>
            <input type="number" name="price" step="0.01" min="0.01" class="form-control" value="<?= e($product['price']) ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">MRP / Original price (₹) <small class="text-muted">optional</small></label>
            <input type="number" name="mrp" step="0.01" min="0.01" class="form-control" value="<?= e($product['mrp'] ?? '') ?>" placeholder="Shown struck-out">
            <div class="form-text">Set higher than the price to show a discount badge.</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" min="0" class="form-control" value="<?= e($product['stock']) ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Image (JPG/PNG/WEBP, max 2 MB)</label>
            <input type="file" name="image" class="form-control" accept="image/*" data-preview="#imgPreview">
        </div>
        <div class="col-12"><img id="imgPreview" class="img-preview d-none" alt="Preview"></div>
        <?php if ($editing && $product['image']): ?>
            <div class="col-12">
                <p class="mb-1 small text-muted">Current image (upload a new one to replace it):</p>
                <img src="<?= BASE_URL ?>assets/images/products/<?= e($product['image']) ?>" height="100" alt="">
            </div>
        <?php endif; ?>
    </div>
    <div class="mt-4">
        <button class="btn btn-primary"><?= $editing ? 'Update Product' : 'Save Product' ?></button>
        <a href="products.php" class="btn btn-secondary">Cancel</a>
    </div>
</form>
</div></div>

<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
