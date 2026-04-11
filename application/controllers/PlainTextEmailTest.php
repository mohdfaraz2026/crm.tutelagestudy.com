<?php
defined('BASEPATH') or exit('No direct script access allowed');

class PlainTextEmailTest extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('PasswordResetModel');
    }

    public function index()
    {
        echo "<h2>Plain Text Email Test</h2>";
        
        // Generate token
        $email = 'farazahmad280@gmail.com';
        $token = $this->PasswordResetModel->createResetToken($email, 'counsellor');
        
        // Generate URL
        $baseUrl = 'http://localhost/crm.tutelagestudy.com/';
        $controllerName = 'CounsellorLogin';
        $resetLink = $baseUrl . $controllerName . '/resetPassword/' . $token;
        
        echo "<h3>Generated URL:</h3>";
        echo "<p>" . htmlspecialchars($resetLink) . "</p>";
        
        // Test 1: Plain text email
        echo "<h3>Test 1: Plain Text Email</h3>";
        $this->load->library('email');
        
        $config = [
            'protocol'  => 'smtp',
            'smtp_host' => 'vector.herosite.pro',
            'smtp_port' => 465,
            'smtp_user' => 'contact@tutelagestudy.com',
            'smtp_pass' => '4hm3df4r42!@#$',
            'mailtype'  => 'text', // Plain text
            'charset'   => 'utf-8',
            'wordwrap'  => FALSE,
            'newline'   => "\r\n",
            'smtp_crypto' => 'ssl'
        ];
        
        $this->email->initialize($config);
        $this->email->from('contact@tutelagestudy.com', 'Tutelage CRM');
        $this->email->to($email);
        $this->email->subject('Plain Text Password Reset Test');
        
        $plainMessage = "Hello,\n\n";
        $plainMessage .= "You requested a password reset.\n\n";
        $plainMessage .= "Reset Link: " . $resetLink . "\n\n";
        $plainMessage .= "Copy and paste this link in your browser.\n\n";
        $plainMessage .= "Thank you,\nTutelage CRM";
        
        $this->email->message($plainMessage);
        
        echo "<p>Sending plain text email...</p>";
        if ($this->email->send()) {
            echo "<p style='color: green;'>Plain text email sent successfully!</p>";
        } else {
            echo "<p style='color: red;'>Plain text email failed: " . $this->email->print_debugger() . "</p>";
        }
        
        // Test 2: HTML email with URL encoding
        echo "<h3>Test 2: HTML Email with URL Encoding</h3>";
        
        $config['mailtype'] = 'html';
        $this->email->initialize($config);
        $this->email->subject('HTML Password Reset Test');
        
        $htmlMessage = "Hello,<br><br>";
        $htmlMessage .= "You requested a password reset.<br><br>";
        $htmlMessage .= "Reset Link: <a href=\"" . htmlspecialchars($resetLink) . "\">" . htmlspecialchars($resetLink) . "</a><br><br>";
        $htmlMessage .= "Or copy this link: " . htmlspecialchars($resetLink) . "<br><br>";
        $htmlMessage .= "Thank you,<br>Tutelage CRM";
        
        $this->email->message($htmlMessage);
        
        echo "<p>Sending HTML email with encoding...</p>";
        if ($this->email->send()) {
            echo "<p style='color: green;'>HTML email sent successfully!</p>";
        } else {
            echo "<p style='color: red;'>HTML email failed: " . $this->email->print_debugger() . "</p>";
        }
        
        echo "<h3>Check your email at farazahmad280@gmail.com</h3>";
        echo "<p>Look for both plain text and HTML versions.</p>";
        echo "<p>See if the URL is broken in either version.</p>";
    }
}
