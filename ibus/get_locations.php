<?php
header('Content-Type: application/json');

$type = $_GET['type'] ?? '';
$parent_code = $_GET['parent_code'] ?? '';

$base_url = 'https://psgc.gitlab.io/api';

$data = [];

try {
    if ($type === 'region') {
        $url = $base_url . '/regions/';
    } elseif ($type === 'province') {
        $url = $base_url . '/regions/' . urlencode($parent_code) . '/provinces/';
    } elseif ($type === 'city') {
        $url = $base_url . '/provinces/' . urlencode($parent_code) . '/cities-municipalities/';
    } elseif ($type === 'barangay') {
        $url = $base_url . '/cities-municipalities/' . urlencode($parent_code) . '/barangays/';
    } else {
        echo json_encode(['error' => 'Invalid type']);
        exit;
    }

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code !== 200 || $response === false) {
        echo json_encode(['error' => 'Failed to fetch data from PSGC API (HTTP ' . $http_code . ')']);
        exit;
    }

    $data = json_decode($response, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        echo json_encode(['error' => 'Invalid JSON response from PSGC API: ' . json_last_error_msg()]);
        exit;
    }

    if (!is_array($data)) {
        echo json_encode(['error' => 'Unexpected API response format']);
        exit;
    }

    $formatted_data = array_map(function($item) {
        return [
            'name' => $item['name'],
            'code' => $item['code']
        ];
    }, $data);

    echo json_encode($formatted_data);
} catch (Exception $e) {
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
}
?>