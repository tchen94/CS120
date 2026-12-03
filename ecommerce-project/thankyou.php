<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/cart-functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        $items = loadCart($pdo);
        if (!$items) {
            $pdo->rollBack();
            header('Location: cart.php', true, 303);
            exit;
        }

        // Save the order in the Orders table and get the new order ID.
        $orderDate = new DateTimeImmutable('now', new DateTimeZone('America/New_York'));
        $statement = $pdo->prepare('INSERT INTO Orders (order_date) VALUES (?)');
        $statement->execute([$orderDate->format('Y-m-d H:i:s')]);
        $orderId = (int) $pdo->lastInsertId();

        // Insert each item in the order into the OrderItems table.
        $insertItem = $pdo->prepare(
            'INSERT INTO OrderItems (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)'
        );
        // Save the price paid so later catalog changes do not affect the order history.
        foreach ($items as $item) {
            // Save the price paid so later catalog changes.
            $unitPrice = intdiv($item['price_cents'], 100) . '.'
                . str_pad((string) ($item['price_cents'] % 100), 2, '0', STR_PAD_LEFT);
            $insertItem->execute([$orderId, $item['id'], $item['quantity'], $unitPrice]);
        }
        $pdo->commit();

        // Store the order information in the session so it can be displayed on the confirmation page.
        $_SESSION['last_order'] = [
            'id' => $orderId,
            'total_cents' => array_sum(array_column($items, 'total_cents')),
            'ship_date' => $orderDate->modify('+2 days')->format('F j, Y'),
        ];
        $_SESSION['cart'] = [];

        // Refreshing the confirmation page must not insert the order again.
        header('Location: thankyou.php', true, 303);
        exit;
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        error_log($exception->getMessage());
        http_response_code(500);
        $error = 'We could not save your order. Your cart is still here. Please return to your cart and try again.';
    }
}

$order = $_SESSION['last_order'] ?? null;
if (!$order && $error === '') {
    header('Location: cart.php', true, 303);
    exit;
}

$pageTitle = 'Thank You! | SleekKeebs';
$currentPage = '';
require __DIR__ . '/includes/header.php';
?>

<main id="main-content" class="confirmation-page page-width">
    <?php if ($error !== ''): ?>
        <p class="eyebrow">Please try again</p>
        <h1>Your order needs another try</h1>
        <p class="confirmation-message" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <a class="button" href="cart.php">Return to Cart</a>
    <?php else: ?>
        <p class="eyebrow">Order #<?= (int) $order['id'] ?> confirmed</p>
        <h1>Thanks for your order!</h1>
        <p class="confirmation-message">Your order has been saved and your cart is now empty</p>
        <dl class="confirmation-details">
            <div><dt>Order total</dt><dd><?= formatMoney($order['total_cents']) ?></dd></div>
            <div><dt>Expected ship date</dt><dd><?= htmlspecialchars($order['ship_date'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        </dl>
        <a class="button" href="products.php">Continue Shopping <span aria-hidden="true">&#8599;</span></a>
    <?php endif; ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
