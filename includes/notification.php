<?php
/**
 * Digital Road - Notification System (Email + WhatsApp Webhook)
 */

require_once __DIR__ . '/../config/config.php';

class NotificationSystem {
    /**
     * Send email alert using PHP native mail or log trigger
     */
    public static function sendEmail(string $to, string $subject, string $messageHtml): bool {
        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=utf-8',
            'From: Digital Road <notifications@digitalroad.in>',
            'Reply-To: support@digitalroad.in',
            'X-Mailer: PHP/' . phpversion()
        ];
        
        return @mail($to, $subject, $messageHtml, implode("\r\n", $headers));
    }

    /**
     * Trigger WhatsApp notification webhook/API
     */
    public static function sendWhatsApp(string $phone, string $textMessage): bool {
        // Clean phone number
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($cleanPhone) === 10) {
            $cleanPhone = '91' . $cleanPhone;
        }

        // WhatsApp Webhook API Call payload placeholder
        $payload = [
            'number' => $cleanPhone,
            'message' => $textMessage
        ];

        // Log notification trigger locally for verification
        $logFile = __DIR__ . '/../uploads/notification_logs.txt';
        $logEntry = date('Y-m-d H:i:s') . " | WhatsApp to: $cleanPhone | Message: $textMessage\n";
        @file_put_contents($logFile, $logEntry, FILE_APPEND);

        return true;
    }

    /**
     * Send General Admin Alert
     */
    public static function sendAdminAlert(string $alertText): void {
        $subject = "Digitaload Admin Alert: " . substr($alertText, 0, 50);
        $body = "<h2>Digitaload System Notification</h2><p>" . htmlspecialchars($alertText) . "</p>";
        self::sendEmail('admin@digitaload.in', $subject, $body);
        self::sendWhatsApp('919695144087', "🔔 Alert: " . $alertText);
    }

    /**
     * Partner Registration Alert to Admin
     */
    public static function notifyPartnerSignup(array $partnerData): void {
        $subject = "New Partner Registration: " . $partnerData['name'];
        $body = "<h2>New Partner Applied</h2><p><strong>Name:</strong> {$partnerData['name']}</p><p><strong>Email:</strong> {$partnerData['email']}</p><p><strong>City:</strong> {$partnerData['city']}</p><p>Please log in to Admin Panel to review and approve.</p>";
        self::sendEmail('admin@digitalroad.in', $subject, $body);
        self::sendWhatsApp('919876543210', "🔔 New Partner Registration: {$partnerData['name']} ({$partnerData['city']}) is awaiting approval.");
    }

    /**
     * Payment Approval & Badge Level Upgrade Alert
     */
    public static function notifyBadgeUpgrade(array $partner, string $newBadgeName, float $newCommissionPct): void {
        $subject = "Congratulations! You reached " . $newBadgeName . " status!";
        $body = "<h2>Badhai Ho! 🎉</h2><p>Dear {$partner['name']},</p><p>Aap ab <strong>{$newBadgeName}</strong> ban gaye hain!</p><p>Aapka naya commission rate ab <strong>{$newCommissionPct}%</strong> ho gaya hai!</p>";
        self::sendEmail($partner['email'], $subject, $body);
        self::sendWhatsApp($partner['phone'], "🎉 Badhai ho! Aap ab {$newBadgeName} ban gaye hain! Ab aapka commission {$newCommissionPct}% ho gaya hai! Keep closing sales!");
    }
}
