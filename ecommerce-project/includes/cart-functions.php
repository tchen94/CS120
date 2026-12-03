<?php

// Both pages calculate totals from database prices, using integer cents.
function loadCart(PDO $pdo): array
{
    $cart = $_SESSION['cart'] ?? [];
    // Remove any invalid product IDs or quantities from the cart. Validation step
    $cart = array_filter($cart, static function ($quantity, $id) {
        return ctype_digit((string) $id) && (int) $id > 0
            && is_int($quantity) && $quantity > 0;
    }, ARRAY_FILTER_USE_BOTH);
    // Store the cleaned cart back in the session so it is always valid.
    $_SESSION['cart'] = $cart;
    if (!$cart) return [];

    $placeholders = implode(',', array_fill(0, count($cart), '?'));
    $statement = $pdo->prepare(
        "SELECT id, name, price FROM Products WHERE id IN ($placeholders) ORDER BY id"
    );
    $statement->execute(array_keys($cart));
    $items = [];
    $validCart = [];
    // Loop through the products returned from the database and build an array of items with their quantities and total prices.
    foreach ($statement->fetchAll() as $product) {
        $id = (int) $product['id'];
        $quantity = $cart[$id];
        $priceParts = explode('.', (string) $product['price']);
        $priceCents = (int) $priceParts[0] * 100
            + (int) str_pad($priceParts[1] ?? '', 2, '0');
        $items[] = [
            'id' => $id,
            'name' => $product['name'],
            'quantity' => $quantity,
            'price_cents' => $priceCents,
            'total_cents' => $priceCents * $quantity,
        ];
        $validCart[$id] = $quantity;
    }
    // Store the cleaned cart back in the session so it is always valid.
    $_SESSION['cart'] = $validCart;
    return $items;
}

// Format integer cents as a string in dollars and cents.
function formatMoney(int $cents): string
{
    return '$' . number_format($cents / 100, 2);
}
