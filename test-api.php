<?php
// Test file for ChatGPT API integration
session_start();
require_once 'config/chatgpt_api.php';

echo "<h1>ChatGPT API Test</h1>";

// Test 1: Generate IELTS questions
echo "<h2>Test 1: Generate IELTS Questions</h2>";
$response = $chatgpt_api->generateIELTSQuestions('reading', 'medium', 2);
echo "<pre>";
print_r($response);
echo "</pre>";

// Test 2: Check answer
echo "<h2>Test 2: Check Answer</h2>";
$response = $chatgpt_api->checkIELTSAnswer(
    'What is the main purpose of academic reading?',
    'To understand and analyze information',
    'B',
    'Academic reading is primarily about understanding and analyzing information.'
);
echo "<pre>";
print_r($response);
echo "</pre>";

// Test 3: Generate chatbot response
echo "<h2>Test 3: Generate Chatbot Response</h2>";
$response = $chatgpt_api->generateChatbotResponse('What CGPA do I need for scholarships?');
echo "<pre>";
print_r($response);
echo "</pre>";
?>
