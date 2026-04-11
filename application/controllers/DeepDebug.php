<?php
defined('BASEPATH') or exit('No direct script access allowed');

class DeepDebug extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('PasswordResetModel');
    }

    public function index()
    {
        echo "<h2>Deep URL Debug</h2>";
        
        // Test exact same process as CounsellorLogin
        $email = 'test@example.com';
        $userType = 'counsellor';
        
        // Create token exactly like the controller
        $token = $this->PasswordResetModel->createResetToken($email, $userType);
        
        echo "<h3>Step 1: Token Generation</h3>";
        echo "<p>Token: " . $token . "</p>";
        echo "<p>Token length: " . strlen($token) . "</p>";
        
        // Test base_url
        echo "<h3>Step 2: Base URL</h3>";
        $baseUrl = base_url();
        echo "<p>Base URL: '" . $baseUrl . "'</p>";
        echo "<p>Base URL length: " . strlen($baseUrl) . "</p>";
        
        // Test controller name
        echo "<h3>Step 3: Controller Name</h3>";
        $controllerName = 'CounsellorLogin';
        echo "<p>Controller: '" . $controllerName . "'</p>";
        echo "<p>Controller length: " . strlen($controllerName) . "</p>";
        echo "<p>Controller bytes: ";
        for ($i = 0; $i < strlen($controllerName); $i++) {
            echo ord($controllerName[$i]) . " ";
        }
        echo "</p>";
        
        // Test URL construction step by step
        echo "<h3>Step 4: URL Construction</h3>";
        $step1 = $baseUrl . $controllerName;
        echo "<p>Step 1 (base + controller): '" . $step1 . "'</p>";
        
        $step2 = $step1 . '/resetPassword/';
        echo "<p>Step 2 (+ resetPassword): '" . $step2 . "'</p>";
        
        $step3 = $step2 . $token;
        echo "<p>Step 3 (+ token): '" . $step3 . "'</p>";
        
        // Test different methods
        echo "<h3>Step 5: Different URL Methods</h3>";
        $method1 = base_url('CounsellorLogin/resetPassword/' . $token);
        $method2 = $baseUrl . 'CounsellorLogin/resetPassword/' . $token;
        $method3 = site_url('CounsellorLogin/resetPassword/' . $token);
        
        echo "<p>Method 1 (base_url): " . htmlspecialchars($method1) . "</p>";
        echo "<p>Method 2 (manual): " . htmlspecialchars($method2) . "</p>";
        echo "<p>Method 3 (site_url): " . htmlspecialchars($method3) . "</p>";
        
        // Test email message format
        echo "<h3>Step 6: Email Message Test</h3>";
        $resetLink = $baseUrl . $controllerName . '/resetPassword/' . $token;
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
        
        // Check for any hidden characters
        echo "<h3>Step 7: Hidden Character Check</h3>";
        $testString = $resetLink;
        echo "<p>Looking for spaces in URL...</p>";
        if (strpos($testString, ' ') !== false) {
            echo "<p style='color: red;'>SPACE FOUND in URL!</p>";
            echo "<p>Position: " . strpos($testString, ' ') . "</p>";
        } else {
            echo "<p style='color: green;'>No spaces found in URL</p>";
        }
        
        echo "<p>Character by character analysis:</p>";
        for ($i = 0; $i < strlen($testString); $i++) {
            $char = $testString[$i];
            $ascii = ord($char);
            $display = ($char === ' ') ? '[SPACE]' : $char;
            echo "Pos $i: '$display' (ASCII: $ascii)<br>";
        }
    }
}
