<?php
$path = __DIR__ . '/.env';
$raw = file_get_contents($path);
$raw = str_replace("MIDTRANS_IS_PRODUCTION=falseAPP_LOCALE=", "MIDTRANS_IS_PRODUCTION=false\nAPP_LOCALE=", $raw);
file_put_contents($path, $raw);
echo "done\n";
