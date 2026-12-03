<?php
$pageTitle = $pageTitle ?? 'SleekKeebs';
$currentPage = $currentPage ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Discover mechanical keyboards, keycaps, and accessories at SleekKeebs. Make your desk feel like yours.">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="icon" type="image/svg+xml" href="images/favicon.svg">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<a class="skip-link" href="#main-content">Skip to content</a>
<header class="site-header page-width">
    <a href="index.php" class="logo" aria-label="SleekKeebs home"><span class="logo-mark" aria-hidden="true">sk<span>.</span></span>SleekKeebs</a>

    <nav aria-label="Main Navigation">
        <ul>
            <li><a href="index.php" <?= $currentPage === 'home' ? 'aria-current="page"' : '' ?>>Home</a></li>
            <li><a href="products.php" <?= $currentPage === 'products' ? 'aria-current="page"' : '' ?>>Products</a></li>
            <li><a href="orders.php" <?= $currentPage === 'orders' ? 'aria-current="page"' : '' ?>>Orders</a></li>
            <li>
                <a class="cart-link" href="cart.php" aria-label="Shopping cart" title="Shopping cart" <?= $currentPage === 'cart' ? 'aria-current="page"' : '' ?>>
                    <svg class="cart-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M3 3h2l3 12h11l2-8H6" />
                        <circle cx="9" cy="20" r="1" />
                        <circle cx="18" cy="20" r="1" />
                    </svg>
                </a>
            </li>
        </ul>
    </nav>
</header>
