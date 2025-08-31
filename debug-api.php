<?php
// Debug script to test ChatGPT API functionality
require_once 'config/chatgpt_api.php';

echo "<h1>ChatGPT API Debug Test</h1>";

// Test 1: Basic API connection
echo "<h2>Test 1: Basic API Connection</h2>";
try {
    $response = $chatgpt_api->generateChatbotResponse("Hello, how are you?", null);
    echo "<pre>";
    print_r($response);
    echo "</pre>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

echo "<hr>";

// Test 2: IELTS Questions Generation
echo "<h2>Test 2: IELTS Questions Generation</h2>";
try {
    $response = $chatgpt_api->generateIELTSQuestions("reading", "easy", 2);
    echo "<pre>";
    print_r($response);
    echo "</pre>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

echo "<hr>";

// Test 3: Answer Checking
echo "<h2>Test 3: Answer Checking</h2>";
try {
    $response = $chatgpt_api->checkIELTSAnswer("What is IELTS?", "International English Language Testing System", "International English Language Testing System", "IELTS is an English language test");
    echo "<pre>";
    print_r($response);
    echo "</pre>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

echo "<hr>";

// Test 4: Direct cURL test
echo "<h2>Test 4: Direct cURL Test</h2>";
$api_key = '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';
$api_url = 'https://api.openai.com/v1/chat/completions';

$headers = [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $api_key
];

$data = [
    'model' => 'gpt-3.5-turbo',
    'messages' => [
        [
            'role' => 'system',
            'content' => 'You are a helpful assistant. Respond briefly.'
        ],
        [
            'role' => 'user',
            'content' => 'Say hello in one word.'
        ]
    ],
    'max_tokens' => 50,
    'temperature' => 0.7
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Code: " . $http_code . "<br>";
echo "cURL Error: " . ($error ?: 'None') . "<br>";
echo "Response: <pre>" . htmlspecialchars($response) . "</pre>";

if ($response) {
    $response_data = json_decode($response, true);
    if ($response_data) {
        echo "Parsed Response: <pre>";
        print_r($response_data);
        echo "</pre>";
    }
}
?>
