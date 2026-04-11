<?php
defined('BASEPATH') or exit('No direct script access allowed');

class BaseUrlTest extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        echo "<h2>Base URL Test</h2>";
        
        echo "<h3>Base URL Methods:</h3>";
        echo "<p>base_url(): " . base_url() . "</p>";
        echo "<p>base_url('test'): " . base_url('test') . "</p>";
        echo "<p>base_url('CounsellorLogin/'): " . base_url('CounsellorLogin/') . "</p>";
        echo "<p>base_url('CounsellorLogin/resetPassword/'): " . base_url('CounsellorLogin/resetPassword/') . "</p>";
        
        echo "<h3>Manual URL Construction:</h3>";
        $baseUrl = base_url();
        $manualUrl = $baseUrl . 'CounsellorLogin/resetPassword/test123';
        echo "<p>Manual: " . $manualUrl . "</p>";
        
        echo "<h3>Test Links:</h3>";
        echo "<p><a href='" . base_url('CounsellorLogin/test') . "' target='_blank'>Test Method</a></p>";
        echo "<p><a href='" . base_url('CounsellorLogin/resetPassword/test123') . "' target='_blank'>Reset Password Test</a></p>";
        echo "<p><a href='" . $manualUrl . "' target='_blank'>Manual Reset Link</a></p>";
        
        echo "<h3>Character Check:</h3>";
        $test = 'CounsellorLogin';
        echo "<p>'CounsellorLogin': " . $test . "</p>";
        echo "<p>Bytes: ";
        for ($i = 0; $i < strlen($test); $i++) {
            echo ord($test[$i]) . " ";
        }
        echo "</p>";
        
        // Check if there are any hidden characters
        echo "<p>Trimmed: '" . trim($test) . "'</p>";
        echo "<p>Length: " . strlen($test) . "</p>";
    }
}
