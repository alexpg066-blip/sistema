<?php

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$columns = Illuminate\Support\Facades\DB::select('SHOW COLUMNS FROM empleados');
foreach ($columns as $column) {
    if ($column->Field === 'Role') {
        echo 'Role default: ' . var_export($column->Default, true) . PHP_EOL;
    }
}
