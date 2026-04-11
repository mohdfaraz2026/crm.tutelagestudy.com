<?php
defined('BASEPATH') or exit('No direct script access allowed');

class DirectMailTest extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        echo "<h2>Direct Email Test to farazahmad280@gmail.com</h2>";
        
        // Test 1: Direct PHP Mail
        echo "<h3>Test 1: PHP Mail Function</h3>";
        $to = 'farazahmad280@gmail.com';
        $subject = 'Test from Tutelage CRM - PHP Mail';
        $message = 'This is a test email using PHP mail() function from Tutelage CRM.';
        $headers = "From: contact@tutelagestudy.com\r\n";
        $headers .= "Reply-To: contact@tutelagestudy.com\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        
        echo "<p>Sending PHP mail to: <strong>" . htmlspecialchars($to) . "</strong></p>";
        
        if (mail($to, $subject, $message, $headers)) {
            echo "<p style='color: green;'>PHP Mail: SUCCESS</p>";
        } else {
            echo "<p style='color: red;'>PHP Mail: FAILED</p>";
            echo "<p>Error: " . error_get_last()['message'] ?? 'Unknown error' . "</p>";
        }
        
        echo "<hr>";
        
        // Test 2: CodeIgniter Email with your settings
        echo "<h3>Test 2: CodeIgniter SMTP Email</h3>";
        $this->load->library('email');
        
        $config = [
            'protocol'  => 'smtp',
            'smtp_host' => 'vector.herosite.pro',
            'smtp_port' => 465,
            'smtp_user' => 'contact@tutelagestudy.com',
            'smtp_pass' => '4hm3df4r42!@#$',
            'mailtype'  => 'html',
            'charset'   => 'utf-8',
            'wordwrap'  => TRUE,
            'newline'   => "\r\n",
            'smtp_crypto' => 'tls'
        ];
        
        echo "<p>SMTP Config:</p>";
        echo "<pre>";
        echo "Host: " . $config['smtp_host'] . "\n";
        echo "Port: " . $config['smtp_port'] . "\n";
        echo "User: " . $config['smtp_user'] . "\n";
        echo "Crypto: " . $config['smtp_crypto'] . "\n";
        echo "</pre>";
        
        $this->email->initialize($config);
        $this->email->from('contact@tutelagestudy.com', 'Tutelage CRM');
        $this->email->to('farazahmad280@gmail.com');
        $this->email->subject('Test from Tutelage CRM - SMTP');
        $this->email->message('<h2>SMTP Test</h2><p>This is a test email using CodeIgniter SMTP.</p><p>Time: ' . date('Y-m-d H:i:s') . '</p>');
        
        echo "<p>Sending SMTP email to: <strong>farazahmad280@gmail.com</strong></p>";
        
        if ($this->email->send()) {
            echo "<p style='color: green;'>SMTP Email: SUCCESS</p>";
        } else {
            echo "<p style='color: red;'>SMTP Email: FAILED</p>";
            echo "<h4>Debug Info:</h4>";
            echo "<pre>" . htmlspecialchars($this->email->print_debugger()) . "</pre>";
        }
        
        echo "<hr>";
        
        // Test 3: Try SSL instead of TLS for port 465
        echo "<h3>Test 3: Try SSL instead of TLS (Port 465 usually uses SSL)</h3>";
        
        $config_ssl = [
            'protocol'  => 'smtp',
            'smtp_host' => 'ssl://vector.herosite.pro',
            'smtp_port' => 465,
            'smtp_user' => 'contact@tutelagestudy.com',
            'smtp_pass' => '4hm3df4r42!@#$',
            'mailtype'  => 'html',
            'charset'   => 'utf-8',
            'wordwrap'  => TRUE,
            'newline'   => "\r\n"
        ];
        
        $this->email->initialize($config_ssl);
        $this->email->from('contact@tutelagestudy.com', 'Tutelage CRM');
        $this->email->to('farazahmad280@gmail.com');
        $this->email->subject('Test from Tutelage CRM - SSL');
        $this->email->message('<h2>SSL Test</h2><p>This is a test email using SSL instead of TLS.</p><p>Time: ' . date('Y-m-d H:i:s') . '</p>');
        
        echo "<p>Sending SSL email to: <strong>farazahmad280@gmail.com</strong></p>";
        
        if ($this->email->send()) {
            echo "<p style='color: green;'>SSL Email: SUCCESS</p>";
        } else {
            echo "<p style='color: red;'>SSL Email: FAILED</p>";
            echo "<h4>Debug Info:</h4>";
            echo "<pre>" . htmlspecialchars($this->email->print_debugger()) . "</pre>";
        }
        
        echo "<hr>";
        echo "<p><strong>Check your email inbox and spam folder at farazahmad280@gmail.com</strong></p>";
        echo "<p><a href='" . base_url('DirectMailTest') . "'>Test Again</a></p>";
    }
}
