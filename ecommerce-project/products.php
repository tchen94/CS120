<?php
session_start();
require_once __DIR__ . '/includes/db.php';

// This is probably not safe to do in production, but definitely add some type of
// tokenization or other security measures in a real application.
$_SESSION['cart'] = $_SESSION['cart'] ?? [];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);

    if (!$productId || $productId < 1) {
        http_response_code(400);
        $error = 'Please choose a valid product.';
    } else {
        $statement = $pdo->prepare('SELECT id FROM Products WHERE id = ?');
        $statement->execute([$productId]);
        if ($statement->fetch()) {
            // Store only IDs and quantities here; prices come from MySQL.
            $_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + 1;
            header('Location: cart.php', true, 303);
            exit;
        }
        http_response_code(400);
        $error = 'That product is no longer available.';
    }
}

$statement = $pdo->query(
    'SELECT id, name, price, description, image_url FROM Products ORDER BY id'
);
$products = $statement->fetchAll();
$pageTitle = 'Products | SleekKeebs';
$currentPage = 'products';
require __DIR__ . '/includes/header.php';
?>

<main id="main-content" class="catalog page-width">
    <div class="catalog-heading">
        <p class="eyebrow">The collection</p>
        <h1>Find your next desk favorite</h1>
        <p>Explore our keyboards and make your setup your own</p>
    </div>

    <?php if ($error !== ''): ?>
        <p class="catalog-message" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($products): ?>
        <div class="catalog-grid">
            <?php foreach ($products as $product): ?>
                <?php
                $productId = (int) $product['id'];
                $imagePath = (string) $product['image_url'];
                if (!preg_match('~^images/[a-zA-Z0-9_./ -]+$~D', $imagePath)
                    || str_contains($imagePath, '..')) {
                    $imagePath = 'images/tofu65.png';
                }
                ?>
                <article class="catalog-card">
                    <div class="catalog-image">
                        <img src="<?= htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8') ?>"
                             alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                             width="700" height="500" loading="lazy">
                    </div>
                    <div class="catalog-product-info">
                        <h2><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <p class="catalog-price">$<?= number_format((float) $product['price'], 2) ?></p>
                    </div>
                    <div class="catalog-actions">
                        <form action="products.php" method="post">
                            <input type="hidden" name="product_id" value="<?= $productId ?>">
                            <button class="button" type="submit">Add to Cart</button>
                        </form>
                        <button class="button catalog-more" type="button" data-description-toggle
                                aria-expanded="false" aria-controls="description-<?= $productId ?>" hidden>More</button>
                    </div>
                    <div class="catalog-description" id="description-<?= $productId ?>" data-product-description>
                        <p><?= nl2br(htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8')) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <!-- If there are no products, display a message to the user. -->
        <p class="catalog-message">Our collection is being updated. Check back soon!</p>
    <?php endif; ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
