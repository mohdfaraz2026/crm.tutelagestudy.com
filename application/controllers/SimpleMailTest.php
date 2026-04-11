<?php
defined('BASEPATH') or exit('No direct script access allowed');

class SimpleMailTest extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        echo "<h2>Simple Email Test</h2>";
        
        // Test basic PHP mail
        $to = 'your-email@example.com'; // CHANGE THIS to your actual email
        $subject = 'Test from Tutelage CRM';
        $message = 'This is a simple test email to verify PHP mail is working.';
        $headers = 'From: webmaster@localhost' . "\r\n" .
                   'Reply-To: webmaster@localhost' . "\r\n" .
                   'X-Mailer: PHP/' . phpversion();
        
        echo "<p>Attempting to send email to: <strong>" . htmlspecialchars($to) . "</strong></p>";
        
        if (mail($to, $subject, $message, $headers)) {
            echo "<p style='color: green; font-size: 18px;'>✅ SUCCESS: Email sent!</p>";
            echo "<p>Check your email inbox (and spam folder).</p>";
        } else {
            echo "<p style='color: red; font-size: 18px;'>❌ FAILED: Email not sent</p>";
            echo "<p>PHP mail() function failed. This could be due to:</p>";
            echo "<ul>";
            echo "<li>No mail server configured on localhost</li>";
            echo "<li>SMTP not configured in php.ini</li>";
            echo "<li>Firewall blocking outbound mail</li>";
            echo "<li>sendmail_path not set correctly</li>";
            echo "</ul>";
            
            echo "<h3>PHP Mail Configuration:</h3>";
            echo "<p><strong>sendmail_path:</strong> " . ini_get('sendmail_path') . "</p>";
            echo "<p><strong>SMTP:</strong> " . ini_get('SMTP') . "</p>";
            echo "<p><strong>smtp_port:</strong> " . ini_get('smtp_port') . "</p>";
            echo "<p><strong>mail.add_x_header:</strong> " . ini_get('mail.add_x_header') . "</p>";
        }
        
        echo "<hr>";
        echo "<h3>Manual Test Form</h3>";
        echo "<p>Enter your email address to test:</p>";
        echo "<form method='post'>";
        echo "<input type='email' name='test_email' placeholder='Enter your email' required style='padding: 10px; width: 300px;'>";
        echo "<button type='submit' style='padding: 10px 20px; margin-left: 10px;'>Send Test Email</button>";
        echo "</form>";
        
        if ($_POST) {
            $test_email = $_POST['test_email'];
            if ($test_email && filter_var($test_email, FILTER_VALIDATE_EMAIL)) {
                $test_subject = 'Manual Test from Tutelage CRM';
                $test_message = "This is a manual test email sent at: " . date('Y-m-d H:i:s');
                $test_headers = "From: test@localhost\r\n";
                
                if (mail($test_email, $test_subject, $test_message, $test_headers)) {
                    echo "<p style='color: green;'>✅ Test email sent to " . htmlspecialchars($test_email) . "</p>";
                } else {
                    echo "<p style='color: red;'>❌ Failed to send test email to " . htmlspecialchars($test_email) . "</p>";
                }
            }
        }
    }
}
