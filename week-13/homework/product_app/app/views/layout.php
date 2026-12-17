<?php
$flash = $flash ?? ($_SESSION['flash'] ?? null);
unset($_SESSION['flash']);
$isLoggedIn = isset($_SESSION['user_id']);
$currentUsername = $_SESSION['username'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Product App') ?> — Homework 13</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php?route=/">ProductManager</a>
            <div class="navbar-nav ms-auto flex-row align-items-center gap-3">
                <?php if ($isLoggedIn): ?>
                    <a class="nav-link <?= ($activeNav ?? '') === 'products' ? 'active fw-semibold' : '' ?>"
                       href="index.php?route=/">Products</a>
                    <a class="nav-link <?= ($activeNav ?? '') === 'categories' ? 'active fw-semibold' : '' ?>"
                       href="index.php?route=/categories">Categories</a>
                    <a class="nav-link <?= ($activeNav ?? '') === 'profile' ? 'active fw-semibold' : '' ?>"
                       href="index.php?route=/profile">Profile (<?= htmlspecialchars($currentUsername) ?>)</a>
                    <a class="btn btn-sm btn-outline-light" href="index.php?route=/logout">Logout</a>
                <?php else: ?>
                    <a class="nav-link <?= ($activeNav ?? '') === 'login' ? 'active fw-semibold' : '' ?>"
                       href="index.php?route=/login">Login</a>
                    <a class="nav-link <?= ($activeNav ?? '') === 'register' ? 'active fw-semibold' : '' ?>"
                       href="index.php?route=/register">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="container flex-grow-1 mb-5">
        <?php if (!empty($flash)): ?>
            <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show">
                <?= htmlspecialchars($flash['msg']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php require $viewFile; ?>
    </main>

    <footer class="bg-white border-top py-3 text-center text-muted small">
        INS3064 — Homework 13: Product Management with Cookies &amp; Sessions Auth
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>