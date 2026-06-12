<?php

namespace App\Services;

use App\Config\Database;
use PDO;

class OtpService {
    public static function generateOtp(int $userId): string {
        $codigo = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiraEm = date('Y-m-d H:i:s', strtotime('+' . ($_ENV['OTP_EXPIRA_MINUTOS'] ?? 10) . ' minutes'));

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE usuarios SET otp_codigo = ?, otp_expira_em = ?, otp_verificado = FALSE WHERE id = ?");
        $stmt->execute([$codigo, $expiraEm, $userId]);

        return $codigo;
    }

    public static function verifyOtp(int $userId, string $codigo): bool {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE id = ? AND otp_codigo = ? AND otp_expira_em > NOW() AND ativo = TRUE");
        $stmt->execute([$userId, $codigo]);
        
        if ($stmt->fetch()) {
            $update = $pdo->prepare("UPDATE usuarios SET otp_verificado = TRUE, otp_codigo = NULL, otp_expira_em = NULL WHERE id = ?");
            $update->execute([$userId]);
            return true;
        }

        return false;
    }

    public static function sendOtpEmail(string $email, string $codigo): bool {
        $subject = "Seu código de verificação - BolãoDaCopa";
        $body = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;'>
                <h2 style='color: #00C853;'>⚽ BolãoDaCopa</h2>
                <p>Olá!</p>
                <p>Seu código de verificação é:</p>
                <div style='background: #f4f4f4; padding: 15px; font-size: 24px; font-weight: bold; text-align: center; letter-spacing: 5px; border-radius: 4px; color: #0D1B2A;'>
                    $codigo
                </div>
                <p>Este código expira em " . ($_ENV['OTP_EXPIRA_MINUTOS'] ?? 10) . " minutos.</p>
                <p>Se você não solicitou este código, ignore este e-mail.</p>
                <hr style='border: 0; border-top: 1px solid #eee; margin: 20px 0;'>
                <p style='font-size: 12px; color: #888;'>BolãoDaCopa - A emoção da Copa começa aqui.</p>
            </div>
        ";

        return EmailService::send($email, $subject, $body);
    }
}
