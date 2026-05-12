<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$products = App\Models\Product::all();
echo "Total Products: " . $products->count() . "\n";
foreach($products as $p) {
    echo "- " . $p->name . " (Category: " . $p->category . ")\n";
}
