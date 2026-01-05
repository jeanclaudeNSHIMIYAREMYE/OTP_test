<?php
require_once 'Database.php';

date_default_timezone_set('Africa/Bujumbura'); // ⚠️ Ajuster au fuseau local

class OTPManager {

    private PDO $db;
    private int $otpLength = 6;
    private int $expiryMinutes = 5;

    public function __construct() {
        $this->db = Database::connect();
    }

    /* ============================
       1. Vérifier utilisateur (ID)
    ============================ */
    public function userExists(int $userId): bool {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        return $stmt->rowCount() > 0;
    }

    /* ============================
       2. Vérifier numéro téléphone
    ============================ */
    public function isValidPhone(string $phone): bool {
        return preg_match('/^\+?[0-9]{8,15}$/', $phone);
    }

    /* ============================
       3. Générer OTP
    ============================ */
    public function generateOTP(): string {
        return str_pad(random_int(0, pow(10, $this->otpLength) - 1), $this->otpLength, '0', STR_PAD_LEFT);
    }

    /* ============================
       4. Envoyer SMS (Mock API)
    ============================ */
    public function sendSMS(string $phone, string $message): bool {
        // 🔁 Remplacer par une vraie API SMS (Twilio, MTN, Orange, etc.)
        file_put_contents('sms_log.txt', "$phone | $message\n", FILE_APPEND);
        return true;
    }

    /* ============================
       5. Sauvegarder OTP en DB
    ============================ */
    public function saveOTP(int $userId, string $phone, string $otp): bool {
        $expiresAt = date('Y-m-d H:i:s', strtotime("+{$this->expiryMinutes} minutes"));
        $message = "Votre code OTP est : $otp";

        $stmt = $this->db->prepare(
            "INSERT INTO otps (user_id, phone, otp_code, message, expires_at)
             VALUES (?, ?, ?, ?, ?)"
        );

        return $stmt->execute([$userId, $phone, $otp, $message, $expiresAt]);
    }

    /* ============================
       6. Générer + Envoyer OTP
    ============================ */
    public function generateAndSendOTP(int $userId, string $phone): array {

        if (!$this->userExists($userId)) {
            return ['success' => false, 'message' => 'Utilisateur introuvable'];
        }

        if (!$this->isValidPhone($phone)) {
            return ['success' => false, 'message' => 'Numéro invalide'];
        }

        $otp = $this->generateOTP();
        $sms = "Votre code de vérification est : $otp";

        if ($this->sendSMS($phone, $sms)) {
            $this->saveOTP($userId, $phone, $otp);

            return [
                'success' => true,
                'message' => 'OTP envoyé',
                'expires_in' => $this->expiryMinutes * 60 // secondes pour frontend
            ];
        }

        return ['success' => false, 'message' => 'Échec envoi SMS'];
    }

    /* ============================
       7. Valider OTP
    ============================ */
    public function validateOTP(int $userId, string $otp): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM otps
             WHERE user_id = ? AND otp_code = ? AND is_used = 0
             ORDER BY id DESC LIMIT 1"
        );

        $stmt->execute([$userId, $otp]);
        $record = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$record) {
            return ['success' => false, 'reason' => 'invalid']; // OTP incorrect ou déjà utilisé
        }

        $expiresAt = strtotime($record['expires_at']);
        $now = time();

        if ($expiresAt < $now) {
            return ['success' => false, 'reason' => 'expired']; // OTP expiré
        }

        // Marquer OTP comme utilisé
        $this->db->prepare("UPDATE otps SET is_used = 1 WHERE id = ?")
                 ->execute([$record['id']]);

        return ['success' => true];
    }
}
