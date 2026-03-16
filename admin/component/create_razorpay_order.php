<?php
// Razorpay API integration - Server-side order creation
// This file creates an order with Razorpay API and returns the order ID

header('Content-Type: application/json');

require_once 'config.php';

// Get Razorpay API keys from config
$razorpay_key_secret = RAZORPAY_KEY_SECRET;

$amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;

if ($amount <= 0) {
    echo json_encode(['error' => 'Invalid amount']);
    exit;
}

// Amount in paise (multiply by 100)
$amount_paise = (int)($amount * 100);

// Create order with Razorpay API
$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, "https://api.razorpay.com/v1/orders");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_USERPWD, $razorpay_key_secret . ":");
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'amount' => $amount_paise,
    'currency' => 'INR',
    'payment_capture' => 1
]));

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($http_code === 200) {
    $response_data = json_decode($response, true);
    echo json_encode([
        'id' => $response_data['id'],
        'amount' => $response_data['amount'],
        'currency' => $response_data['currency']
    ]);
} else {
    // Log the error for debugging
    error_log("Razorpay order creation failed. HTTP Code: $http_code, Response: $response, cURL Error: $error, Key ID: " . RAZORPAY_KEY_ID . ", Secret: " . substr(RAZORPAY_KEY_SECRET, 0, 10) . "...");
    echo json_encode(['error' => 'Failed to create order. Check server logs for details.', 'http_code' => $http_code, 'curl_error' => $error]);
}
?>

