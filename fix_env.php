<?php
$path = __DIR__ . '/.env';
$raw = file_get_contents($path);
$raw = str_replace("APP_NAME=LaravelAPP_ENV=", "APP_NAME=Laravel\nAPP_ENV=", $raw);
$raw = str_replace("localAPP_KEY=", "local\nAPP_KEY=", $raw);
$raw = str_replace("juKxup5mMAlj6GzDz55X7t82cJuWPzVagek99Q25nNA=APP_DEBUG=", "juKxup5mMAlj6GzDz55X7t82cJuWPzVagek99Q25nNA=\nAPP_DEBUG=", $raw);
$raw = str_replace("trueAPP_URL=", "true\nAPP_URL=", $raw);
$raw = str_replace("localhost:8000MIDTRANS_SERVER_KEY=", "localhost:8000\nMIDTRANS_SERVER_KEY=", $raw);
file_put_contents($path, $raw);
echo "done\n";
