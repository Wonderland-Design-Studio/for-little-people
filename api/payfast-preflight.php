<?php
// For Little People - Live PayFast Preflight Endpoint Validator
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

if (!function_exists('curl_init')) {
    echo json_encode(['ok' => true, 'passthrough' => true]);
    exit;
}

$rawBody = file_get_contents('php://input');
$payload = json_decode($rawBody, true);
$fields = isset($payload['fields']) && is_array($payload['fields']) ? $payload['fields'] : [];

function checkPayfastLiveEndpoint($url, $formFields) {
    $encoded = http_build_query($formFields);
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $encoded,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
    ]);
    $resp = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    curl_close($ch);

    if ($status === 302 || $status === 301) {
        return ['ok' => true, 'status' => $status, 'errors' => []];
    }

    $body = substr((string)$resp, (int)$headerSize);
    $errors = [];
    if (preg_match_all('/<span class=["\']err-msg["\']>([\s\S]*?)<\/span>/i', $body, $m)) {
        foreach ($m[1] as $msg) {
            $errors[] = trim(strip_tags($msg));
        }
    }
    if (preg_match_all('/<div class=["\']error-block__message["\']>([\s\S]*?)<\/div>/i', $body, $m2)) {
        foreach ($m2[1] as $msg) {
            $errors[] = trim(preg_replace('/\s+/', ' ', strip_tags($msg)));
        }
    }
    return ['ok' => false, 'status' => $status, 'errors' => array_values(array_filter($errors))];
}

$liveUrl = 'https://www.payfast.co.za/eng/process';
$attempt = checkPayfastLiveEndpoint($liveUrl, $fields);

if ($attempt['ok']) {
    echo json_encode([
        'ok' => true,
        'actionUrl' => $liveUrl,
        'mode' => 'LIVE',
        'omitSignature' => false
    ]);
    exit;
}

echo json_encode([
    'ok' => false,
    'liveErrors' => $attempt['errors'],
    'errorSummary' => !empty($attempt['errors']) ? ('Live PayFast: ' . implode('; ', $attempt['errors'])) : 'Unable to reach PayFast Live gateway'
]);
