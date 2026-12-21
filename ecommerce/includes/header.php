<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ShopEasy</title>
    <script>try{document.documentElement.setAttribute('data-bs-theme',localStorage.getItem('theme')||'light')}catch(e){}</script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>index.php"><i class="bi bi-bag-heart-fill me-1"></i>ShopEasy</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>index.php"><i class="bi bi-house me-1"></i>Home</a></li>
                <?php if (is_logged_in()): ?>
                    <?php if (is_admin()): ?>
                        <li class="nav-item"><a class="btn btn-sm btn-warning ms-lg-2 my-1 my-lg-0" href="<?= BASE_URL ?>admin/product_form.php"><i class="bi bi-plus-circle-fill me-1"></i>Add Product</a></li>
                        <li class="nav-item"><a class="btn btn-sm btn-light ms-lg-2 my-1 my-lg-0" href="<?= BASE_URL ?>admin/products.php"><i class="bi bi-box-seam me-1"></i>Products</a></li>
                        <li class="nav-item"><a class="btn btn-sm btn-light ms-lg-2 my-1 my-lg-0" href="<?= BASE_URL ?>admin/dashboard.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><span class="nav-link"><i class="bi bi-person-circle me-1"></i><?= e($_SESSION['name']) ?></span></li>
                    <li class="nav-item"><a class="btn btn-sm btn-outline-light ms-lg-2 my-1 my-lg-0" href="<?= BASE_URL ?>logout.php"><i class="bi bi-box-arrow-right me-1"></i>Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="btn btn-sm btn-outline-light ms-lg-2 my-1 my-lg-0" href="<?= BASE_URL ?>login.php">Login</a></li>
                    <li class="nav-item"><a class="btn btn-sm btn-light ms-lg-2" href="<?= BASE_URL ?>register.php">Sign up</a></li>
                <?php endif; ?>
                <li class="nav-item ms-lg-2">
                    <button class="btn btn-sm btn-outline-light" id="themeToggle" type="button" aria-label="Toggle dark mode"><i class="bi bi-moon-stars"></i></button>
                </li>
            </ul>
        </div>
    </div>
</nav>
<main class="container my-4">
