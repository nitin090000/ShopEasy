<?php
require_once 'includes/header.php';

$cats = $conn->query("SELECT id, name FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$products = $conn->query("SELECT p.*, c.name AS category,
                            (SELECT ROUND(AVG(rating),1) FROM reviews r WHERE r.product_id = p.id) AS avg_rating,
                            (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id) AS review_count
                          FROM products p JOIN categories c ON c.id = p.category_id
                          ORDER BY p.id DESC")->fetch_all(MYSQLI_ASSOC);
?>

<section class="hero mb-4">
    <h1>Find something you'll love</h1>
    <p class="mb-0 opacity-75">Browse our latest products. Results update as you type.</p>
    <div class="search-box">
        <i class="bi bi-search"></i>
        <input type="text" id="searchInput" class="form-control form-control-lg" placeholder="Search products...">
    </div>
</section>

<div class="cat-pills">
    <button class="cat-pill active" data-cat="0">All</button>
    <?php foreach ($cats as $c): ?>
        <button class="cat-pill" data-cat="<?= $c['id'] ?>"><?= e($c['name']) ?></button>
    <?php endforeach; ?>
</div>

<div class="d-flex justify-content-between align-items-center my-3">
    <span class="text-muted" id="resultCount"></span>
    <select id="sortSelect" class="form-select form-select-sm w-auto">
        <option value="new">Newest first</option>
        <option value="low">Price: low to high</option>
        <option value="high">Price: high to low</option>
        <option value="rating">Top rated</option>
        <option value="discount">Biggest discount</option>
    </select>
</div>

<div class="row g-4" id="productGrid">
<?php foreach ($products as $i => $p): ?>
    <?php
        $img = $p['image'] ? BASE_URL . 'assets/images/products/' . $p['image'] : '';
        $off = discount_percent($p['price'], $p['mrp'] ?? 0);
        $url = BASE_URL . 'product.php?id=' . $p['id'];
    ?>
    <div class="col-6 col-md-4 col-lg-3 product-col" style="animation-delay:<?= min($i, 12) * 0.04 ?>s"
         data-id="<?= $p['id'] ?>" data-cat="<?= $p['category_id'] ?>" data-catname="<?= e($p['category']) ?>"
         data-title="<?= e($p['name']) ?>" data-search="<?= e(strtolower($p['name'] . ' ' . $p['category'])) ?>"
         data-price="<?= e($p['price']) ?>" data-desc="<?= e($p['description']) ?>"
         data-img="<?= e($img) ?>" data-stock="<?= (int)$p['stock'] ?>"
         data-rating="<?= (float)$p['avg_rating'] ?>" data-discount="<?= $off ?>" data-url="<?= e($url) ?>">
        <div class="card product-card h-100 shadow-sm">
            <div class="thumb">
                <a href="<?= e($url) ?>">
                <?php if ($img): ?>
                    <img src="<?= e($img) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
                <?php else: ?>
                    <div class="noimg"><i class="bi bi-image"></i></div>
                <?php endif; ?>
                </a>
                <?php if ($off): ?><span class="off-badge"><?= $off ?>% OFF</span><?php endif; ?>
                <button class="wish-btn" type="button" aria-label="Wishlist"><i class="bi bi-heart"></i></button>
            </div>
            <div class="card-body d-flex flex-column">
                <small class="text-muted"><?= e($p['category']) ?></small>
                <h6 class="card-title mb-1"><a href="<?= e($url) ?>" class="text-reset text-decoration-none stretched-title"><?= e($p['name']) ?></a></h6>
                <div class="small mb-1">
                    <?php if ($p['review_count']): ?>
                        <?= stars_html($p['avg_rating']) ?> <span class="text-muted">(<?= (int)$p['review_count'] ?>)</span>
                    <?php else: ?>
                        <span class="text-muted">No reviews yet</span>
                    <?php endif; ?>
                </div>
                <div class="mb-2"><?= price_html($p['price'], $p['mrp'] ?? null) ?></div>
                <div class="mt-auto d-flex justify-content-between align-items-center">
                    <?php if ($p['stock'] == 0): ?>
                        <span class="badge text-bg-danger">Out of stock</span>
                    <?php elseif ($p['stock'] <= 5): ?>
                        <span class="badge text-bg-warning">Only <?= (int)$p['stock'] ?> left</span>
                    <?php else: ?>
                        <span class="badge text-bg-success">In stock</span>
                    <?php endif; ?>
                    <button class="btn btn-sm btn-primary quick-view" type="button"><i class="bi bi-eye me-1"></i>Quick view</button>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>

<div id="emptyState" class="text-center text-muted py-5 d-none">
    <i class="bi bi-search display-4"></i>
    <p class="mt-2">No products match your search.</p>
</div>

<div class="modal fade" id="quickView" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content">
        <div class="modal-header border-0"><button class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body pt-0">
            <div class="row g-4">
                <div class="col-md-6"><img id="qvImg" class="img-fluid rounded w-100" style="max-height:340px;object-fit:cover" alt=""></div>
                <div class="col-md-6">
                    <small class="text-muted" id="qvCat"></small>
                    <h3 id="qvTitle"></h3>
                    <div class="price fs-4 mb-2" id="qvPrice"></div>
                    <div class="mb-3" id="qvStock"></div>
                    <p id="qvDesc" class="text-muted"></p>
                    <a id="qvLink" href="#" class="btn btn-primary"><i class="bi bi-arrow-right-circle me-1"></i>View full details &amp; reviews</a>
                </div>
            </div>
        </div>
    </div></div>
</div>

<?php require_once 'includes/footer.php'; ?>
