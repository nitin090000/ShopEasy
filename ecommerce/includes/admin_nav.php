<?php $current = basename($_SERVER['PHP_SELF']); ?>
<ul class="nav nav-pills mb-4">
    <li class="nav-item"><a class="nav-link <?= $current === 'dashboard.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>admin/dashboard.php">Dashboard</a></li>
    <li class="nav-item"><a class="nav-link <?= in_array($current, ['products.php','product_form.php']) ? 'active' : '' ?>" href="<?= BASE_URL ?>admin/products.php">Products</a></li>
    <li class="nav-item"><a class="nav-link <?= $current === 'categories.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>admin/categories.php">Categories</a></li>
</ul>
