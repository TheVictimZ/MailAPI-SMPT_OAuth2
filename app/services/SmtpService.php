<?php
/**
 * SMTP Service - Generic SMTP email sending
 */

namespace App\Services;

class SmtpService
{
    /**
     * Send email via SMTP
     */
    public function send(array $options, array $credentials): array
    {
        // Use PHPMailer if available, otherwise fallback to mail()
        if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            return $this->sendWithPHPMailer($options, $credentials);
        }
        
        return $this->sendWithMail($options);
    }

    /**
     * Send with PHPMailer
     */
    private function sendWithPHPMailer(array $options, array $credentials): array
    {
        try {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            
            // SMTP configuration
            $mail->isSMTP();
            $mail->Host = $credentials['host'] ?? MAIL_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = $credentials['username'] ?? '';
            $mail->Password = $credentials['password'] ?? '';
            $mail->SMTPSecure = $credentials['encryption'] ?? MAIL_ENCRYPTION;
            $mail->Port = $credentials['port'] ?? MAIL_PORT;
            
            // Sender
            $mail->setFrom($options['from'], $options['from_name'] ?? '');
            
            // Recipient
            $mail->addAddress($options['to'], $options['to_name'] ?? '');
            
            // Content
            $mail->isHTML($options['html'] ?? true);
            $mail->Subject = $options['subject'];
            $mail->Body = $options['body'];
            
            // Plain text version
            if ($options['html'] ?? true) {
                $mail->AltBody = strip_tags($options['body']);
            }
            
            $mail->send();
            
            return [
                'success' => true,
                'message_id' => $mail->getLastMessageID(),
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Send with PHP mail()
     */
    private function sendWithMail(array $options): array
    {
        $to = $options['to'];
        $subject = $options['subject'];
        $message = $options['body'];
        
        $headers = [];
        $headers[] = 'MIME-Version: 1.0';
        
        if ($options['html'] ?? true) {
            $headers[] = 'Content-type: text/html; charset=utf-8';
        } else {
            $headers[] = 'Content-type: text/plain; charset=utf-8';
        }
        
        $headers[] = 'From: ' . ($options['from_name'] ?? '') . ' <' . $options['from'] . '>';
        
        $success = mail($to, $subject, $message, implode("\r\n", $headers));
        
        if ($success) {
            return [
                'success' => true,
                'message_id' => uniqid('mail_'),
            ];
        }
        
        return [
            'success' => false,
            'error' => 'Failed to send email via mail()',
        ];
    }
}
