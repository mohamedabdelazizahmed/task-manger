<?php

function runCurl($method, $url, $data = [], $token = null) {
    echo "=====================================\n";
    echo "$method $url\n";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'http://localhost' . $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true);

    $headers = [
        'Accept: application/json',
    ];

    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        if (!empty($data)) {
            $jsonData = json_encode($data);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
            $headers[] = 'Content-Type: application/json';
        }
    }

    if ($token) {
        $headers[] = 'Authorization: Bearer ' . $token;
    }

    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $response = curl_exec($ch);
    $header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $body = substr($response, $header_size);

    echo "Status Code: $http_code\n";
    echo "Response Body: \n";
    echo json_encode(json_decode($body), JSON_PRETTY_PRINT) . "\n\n";
    
    curl_close($ch);
    return json_decode($body, true);
}

// 1. POST /api/register with valid data
$res1 = runCurl('POST', '/api/register', [
    'name' => 'Alice Valid',
    'email' => 'alice@example.com',
    'password' => 'password123',
    'password_confirmation' => 'password123'
]);

// 2. POST /api/register with duplicate email
$res2 = runCurl('POST', '/api/register', [
    'name' => 'Alice Dupe',
    'email' => 'alice@example.com',
    'password' => 'password123',
    'password_confirmation' => 'password123'
]);

// 3. POST /api/login with test@example.com/password (seeded user)
$res3 = runCurl('POST', '/api/login', [
    'email' => 'test@example.com',
    'password' => 'password'
]);
$token = $res3['data']['token'] ?? null;

// 4. POST /api/login with wrong password
$res4 = runCurl('POST', '/api/login', [
    'email' => 'test@example.com',
    'password' => 'wrongpassword'
]);

// 5. POST /api/logout with valid token
$res5 = runCurl('POST', '/api/logout', [], $token);

// 6. GET any protected-sounding route without a token
$res6 = runCurl('POST', '/api/logout');

