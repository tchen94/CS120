<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/cart-functions.php';

// Historical totals use the price saved at checkout, not today's product price.
$statement = $pdo->query(
    'SELECT o.id AS order_id, o.order_date,
            oi.id AS item_id, p.name, oi.quantity,
            oi.unit_price * 100 AS unit_price_cents
     FROM Orders o
     LEFT JOIN OrderItems oi ON oi.order_id = o.id
     LEFT JOIN Products p ON p.id = oi.product_id
     ORDER BY o.order_date DESC, o.id DESC, oi.id ASC'
);

// Group the joined rows into orders, each with its own list of items.
$orders = [];
foreach ($statement->fetchAll() as $row) {
    $orderId = (int) $row['order_id'];
    // Create a new order entry if it doesn't exist yet.
    if (!isset($orders[$orderId])) {
        $orders[$orderId] = [
            // Use the order date from the database, not the current time.
            'date' => new DateTimeImmutable($row['order_date'], new DateTimeZone('America/New_York')),
            'items' => [],
            'total_cents' => 0,
        ];
    }
    // Add the item to the order's list of items if it exists.
    if ($row['item_id'] !== null) {
        $lineTotal = (int) $row['unit_price_cents'] * (int) $row['quantity'];
        $orders[$orderId]['items'][] = [
            'name' => $row['name'] ?? 'Unavailable product',
            'quantity' => (int) $row['quantity'],
            'total_cents' => $lineTotal,
        ];
        $orders[$orderId]['total_cents'] += $lineTotal;
    }
}

$pageTitle = 'Orders | SleekKeebs';
$currentPage = 'orders';
require __DIR__ . '/includes/header.php';
?>

<main id="main-content" class="orders-page page-width">
    <div class="catalog-heading">
        <p class="eyebrow">Order history</p>
        <h1>Orders</h1>
    </div>

    <?php if ($orders): ?>
        <div class="orders-list">
            <?php foreach ($orders as $orderId => $order): ?>
                <article class="order-card" aria-labelledby="order-<?= $orderId ?>">
                    <div class="order-card-heading">
                        <div>
                            <h2 id="order-<?= $orderId ?>">Order #<?= $orderId ?></h2>
                            <p><time datetime="<?= $order['date']->format('Y-m-d\TH:i:sP') ?>"><?= $order['date']->format('F j, Y \a\t g:i A T') ?></time></p>
                        </div>
                        <p class="order-card-total">Order total <strong><?= formatMoney($order['total_cents']) ?></strong></p>
                    </div>
                    <?php if ($order['items']): ?>
                        <div class="cart-table-wrapper">
                            <table class="cart-table order-items-table">
                                <caption class="visually-hidden">Items in order #<?= $orderId ?></caption>
                                <thead>
                                    <tr><th scope="col">Item name</th><th scope="col">Quantity</th><th scope="col">Total cost</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($order['items'] as $item): ?>
                                        <tr>
                                            <th scope="row"><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></th>
                                            <td><?= $item['quantity'] ?></td>
                                            <td><?= formatMoney($item['total_cents']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="order-no-items">No items were recorded for this order.</p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="cart-empty">
            <h2>No orders yet.</h2>
            <p>Completed orders will appear here after checkout.</p>
            <a class="button" href="products.php">Explore the collection <span aria-hidden="true">&#8599;</span></a>
        </div>
    <?php endif; ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
