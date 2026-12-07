<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$serverKey = config('midtrans.server_key');
$snapUrl = config('midtrans.snap_url');
var_export(['server_key'=>substr((string)$serverKey,0,12).'...', 'snap_url'=>$snapUrl]);
echo "\n";

$response = Illuminate\Support\Facades\Http::withBasicAuth($serverKey, '')
    ->acceptJson()
    ->post($snapUrl, [
        'transaction_details' => [
            'order_id' => 'TEST-' . time(),
            'gross_amount' => 1000,
        ],
        'item_details' => [[
            'id' => '1',
            'price' => 1000,
            'quantity' => 1,
            'name' => 'Test',
        ]],
        'customer_details' => [
            'first_name' => 'Test',
            'email' => 'test@example.com',
        ],
    ]);

var_export(['status'=>$response->status()]);
echo "\n";
echo $response->body();
echo "\n";
