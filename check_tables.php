<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;

echo "Users: " . (Schema::hasTable('users') ? 'Yes' : 'No') . "\n";
echo "Products: " . (Schema::hasTable('products') ? 'Yes' : 'No') . "\n";
echo "Categories: " . (Schema::hasTable('categories') ? 'Yes' : 'No') . "\n";
