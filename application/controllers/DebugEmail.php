<?php
defined('BASEPATH') or exit('No direct script access allowed');

class DebugEmail extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('PasswordResetModel');
    }

    public function index()
    {
        echo "<h2>Email URL Debug</h2>";
        
        // Test email generation
        $email = 'farazahmad280@gmail.com';
        $userType = 'counsellor';
        
        // Create a test token
        $token = $this->PasswordResetModel->createResetToken($email, $userType);
        
        echo "<h3>Generated Token:</h3>";
        echo "<code>" . $token . "</code>";
        
        // Test different URL formats
        $urls = [
            'base_url' => base_url('CounsellorLogin/resetPassword/' . $token),
            'site_url' => site_url('CounsellorLogin/resetPassword/' . $token),
            'manual_url' => 'http://localhost/crm.tutelagestudy.com/CounsellorLogin/resetPassword/' . $token,
        ];
        
        echo "<h3>URL Formats:</h3>";
        foreach ($urls as $type => $url) {
            echo "<p><strong>$type:</strong> <a href='$url' target='_blank'>$url</a></p>";
        }
        
        // Test email content
        echo "<h3>Test Email Content:</h3>";
        $resetLink = base_url('CounsellorLogin/resetPassword/' . $token);
        $message = "Hello Test User,<br><br>";
        $message .= "You requested a password reset for your Counsellor Dashboard account.<br><br>";
        $message .= "Click the link below to reset your password:<br>";
        $message .= "<a href='{$resetLink}'>{$resetLink}</a><br><br>";
        $message .= "This link will expire in 1 hour.<br><br>";
        $message .= "If you didn't request this, please ignore this email.<br><br>";
        $message .= "Thank you,<br>Tutelage CRM Team";
        
        echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 10px 0;'>";
        echo $message;
        echo "</div>";
        
        echo "<h3>Test Direct Access:</h3>";
        echo "<p>Try clicking the links above to see if they work.</p>";
        echo "<p>If they work directly, the issue is with email encoding.</p>";
    }
}
