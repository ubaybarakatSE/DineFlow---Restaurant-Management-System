<?php

require_once __DIR__ . '/../src/KitchenOrders.php';

$orders = KitchenOrders::getSampleOrders();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DineFlow - Kitchen Screen</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f4f4f4;
        }

        main {
            max-width: 800px;
            margin: auto;
        }

        section {
            background: white;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 6px;
        }

        h1, h2 {
            color: #333;
        }
    </style>
</head>
<body>

<main>
    <h1>DineFlow - Kitchen Screen</h1>
    <p>Sample customer orders for kitchen staff.</p>

    <?= KitchenOrders::render($orders) ?>
</main>

</body>
</html>