<?php
require_once 'OTPManager.php';

$otpManager = new OTPManager();

// Exemple utilisateur
$userId = 1;
$phone = '+25768503468';

// Générer & envoyer OTP
$response = $otpManager->generateAndSendOTP($userId, $phone);
print_r($response);

// Validation OTP (ex: formulaire)
$otpInput = '123456';

if ($otpManager->validateOTP($userId, $otpInput)) {
    echo "OTP valide";
} else {
    echo "OTP invalide ou expiré";
}
