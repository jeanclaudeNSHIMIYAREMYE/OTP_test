<?php
require_once 'OTPManager.php';

$data = json_decode(file_get_contents("php://input"), true);

$userId = (int) $data['user_id'];
$otp    = trim($data['otp']);

$otpManager = new OTPManager();

if ($otpManager->validateOTP($userId, $otp)) {
    $response = ['success' => true, 'message' => 'OTP valide ✔'];
} else {
    $response = ['success' => false, 'message' => 'OTP invalide ou expiré ❌'];
}

header('Content-Type: application/json');
echo json_encode($response);
