<?php

require_once __DIR__ . '/../src/KitchenOrders.php';

function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException("Test failed: " . $message);
    }
}

$orders = KitchenOrders::getSampleOrders();

check(count($orders) === 2, "Two sample orders should exist.");

check(
    $orders[0]['order_number'] === 101,
    "First order number should be 101."
);

$html = KitchenOrders::render($orders);

check(
    str_contains($html, 'Kitchen Orders'),
    "Kitchen screen title should appear."
);

check(
    str_contains($html, 'Chicken Burger'),
    "Order items should appear."
);

check(
    str_contains($html, 'Quantity: 2'),
    "Item quantities should appear."
);

$testOrder = [
    [
        'order_number' => 103,
        'items' => [
            ['name' => '<script>alert(1)</script>', 'quantity' => 1]
        ]
    ]
];

$safeHtml = KitchenOrders::render($testOrder);

check(
    !str_contains($safeHtml, '<script>'),
    "HTML should be escaped."
);

echo "All KitchenOrders tests passed.\n";