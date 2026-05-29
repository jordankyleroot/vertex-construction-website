# PHP Contact Form Setup for cPanel

This guide will help you set up the PHP contact form to work with cPanel email.

## 📋 Prerequisites

- cPanel hosting account
- PHP enabled on your hosting
- Email account created in cPanel

## 🚀 Setup Instructions

### Step 1: Build Your Vue.js Application

First, build your Vue.js application:

```bash
npm run build
```

This will create a `dist` folder with your static files.

### Step 2: Upload Files to cPanel

1. **Log in to cPanel**
2. **Open File Manager**
3. **Navigate to `public_html`** (or your domain's root directory)
4. **Upload the following:**
   - All files from the `dist` folder
   - The `api` folder (containing `contact.php`)
   - The `.htaccess` file (for Vue Router)

### Step 3: Configure the PHP Contact Form

1. **Open `api/contact.php`** in File Manager
2. **Edit the file** and update the email address:

```php
// Find this line (around line 60):
$to_email = 'buildandsaveconstructioncompany@gmail.com';

// Change it to your cPanel email address:
$to_email = 'your-email@yourdomain.com';
```

**Important**: Use an email address that exists in your cPanel email accounts.

### Step 4: Set File Permissions

1. **Right-click on `api/contact.php`**
2. **Select "Change Permissions"**
3. **Set permissions to `644`** (or `755` if needed)
4. **Click "Change Permissions"**

### Step 5: Test the Contact Form

1. **Visit your website**
2. **Navigate to the Contact page**
3. **Fill out and submit the form**
4. **Check your email** for the submission

## 🔧 Configuration Options

### Option 1: Using cPanel Email Address

If you want to use a cPanel email address (recommended):

```php
$to_email = 'info@yourdomain.com'; // Your cPanel email
```

**To create a cPanel email:**
1. Go to **Email Accounts** in cPanel
2. Click **Create**
3. Enter email address and password
4. Click **Create**

### Option 2: Using External Email (Gmail, etc.)

If you want to use an external email like Gmail, you'll need to use PHPMailer instead of the basic `mail()` function. See the "Advanced Setup" section below.

## 📁 File Structure on Server

After uploading, your file structure should look like this:

```
public_html/
├── index.html
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── api/
│   ├── contact.php
│   ├── .htaccess
│   └── contact_log.txt (created automatically)
└── .htaccess
```

## 🔒 Security Considerations

1. **Email Validation**: The script validates email addresses to prevent spam
2. **Input Sanitization**: All inputs are sanitized to prevent injection attacks
3. **CORS Headers**: Configured for cross-origin requests
4. **Logging**: Form submissions are logged for debugging (optional)

## 🐛 Troubleshooting

### Issue: Form submits but no email received

**Solutions:**
1. **Check spam folder** - Emails might be marked as spam
2. **Verify email address** - Make sure the email exists in cPanel
3. **Check PHP mail() function** - Some hosts disable `mail()`
4. **Check error logs** - Look in `api/contact_log.txt` for errors
5. **Test with a simple PHP script** - Create a test file:

```php
<?php
$to = "your-email@yourdomain.com";
$subject = "Test";
$message = "This is a test";
$headers = "From: test@yourdomain.com";
mail($to, $subject, $message, $headers);
echo "Email sent!";
?>
```

### Issue: 404 Error on /api/contact.php

**Solutions:**
1. **Check file path** - Make sure `api/contact.php` exists
2. **Check .htaccess** - Make sure `.htaccess` allows PHP execution
3. **Check file permissions** - Should be `644` or `755`

### Issue: CORS Error

**Solutions:**
1. **Check CORS headers** - Already configured in `contact.php`
2. **Check .htaccess** - Make sure it's not blocking requests
3. **Test directly** - Try accessing `/api/contact.php` directly

### Issue: Email goes to spam

**Solutions:**
1. **Use cPanel email** - More reliable than external emails
2. **Set up SPF records** - In cPanel DNS settings
3. **Set up DKIM** - In cPanel Email settings
4. **Use proper From address** - Use your domain email

## 📧 Advanced Setup: Using PHPMailer

If `mail()` function doesn't work, you can use PHPMailer for more reliable email delivery:

### Step 1: Download PHPMailer

1. Download from: https://github.com/PHPMailer/PHPMailer
2. Extract to `api/PHPMailer/` folder

### Step 2: Update contact.php

Replace the mail sending section with PHPMailer code:

```php
require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host = 'localhost'; // cPanel mail server
    $mail->SMTPAuth = true;
    $mail->Username = 'your-email@yourdomain.com';
    $mail->Password = 'your-email-password';
    $mail->Port = 587;

    // Recipients
    $mail->setFrom($from_email, $name);
    $mail->addAddress($to_email);
    $mail->addReplyTo($reply_to, $name);

    // Content
    $mail->isHTML(true);
    $mail->Subject = $email_subject;
    $mail->Body = $email_body;
    $mail->AltBody = $email_body_text;

    $mail->send();
    
    echo json_encode([
        'success' => true,
        'message' => 'Thank you for your message! We will get back to you soon.'
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Sorry, there was an error sending your message.'
    ]);
}
```

## ✅ Testing Checklist

- [ ] Files uploaded to correct directory
- [ ] Email address configured in `contact.php`
- [ ] File permissions set correctly
- [ ] Form submits successfully
- [ ] Email received in inbox
- [ ] Email not in spam folder
- [ ] Reply-to address works correctly

## 📞 Support

If you encounter issues:
1. Check cPanel error logs
2. Check `api/contact_log.txt` for form submissions
3. Test with a simple PHP mail script
4. Contact your hosting provider for PHP mail() support

---

**Note**: Make sure to test the form after setup to ensure emails are being sent correctly!

