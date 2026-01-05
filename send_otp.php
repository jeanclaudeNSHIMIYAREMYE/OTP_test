<?php
require_once 'OTPManager.php';

$data = json_decode(file_get_contents("php://input"), true);

$userId = (int) $data['user_id'];
$phone  = trim($data['phone']);

$otpManager = new OTPManager();
$response = $otpManager->generateAndSendOTP($userId, $phone);

header('Content-Type: application/json');
echo json_encode($response);
