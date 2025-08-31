<?php
// Simple test for ChatGPT API
$api_key = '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';

echo "<h1>Simple ChatGPT API Test</h1>";

// Test 1: Check if cURL is available
echo "<h2>Test 1: cURL Availability</h2>";
if (function_exists('curl_init')) {
    echo "✅ cURL is available<br>";
} else {
    echo "❌ cURL is not available<br>";
    exit;
}

// Test 2: Simple API call
echo "<h2>Test 2: Simple API Call</h2>";
$url = 'https://api.openai.com/v1/chat/completions';

$data = [
    'model' => 'gpt-3.5-turbo',
    'messages' => [
        ['role' => 'user', 'content' => 'Say "Hello World" only']
    ],
    'max_tokens' => 10
];

$headers = [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $api_key
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

echo "Making API request...<br>";
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Code: " . $http_code . "<br>";
echo "cURL Error: " . ($error ?: 'None') . "<br>";

if ($response) {
    echo "Raw Response: <pre>" . htmlspecialchars($response) . "</pre>";
    
    $response_data = json_decode($response, true);
    if ($response_data) {
        echo "Parsed Response: <pre>";
        print_r($response_data);
        echo "</pre>";
        
        if (isset($response_data['choices'][0]['message']['content'])) {
            echo "✅ API Response: " . htmlspecialchars($response_data['choices'][0]['message']['content']) . "<br>";
        } else {
            echo "❌ No content in response<br>";
        }
    } else {
        echo "❌ Failed to parse JSON response<br>";
    }
} else {
    echo "❌ No response received<br>";
}

// Test 3: Check API key format
echo "<h2>Test 3: API Key Analysis</h2>";
echo "API Key length: " . strlen($api_key) . " characters<br>";
echo "API Key starts with: " . substr($api_key, 0, 10) . "...<br>";
echo "API Key ends with: ..." . substr($api_key, -10) . "<br>";

if (strpos($api_key, 'sk-proj-') === 0) {
    echo "✅ API Key format looks correct (starts with sk-proj-)<br>";
} else {
    echo "❌ API Key format may be incorrect<br>";
}
?>
