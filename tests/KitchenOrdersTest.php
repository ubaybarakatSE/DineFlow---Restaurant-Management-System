<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/KitchenOrders.php';

class KitchenOrdersTest extends TestCase
{
    public function testSampleOrdersAreReturned(): void
    {
        $orders = KitchenOrders::getSampleOrders();

        $this->assertCount(2, $orders);
        $this->assertEquals(101, $orders[0]['order_number']);
    }

    public function testOrdersContainItemsAndQuantities(): void
    {
        $orders = KitchenOrders::getSampleOrders();

        $this->assertEquals('Chicken Burger', $orders[0]['items'][0]['name']);
        $this->assertEquals(2, $orders[0]['items'][0]['quantity']);
    }

    public function testOrdersAreDisplayedCorrectly(): void
    {
        $orders = KitchenOrders::getSampleOrders();
        $html = KitchenOrders::render($orders);

        $this->assertStringContainsString('Order #101', $html);
        $this->assertStringContainsString('Chicken Burger', $html);
        $this->assertStringContainsString('Quantity: 2', $html);
    }

    public function testUnsafeHtmlIsEscaped(): void
    {
        $orders = [
            [
                'order_number' => 103,
                'items' => [
                    [
                        'name' => '<script>alert(1)</script>',
                        'quantity' => 1
                    ]
                ]
            ]
        ];

        $html = KitchenOrders::render($orders);

        $this->assertStringNotContainsString('<script>', $html);
    }
}