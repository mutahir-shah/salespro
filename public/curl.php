<?php

$curl = curl_init();

$payload = [
    'username' => 'Mineralguard',
    'password' => '@Excise123',
    'preferred_guard' => 'kpmms',
];

curl_setopt_array($curl, [
    CURLOPT_URL => 'https://kpmms-api.kpitb.online/api/auth/login',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($payload),

    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Accept: application/json',
    ],

    // Keep SSL verification enabled
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
]);

$response = curl_exec($curl);

$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
$errorNumber = curl_errno($curl);
$errorMessage = curl_error($curl);

curl_close($curl);

echo "<pre>";

echo "HTTP Status: " . $httpCode . PHP_EOL;
echo "cURL Error Number: " . $errorNumber . PHP_EOL;
echo "cURL Error: " . $errorMessage . PHP_EOL;

echo "\nAPI Response:\n";

echo $response ?: 'No response received';

echo "</pre>";