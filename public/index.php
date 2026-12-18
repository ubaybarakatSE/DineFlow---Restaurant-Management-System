<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use DineFlow\Http\BillSplitController;
use DineFlow\Http\KitchenController;
use DineFlow\Repositories\SampleOrderRepository;
use DineFlow\Services\KitchenOrderService;

$page = $_GET['page'] ?? 'kitchen';

if ($page === 'split-bill') {
    (new BillSplitController())->index();
} elseif ($page === 'kitchen') {
    $repository = new SampleOrderRepository();
    $service = new KitchenOrderService($repository);
    (new KitchenController($service))->index();
} else {
    http_response_code(404);
    echo 'Page not found.';
}
