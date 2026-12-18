<?php

class KitchenOrders
{
    public static function getSampleOrders(): array
    {
        return [
            [
                'order_number' => 101,
                'items' => [
                    ['name' => 'Chicken Burger', 'quantity' => 2],
                    ['name' => 'Fries', 'quantity' => 1]
                ]
            ],
            [
                'order_number' => 102,
                'items' => [
                    ['name' => 'Pizza', 'quantity' => 1],
                    ['name' => 'Cola', 'quantity' => 2]
                ]
            ]
        ];
    }

    public static function render(array $orders): string
    {
        $html = '<h1>Kitchen Orders</h1>';

        foreach ($orders as $order) {
            $number = htmlspecialchars(
                (string) $order['order_number'],
                ENT_QUOTES,
                'UTF-8'
            );

            $html .= '<section>';
            $html .= '<h2>Order #' . $number . '</h2>';
            $html .= '<ul>';

            foreach ($order['items'] as $item) {
                $name = htmlspecialchars(
                    $item['name'],
                    ENT_QUOTES,
                    'UTF-8'
                );

                $quantity = (int) $item['quantity'];

                $html .= '<li>' . $name;
                $html .= ' - Quantity: ' . $quantity . '</li>';
            }

            $html .= '</ul>';
            $html .= '</section>';
        }

        return $html;
    }
}