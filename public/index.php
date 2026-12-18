<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use DineFlow\Http\KitchenController;
use DineFlow\Repositories\SampleOrderRepository;
use DineFlow\Services\KitchenOrderService;

$repository = new SampleOrderRepository();
$service = new KitchenOrderService($repository);
$controller = new KitchenController($service);

$controller->index();
