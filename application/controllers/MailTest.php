<?php
defined('BASEPATH') or exit('No direct script access allowed');

class MailTest extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        echo "<h2>Email Configuration Test</h2>";
        
        // Test 1: Check PHP mail function
        echo "<h3>Test 1: PHP Mail Function</h3>";
        $to = 'test@example.com'; // Change this to your test email
        $subject = 'Test Email - PHP Mail';
        $message = 'This is a test email using PHP mail() function.';
        $headers = "From: test@localhost\r\n";
        $headers .= "Reply-To: test@localhost\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        
        if (mail($to, $subject, $message, $headers)) {
            echo "<p style='color: green;'>✅ PHP Mail: SUCCESS</p>";
        } else {
            echo "<p style='color: red;'>❌ PHP Mail: FAILED</p>";
        }
        
        // Test 2: Check SMTP configuration
        echo "<h3>Test 2: SMTP Configuration</h3>";
        $this->load->library('email');
        
        // Get email config
        $config = [
            'protocol'  => 'smtp',
            'smtp_host' => 'mail.britannicaoverseas.com',
            'smtp_port' => 587,
            'smtp_user' => 'info@britannicaoverseas.com',
            'smtp_pass' => '4hm3df4r42@#$',
            'mailtype'  => 'html',
            'charset'   => 'utf-8',
            'wordwrap'  => TRUE,
            'newline'   => "\r\n",
            'smtp_crypto' => 'tls'
        ];
        
        echo "<p><strong>SMTP Host:</strong> " . $config['smtp_host'] . "</p>";
        echo "<p><strong>SMTP Port:</strong> " . $config['smtp_port'] . "</p>";
        echo "<p><strong>SMTP User:</strong> " . $config['smtp_user'] . "</p>";
        
        $this->email->initialize($config);
        $this->email->from('info@britannicaoverseas.com', 'Tutelage CRM Test');
        $this->email->to($to);
        $this->email->subject('Test Email - SMTP');
        $this->email->message('<h2>SMTP Test</h2><p>This is a test email using SMTP.</p>');
        
        if ($this->email->send()) {
            echo "<p style='color: green;'>✅ SMTP: SUCCESS</p>";
        } else {
            echo "<p style='color: red;'>❌ SMTP: FAILED</p>";
            echo "<h4>Debug Information:</h4>";
            echo "<pre>" . $this->email->print_debugger() . "</pre>";
        }
        
        // Test 3: Check server mail configuration
        echo "<h3>Test 3: Server Mail Configuration</h3>";
        echo "<p><strong>sendmail_path:</strong> " . ini_get('sendmail_path') . "</p>";
        echo "<p><strong>SMTP:</strong> " . ini_get('SMTP') . "</p>";
        echo "<p><strong>smtp_port:</strong> " . ini_get('smtp_port') . "</p>";
        echo "<p><strong>mail.add_x_header:</strong> " . ini_get('mail.add_x_header') . "</p>";
        
        echo "<h3>Test 4: Create Test Email Form</h3>";
        echo "<form method='post' action='" . base_url('MailTest/send') . "'>";
        echo "<p><label>Email: <input type='email' name='email' required></label></p>";
        echo "<p><button type='submit'>Send Test Email</button></p>";
        echo "</form>";
    }
    
    public function send()
    {
        $email = $this->input->post('email');
        if (!$email) {
            redirect(base_url('MailTest'));
        }
        
        // Test sending to provided email
        $subject = 'Password Reset Test - Tutelage CRM';
        $message = "
        <h2>Password Reset Test</h2>
        <p>This is a test email from Tutelage CRM password reset system.</p>
        <p>If you receive this email, the email system is working correctly.</p>
        <p>Timestamp: " . date('Y-m-d H:i:s') . "</p>
        ";
        
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "From: Tutelage CRM <info@britannicaoverseas.com>\r\n";
        
        if (mail($email, $subject, $message, $headers)) {
            echo "<h2>✅ Email Sent Successfully!</h2>";
            echo "<p>Check your inbox at: <strong>" . htmlspecialchars($email) . "</strong></p>";
        } else {
            echo "<h2>❌ Email Failed to Send</h2>";
            echo "<p>Please check your server's mail configuration.</p>";
        }
        
        echo "<p><a href='" . base_url('MailTest') . "'>← Back to Test</a></p>";
    }
}
