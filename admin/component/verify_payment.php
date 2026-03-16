<?php
header('Content-Type: application/json');

require_once 'config.php';

$paymentId = $_POST['payment_id'] ?? '';
$orderId = $_POST['order_id'] ?? '';
$signature = $_POST['signature'] ?? '';
$secret = RAZORPAY_KEY_SECRET;

if (empty($paymentId) || empty($orderId) || empty($signature)) {
    echo json_encode(['success' => false, 'error' => 'Missing parameters']);
    exit;
}

$generatedSignature = hash_hmac('sha256', $orderId . '|' . $paymentId, $secret);

if (hash_equals($generatedSignature, $signature)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid signature']);
}
?>