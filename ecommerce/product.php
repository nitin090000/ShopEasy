<?php
require_once 'config/db.php';
require_once 'includes/auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("SELECT p.*, c.name AS category FROM products p
                        JOIN categories c ON c.id = p.category_id WHERE p.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    http_response_code(404);
    require_once 'includes/header.php';
    echo '<div class="text-center py-5"><i class="bi bi-emoji-frown display-3"></i><h3 class="mt-3">Product not found</h3><a href="index.php" class="btn btn-primary mt-2">Back to shop</a></div>';
    require_once 'includes/footer.php';
    exit;
}

// ---- Save or delete a review ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_login();
    $action = $_POST['action'] ?? '';

    if ($action === 'save_review') {
        $rating  = (int)($_POST['rating'] ?? 0);
        $comment = trim($_POST['comment'] ?? '');
        if ($rating < 1 || $rating > 5) {
            flash_set('danger', 'Please choose a star rating.');
        } elseif (strlen($comment) > 1000) {
            flash_set('danger', 'Review must be under 1000 characters.');
        } else {
            $uid = $_SESSION['user_id'];
            $ins = $conn->prepare("INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)
                                   ON DUPLICATE KEY UPDATE rating = VALUES(rating), comment = VALUES(comment), created_at = CURRENT_TIMESTAMP");
            $ins->bind_param("iiis", $id, $uid, $rating, $comment);
            $ins->execute();
            flash_set('success', 'Thanks! Your review has been saved.');
        }
    }

    if ($action === 'delete_review') {
        $rid = (int)($_POST['review_id'] ?? 0);
        if (is_admin()) {
            $del = $conn->prepare("DELETE FROM reviews WHERE id = ? AND product_id = ?");
            $del->bind_param("ii", $rid, $id);
        } else {
            $uid = $_SESSION['user_id'];
            $del = $conn->prepare("DELETE FROM reviews WHERE id = ? AND user_id = ? AND product_id = ?");
            $del->bind_param("iii", $rid, $uid, $id);
        }
        $del->execute();
        flash_set('success', 'Review deleted.');
    }

    header("Location: product.php?id=$id#reviews");
    exit;
}

// ---- Rating summary ----
$sum = $conn->prepare("SELECT COUNT(*) AS c, COALESCE(AVG(rating),0) AS a FROM reviews WHERE product_id = ?");
$sum->bind_param("i", $id);
$sum->execute();
$s = $sum->get_result()->fetch_assoc();
$reviewCount = (int)$s['c'];
$avg = round((float)$s['a'], 1);

$dist = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
$d = $conn->prepare("SELECT rating, COUNT(*) AS c FROM reviews WHERE product_id = ? GROUP BY rating");
$d->bind_param("i", $id);
$d->execute();
foreach ($d->get_result() as $row) { $dist[(int)$row['rating']] = (int)$row['c']; }

$rv = $conn->prepare("SELECT r.*, u.name FROM reviews r JOIN users u ON u.id = r.user_id
                      WHERE r.product_id = ? ORDER BY r.created_at DESC");
$rv->bind_param("i", $id);
$rv->execute();
$reviews = $rv->get_result()->fetch_all(MYSQLI_ASSOC);

$myReview = null;
if (is_logged_in()) {
    foreach ($reviews as $r) {
        if ($r['user_id'] == $_SESSION['user_id']) { $myReview = $r; }
    }
}

// ---- Related products ----
$rel = $conn->prepare("SELECT p.*, (SELECT ROUND(AVG(rating),1) FROM reviews r WHERE r.product_id = p.id) AS avg_rating
                       FROM products p WHERE p.category_id = ? AND p.id <> ? ORDER BY RAND() LIMIT 4");
$rel->bind_param("ii", $product['category_id'], $id);
$rel->execute();
$related = $rel->get_result()->fetch_all(MYSQLI_ASSOC);

$mrp    = $product['mrp'] ?? null;
$off    = discount_percent($product['price'], $mrp);
$save   = $off ? $mrp - $product['price'] : 0;
$stock  = (int)$product['stock'];
$img    = $product['image'] ? BASE_URL . 'assets/images/products/' . $product['image'] : '';

require_once 'includes/header.php';
flash_show();
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item"><?= e($product['category']) ?></li>
        <li class="breadcrumb-item active"><?= e($product['name']) ?></li>
    </ol>
</nav>

<div class="card shadow-sm mb-4"><div class="card-body p-4">
<div class="row g-4">
    <div class="col-md-5">
        <div class="detail-img">
            <?php if ($off): ?><span class="off-badge"><?= $off ?>% OFF</span><?php endif; ?>
            <?php if ($img): ?>
                <img src="<?= e($img) ?>" alt="<?= e($product['name']) ?>">
            <?php else: ?>
                <div class="noimg"><i class="bi bi-image"></i></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-7">
        <span class="badge text-bg-secondary mb-2"><?= e($product['category']) ?></span>
        <h2 class="mb-2"><?= e($product['name']) ?></h2>

        <a href="#reviews" class="text-decoration-none d-inline-flex align-items-center gap-2 mb-3">
            <?php if ($reviewCount): ?>
                <span class="rating-pill"><?= number_format($avg, 1) ?> <i class="bi bi-star-fill"></i></span>
                <?= stars_html($avg) ?>
                <span class="text-muted small"><?= $reviewCount ?> review<?= $reviewCount == 1 ? '' : 's' ?></span>
            <?php else: ?>
                <span class="text-muted small">No reviews yet. Be the first!</span>
            <?php endif; ?>
        </a>

        <div class="detail-price mb-1"><?= price_html($product['price'], $mrp) ?></div>
        <?php if ($off): ?>
            <div class="text-success fw-semibold mb-2">You save ₹<?= number_format($save, 2) ?> (<?= $off ?>%)</div>
        <?php endif; ?>

        <div class="mb-3">
            <?php if ($stock === 0): ?>
                <span class="badge text-bg-danger fs-6">Out of stock</span>
            <?php elseif ($stock <= 5): ?>
                <span class="badge text-bg-warning fs-6"><i class="bi bi-lightning-fill"></i> Hurry! Only <?= $stock ?> left</span>
            <?php else: ?>
                <span class="badge text-bg-success fs-6"><i class="bi bi-check-circle"></i> In stock</span>
            <?php endif; ?>
        </div>

        <p class="text-muted"><?= nl2br(e($product['description'] ?: 'No description available.')) ?></p>

        <div class="d-flex flex-wrap gap-2 my-4">
            <button class="btn btn-primary btn-lg" type="button" <?= $stock === 0 ? 'disabled' : '' ?>
                    data-toast="Cart is coming in the next update!"><i class="bi bi-cart-plus me-1"></i>Add to Cart</button>
            <button class="btn btn-outline-secondary btn-lg" type="button" data-copy><i class="bi bi-share me-1"></i>Share</button>
        </div>

        <div class="row g-2 small text-muted">
            <div class="col-6"><i class="bi bi-truck me-1 text-primary"></i>Delivery in 3-5 days</div>
            <div class="col-6"><i class="bi bi-arrow-repeat me-1 text-primary"></i>Easy returns</div>
            <div class="col-6"><i class="bi bi-shield-check me-1 text-primary"></i>Secure payments</div>
            <div class="col-6"><i class="bi bi-patch-check me-1 text-primary"></i>Genuine products</div>
        </div>
    </div>
</div>
</div></div>

<!-- Reviews -->
<div class="card shadow-sm mb-4" id="reviews"><div class="card-body p-4">
    <h4 class="mb-4">Customer reviews</h4>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="text-center mb-3">
                <div class="display-4 fw-bold"><?= $reviewCount ? number_format($avg, 1) : '–' ?></div>
                <?= stars_html($avg) ?>
                <div class="text-muted small"><?= $reviewCount ?> rating<?= $reviewCount == 1 ? '' : 's' ?></div>
            </div>
            <?php foreach ($dist as $star => $cnt): $pct = $reviewCount ? round($cnt / $reviewCount * 100) : 0; ?>
                <div class="d-flex align-items-center gap-2 small mb-1">
                    <span style="width:28px"><?= $star ?> <i class="bi bi-star-fill stars"></i></span>
                    <div class="progress flex-grow-1" style="height:8px"><div class="progress-bar bg-warning" style="width:<?= $pct ?>%"></div></div>
                    <span class="text-muted" style="width:32px"><?= $pct ?>%</span>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="col-md-8">
            <?php if (is_logged_in()): ?>
                <form method="POST" class="border rounded p-3 mb-4">
                    <input type="hidden" name="action" value="save_review">
                    <h6><?= $myReview ? 'Edit your review' : 'Write a review' ?></h6>
                    <div class="star-input mb-2">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <input type="radio" id="star<?= $i ?>" name="rating" value="<?= $i ?>" <?= $myReview && $myReview['rating'] == $i ? 'checked' : '' ?>>
                            <label for="star<?= $i ?>" title="<?= $i ?> stars"><i class="bi bi-star-fill"></i></label>
                        <?php endfor; ?>
                    </div>
                    <textarea name="comment" rows="3" maxlength="1000" class="form-control mb-2" placeholder="Share your experience with this product (optional)"><?= e($myReview['comment'] ?? '') ?></textarea>
                    <button class="btn btn-primary"><i class="bi bi-send me-1"></i><?= $myReview ? 'Update review' : 'Submit review' ?></button>
                </form>
            <?php else: ?>
                <div class="alert alert-info"><a href="login.php" class="alert-link">Login</a> to write a review.</div>
            <?php endif; ?>

            <?php foreach ($reviews as $r): ?>
                <div class="d-flex gap-3 mb-4">
                    <div class="avatar"><?= e(strtoupper(substr($r['name'], 0, 1))) ?></div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between">
                            <strong><?= e($r['name']) ?></strong>
                            <small class="text-muted"><?= date('d M Y', strtotime($r['created_at'])) ?></small>
                        </div>
                        <?= stars_html($r['rating']) ?>
                        <?php if ($r['comment']): ?><p class="mb-1 mt-1"><?= nl2br(e($r['comment'])) ?></p><?php endif; ?>
                        <?php if (is_admin() || (is_logged_in() && $r['user_id'] == $_SESSION['user_id'])): ?>
                            <form method="POST" data-confirm="Delete this review?">
                                <input type="hidden" name="action" value="delete_review">
                                <input type="hidden" name="review_id" value="<?= $r['id'] ?>">
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash me-1"></i>Delete</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (!$reviews): ?><p class="text-muted">No reviews yet.</p><?php endif; ?>
        </div>
    </div>
</div></div>

<!-- Related -->
<?php if ($related): ?>
<h4 class="mb-3">You may also like</h4>
<div class="row g-4">
    <?php foreach ($related as $p): $pimg = $p['image'] ? BASE_URL . 'assets/images/products/' . $p['image'] : ''; ?>
        <div class="col-6 col-md-3">
            <a href="product.php?id=<?= $p['id'] ?>" class="text-decoration-none text-reset">
                <div class="card product-card h-100 shadow-sm">
                    <div class="thumb">
                        <?php if ($pimg): ?><img src="<?= e($pimg) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
                        <?php else: ?><div class="noimg"><i class="bi bi-image"></i></div><?php endif; ?>
                    </div>
                    <div class="card-body">
                        <h6 class="mb-1"><?= e($p['name']) ?></h6>
                        <?php if ($p['avg_rating']): ?><div class="small"><?= stars_html($p['avg_rating']) ?></div><?php endif; ?>
                        <div><?= price_html($p['price'], $p['mrp'] ?? null) ?></div>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
