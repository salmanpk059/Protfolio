<?php
// PHPMailer Configuration
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendContactEmail($name, $email, $message) {
    // Load PHPMailer
    require '../vendor/phpmailer/phpmailer/src/Exception.php';
    require '../vendor/phpmailer/phpmailer/src/PHPMailer.php';
    require '../vendor/phpmailer/phpmailer/src/SMTP.php';
    
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'salmanpk059@gmail.com';
        $mail->Password   = 'qppeobzwiszbgolc';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->SMTPDebug  = 0; // Set to 2 for debugging
        
        // Recipients
        $mail->setFrom('salmanpk059@gmail.com', 'Portfolio Contact Form');
        $mail->addAddress('salmanpk059@gmail.com', 'Muhammad Salman');
        $mail->addReplyTo($email, $name);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = 'New Contact Form Message from ' . $name;
        $mail->Body    = "
            <html>
            <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
                <div style='max-width: 600px; margin: 0 auto; padding: 20px; background-color: #f4f4f4;'>
                    <h2 style='color: #00d4ff; border-bottom: 3px solid #00d4ff; padding-bottom: 10px;'>New Contact Form Message</h2>
                    
                    <div style='background: white; padding: 20px; border-radius: 10px; margin-top: 20px;'>
                        <p><strong style='color: #00d4ff;'>Name:</strong><br>{$name}</p>
                        <p><strong style='color: #00d4ff;'>Email:</strong><br>{$email}</p>
                        <p><strong style='color: #00d4ff;'>Message:</strong><br>" . nl2br($message) . "</p>
                    </div>
                    
                    <p style='margin-top: 20px; font-size: 12px; color: #888;'>
                        This message was sent from your portfolio contact form.
                    </p>
                </div>
            </body>
            </html>
        ";
        
        $mail->AltBody = "New Contact Form Message\n\nName: {$name}\nEmail: {$email}\n\nMessage:\n{$message}";
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        return "Error: {$mail->ErrorInfo}";
    }
}
?>
