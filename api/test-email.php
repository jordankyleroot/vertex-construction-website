<?php
/**
 * Test Email Script for cPanel
 * Use this to test if PHP mail() function works on your server
 * 
 * Instructions:
 * 1. Update $to_email with your email address
 * 2. Upload this file to your server
 * 3. Access it via browser: yourdomain.com/api/test-email.php
 * 4. Check your email inbox
 */

// Configuration - Change this to your email
$to_email = 'buildandsaveconstructioncompany@gmail.com'; // Your email address
$from_email = 'test@yourdomain.com'; // Use your domain email
$subject = 'Test Email from Contact Form';
$message = 'This is a test email to verify that PHP mail() function is working correctly on your server.';

// Email headers
$headers = [];
$headers[] = "MIME-Version: 1.0";
$headers[] = "Content-Type: text/html; charset=UTF-8";
$headers[] = "From: Test <{$from_email}>";
$headers[] = "X-Mailer: PHP/" . phpversion();

$headers_string = implode("\r\n", $headers);

// Send test email
$mail_sent = mail($to_email, $subject, $message, $headers_string);

// Display result
?>
<!DOCTYPE html>
<html>
<head>
    <title>Email Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .success {
            color: #22c55e;
            background: #d1fae5;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .error {
            color: #ef4444;
            background: #fee2e2;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .info {
            background: #e0f2fe;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            color: #0369a1;
        }
        h1 {
            color: #333;
        }
        code {
            background: #f3f4f6;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📧 Email Test Results</h1>
        
        <?php if ($mail_sent): ?>
            <div class="success">
                <strong>✅ Success!</strong><br>
                The test email has been sent to <code><?php echo htmlspecialchars($to_email); ?></code>
            </div>
            <div class="info">
                <strong>📬 Next Steps:</strong><br>
                1. Check your email inbox<br>
                2. Check your spam/junk folder<br>
                3. If you received the email, your PHP mail() function is working!<br>
                4. If you didn't receive it, check the troubleshooting section below
            </div>
        <?php else: ?>
            <div class="error">
                <strong>❌ Failed!</strong><br>
                The email could not be sent. This might mean:
                <ul>
                    <li>PHP mail() function is disabled on your server</li>
                    <li>Email configuration is incorrect</li>
                    <li>Server restrictions are blocking emails</li>
                </ul>
            </div>
        <?php endif; ?>
        
        <div class="info">
            <strong>ℹ️ Server Information:</strong><br>
            PHP Version: <code><?php echo phpversion(); ?></code><br>
            Server: <code><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></code><br>
            To Email: <code><?php echo htmlspecialchars($to_email); ?></code>
        </div>
        
        <div class="info">
            <strong>🔧 Troubleshooting:</strong><br>
            <ul>
                <li>Make sure <code>$to_email</code> is set to a valid email address</li>
                <li>Check your cPanel email accounts - the email should exist</li>
                <li>Check spam/junk folder</li>
                <li>Contact your hosting provider if mail() function is disabled</li>
                <li>Consider using PHPMailer for more reliable email delivery (see PHP_SETUP.md)</li>
            </ul>
        </div>
        
        <p style="margin-top: 30px; color: #666; font-size: 12px;">
            <strong>Note:</strong> After testing, you can delete this file for security reasons.
        </p>
    </div>
</body>
</html>

