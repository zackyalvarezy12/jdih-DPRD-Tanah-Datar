<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\\Contracts\\Http\\Kernel');
$request = Illuminate\Http\Request::capture();
$kernel->handle($request);

foreach (App\Models\Agenda::published()->orderBy('start_datetime')->get() as $agenda) {
    echo $agenda->id . ' | ' . $agenda->title . ' | ' . $agenda->start_datetime . ' | status=' . $agenda->status . PHP_EOL;
}
