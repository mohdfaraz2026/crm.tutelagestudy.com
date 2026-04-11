<?php
defined('BASEPATH') or exit('No direct script access allowed');

class DirectUrlTest extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('PasswordResetModel');
    }

    public function index()
    {
        echo "<h2>Direct URL Test (No Email)</h2>";
        
        // Generate token exactly like CounsellorLogin
        $email = 'test@example.com';
        $userType = 'counsellor';
        $token = $this->PasswordResetModel->createResetToken($email, $userType);
        
        // Generate URL exactly like CounsellorLogin
        $baseUrl = 'http://localhost/crm.tutelagestudy.com/';
        $controllerName = 'CounsellorLogin';
        $resetLink = $baseUrl . $controllerName . '/resetPassword/' . $token;
        
        echo "<h3>Generated URL:</h3>";
        echo "<p><strong>URL:</strong> " . htmlspecialchars($resetLink) . "</p>";
        echo "<p><strong>Length:</strong> " . strlen($resetLink) . "</p>";
        
        echo "<h3>Character Analysis:</h3>";
        echo "<table border='1'>";
        echo "<tr><th>Position</th><th>Character</th><th>ASCII</th></tr>";
        for ($i = 0; $i < strlen($resetLink); $i++) {
            $char = $resetLink[$i];
            $ascii = ord($char);
            $display = ($char === ' ') ? '[SPACE]' : htmlspecialchars($char);
            echo "<tr><td>$i</td><td>$display</td><td>$ascii</td></tr>";
        }
        echo "</table>";
        
        echo "<h3>Test Links:</h3>";
        echo "<p><a href='$resetLink' target='_blank'>Test Reset Link</a></p>";
        echo "<p><a href='" . base_url('CounsellorLogin/resetPassword/' . $token) . "' target='_blank'>Base URL Method</a></p>";
        
        echo "<h3>Copy/Paste Test:</h3>";
        echo "<textarea style='width: 100%; height: 100px;'>$resetLink</textarea>";
        
        echo "<h3>Check for Issues:</h3>";
        if (strpos($resetLink, ' ') !== false) {
            echo "<p style='color: red;'>SPACE DETECTED in URL!</p>";
        } else {
            echo "<p style='color: green;'>No spaces in URL</p>";
        }
        
        if (strpos($resetLink, 'Counsel') !== false && strpos($resetLink, 'lorLogin') !== false) {
            echo "<p style='color: red;'>URL is SPLIT: 'Counsel' and 'lorLogin' found separately!</p>";
        } else {
            echo "<p style='color: green;'>Controller name is intact</p>";
        }
    }
}
