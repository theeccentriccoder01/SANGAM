<?php
$secret = 'local-dev-secret';
$results = [];

function post_json($url, $data, $secret) {
    $payload = json_encode($data);
    $headers = "Content-Type: application/json\r\nAccept: application/json\r\n";
    if ($secret) { $headers .= 'X-Internal-Secret: ' . $secret . "\r\n"; }
    $ctx = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => $headers,
            'content' => $payload,
            'timeout' => 3,
            'ignore_errors' => true,
        ]
    ]);
    $resp = @file_get_contents($url, false, $ctx);
    $status = null;
    $hdrs = isset($http_response_header) ? $http_response_header : [];
    if ($hdrs) {
        foreach ($hdrs as $h) {
            if (preg_match('/^HTTP\/\d+\.\d+\s+(\d+)/', $h, $m)) { $status = intval($m[1], 10); break; }
        }
    }
    if ($resp === false) { return [ 'error' => 'request_failed', 'status' => $status, 'headers' => $hdrs ]; }
    $json = json_decode($resp, true);
    return is_array($json) ? $json : [ 'error' => 'invalid_json', 'status' => $status, 'headers' => $hdrs, 'raw' => $resp ];
}

// Text service probes
$results['text_flag'] = post_json('http://127.0.0.1:5057/analyze', [ 'text' => 'hello sexy world' ], $secret);
$results['text_clean'] = post_json('http://127.0.0.1:5057/analyze', [ 'text' => 'hello wonderful world' ], $secret);

// Image service probe: 1x1 red pixel
$redPixelBase64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/xcAAgMBg6sZ0HgAAAAASUVORK5CYII='; // PNG 1x1 red
$results['image_red'] = post_json('http://127.0.0.1:5058/analyze', [ 'image_base64' => $redPixelBase64, 'mime' => 'image/png' ], $secret);

header('Content-Type: application/json');
echo json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
