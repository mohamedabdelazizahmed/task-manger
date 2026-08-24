<?php

function runCurl($method, $url, $data = [], $token = null) {
    echo "=====================================\n";
    echo "$method $url\n";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'http://localhost/api' . $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

    $headers = ['Accept: application/json'];

    if (!empty($data)) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        $headers[] = 'Content-Type: application/json';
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
    echo "Response Body: $body\n\n";
    
    curl_close($ch);
    return json_decode($body, true);
}

// 0. Login
$login = runCurl('POST', '/login', ['email' => 'test@example.com', 'password' => 'password']);
$token = $login['data']['token'];

// 1. POST (Create)
$new = runCurl('POST', '/projects', ['name' => 'New Project', 'description' => 'Desc', 'status' => 'active'], $token);
$pid = $new['data']['id'];

// 2. PUT (Update)
runCurl('PUT', '/projects/' . $pid, ['name' => 'Updated Name'], $token);

// 3. DELETE
runCurl('DELETE', '/projects/' . $pid, [], $token);

// 4. Verify DELETE
runCurl('GET', '/projects/' . $pid, [], $token);
