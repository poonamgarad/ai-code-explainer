<?php
header("Content-Type: application/json");
require 'config.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['code']) || empty($data['code'])) {
    echo json_encode(["error" => "Code is required"]);
    exit;
}

$codeSnippet = $data['code'];

$prompt = "Explain the following Python or JavaScript code in 2–4 clear sentences.
Only describe what is explicitly present in the code.
Do not assume extra functionality.

Code:
$codeSnippet";

$apiKey = getApiKey();

$ch = curl_init("https://openrouter.ai/api/v1/chat/completions");

$postData = [
    "model" => "mistralai/mistral-7b-instruct",
    "messages" => [
        ["role" => "system", "content" => "You are a helpful assistant that explains code clearly."],
        ["role" => "user", "content" => $prompt]
    ],
    "temperature" => 0.2
];

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer " . $apiKey,
    "HTTP-Referer: http://localhost",
    "X-Title: AI Code Explainer"
]);

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));

$response = curl_exec($ch);

if(curl_errno($ch)){
    echo json_encode(["curl_error" => curl_error($ch)]);
    exit;
}

curl_close($ch);

$result = json_decode($response, true);

echo json_encode([
    "explanation" => $result['choices'][0]['message']['content'] ?? "Error generating explanation"
]);
exit;

