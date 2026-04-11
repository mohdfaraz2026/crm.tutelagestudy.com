<?php
defined('BASEPATH') or exit('No direct script access allowed');

class UrlDebug extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('PasswordResetModel');
    }

    public function index()
    {
        echo "<h2>URL Generation Debug</h2>";
        
        // Test exactly like the email generation
        $email = 'test@example.com';
        $token = $this->PasswordResetModel->createResetToken($email, 'counsellor');
        
        echo "<h3>Token Generation:</h3>";
        echo "<p>Raw token: " . $token . "</p>";
        echo "<p>Token length: " . strlen($token) . "</p>";
        
        // Test different URL generation methods
        $urls = [
            'base_url' => base_url('CounsellorLogin/resetPassword/' . $token),
            'manual' => 'http://localhost/crm.tutelagestudy.com/CounsellorLogin/resetPassword/' . $token,
            'site_url' => site_url('CounsellorLogin/resetPassword/' . $token),
        ];
        
        echo "<h3>URL Methods:</h3>";
        foreach ($urls as $type => $url) {
            echo "<p><strong>$type:</strong> " . htmlspecialchars($url) . "</p>";
            echo "<p>Length: " . strlen($url) . "</p>";
            echo "<p>URL encoded: " . urlencode($url) . "</p>";
            echo "<hr>";
        }
        
        // Test email message format
        echo "<h3>Email Message Format:</h3>";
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
        
        // Check for hidden characters
        echo "<h3>Character Analysis:</h3>";
        $controllerName = 'CounsellorLogin';
        echo "<p>Controller name bytes: ";
        for ($i = 0; $i < strlen($controllerName); $i++) {
            echo ord($controllerName[$i]) . " ";
        }
        echo "</p>";
        
        echo "<p>'CounsellorLogin' bytes: ";
        for ($i = 0; $i < strlen('CounsellorLogin'); $i++) {
            echo ord('CounsellorLogin'[$i]) . " ";
        }
        echo "</p>";
    }
}
