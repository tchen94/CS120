<?php
session_start();
require_once __DIR__ . '/includes/db.php';
// Keeping the file clean and simple, so all the cart logic is in a separate file.
require_once __DIR__ . '/includes/cart-functions.php';

$_SESSION['cart'] = $_SESSION['cart'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    if ($productId && isset($_SESSION['cart'][$productId])) {
        // Remove one unit and remove the row when its quantity reaches zero.
        $_SESSION['cart'][$productId]--;
        if ($_SESSION['cart'][$productId] <= 0) {
            unset($_SESSION['cart'][$productId]);
        }
    }
    // Redirect to the cart page to avoid resubmission on refresh.
    header('Location: cart.php', true, 303);
    exit;
}

$items = loadCart($pdo);
$totalCents = array_sum(array_column($items, 'total_cents'));
$pageTitle = 'Your Cart | SleekKeebs';
$currentPage = 'cart';
require __DIR__ . '/includes/header.php';
?>

<main id="main-content" class="cart-page page-width">
    <div class="catalog-heading">
        <p class="eyebrow">Your next setup starts here</p>
        <h1>Your cart</h1>
    </div>

    <?php if ($items): ?>
        <div class="cart-table-wrapper">
            <table class="cart-table">
                <caption class="visually-hidden">Products in your shopping cart</caption>
                <thead>
                    <tr><th scope="col">Product</th><th scope="col">Quantity</th><th scope="col">Price</th><th scope="col">Total</th><th scope="col">Remove</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <th scope="row"><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></th>
                            <td><?= $item['quantity'] ?></td>
                            <td><?= formatMoney($item['price_cents']) ?></td>
                            <td><?= formatMoney($item['total_cents']) ?></td>
                            <td>
                                <form action="cart.php" method="post">
                                    <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                    <button class="remove-button" type="submit" aria-label="Remove one <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?> from cart">Remove from cart</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="cart-summary">
            <p class="order-total">Order total <strong><?= formatMoney($totalCents) ?></strong></p>
            <div class="checkout-actions">
                <a class="button button-secondary" href="products.php">Continue Shopping</a>
                <form action="thankyou.php" method="post">
                    <button class="button" type="submit">Check Out <span aria-hidden="true">&#8599;</span></button>
                </form>
            </div>
        </div>
    <?php else: ?>
        <!-- If the cart is empty, display a message to the user. -->
        <div class="cart-empty">
            <h2>Your cart is empty</h2>
            <p>Find a keyboard that makes your desk feel like yours</p>
            <a class="button" href="products.php">Continue Shopping <span aria-hidden="true">&#8599;</span></a>
        </div>
    <?php endif; ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
