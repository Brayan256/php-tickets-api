<?php

function jwt_encode($payload, $secret) {
    $header = ['alg' => 'HS256', 'typ' => 'JWT'];
    $header = base64_encode(json_encode($header));
    $payload = base64_encode(json_encode($payload));

    $signature = hash_hmac('sha256', "$header.$payload", $secret, true);
    $signature = base64_encode($signature);

    return "$header.$payload.$signature";
}

function jwt_decode($token, $secret) {
    $parts = explode('.', $token);

    if (count($parts) !== 3) return false;

    list($header, $payload, $signature) = $parts;

    $valid = base64_encode(hash_hmac('sha256', "$header.$payload", $secret, true));

    if (!hash_equals($valid, $signature)) return false;

    return json_decode(base64_decode($payload), true);
}
