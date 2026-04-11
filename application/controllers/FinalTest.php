<?php
defined('BASEPATH') or exit('No direct script access allowed');

class FinalTest extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        echo "<h2>Final Test - Password Reset System</h2>";
        
        echo "<h3>Test Direct Controller Access:</h3>";
        echo "<p><a href='" . base_url('CounsellorLogin/forgotPassword') . "' target='_blank'>Counsellor Forgot Password</a></p>";
        echo "<p><a href='" . base_url('AdminLogin/forgotPassword') . "' target='_blank'>Admin Forgot Password</a></p>";
        echo "<p><a href='" . base_url('FranchiseLogin/forgotPassword') . "' target='_blank'>Franchise Forgot Password</a></p>";
        
        echo "<h3>Test Reset Password Directly:</h3>";
        echo "<p><a href='" . base_url('CounsellorLogin/resetPassword/test123') . "' target='_blank'>Test Counsellor Reset</a></p>";
        echo "<p><a href='" . base_url('AdminLogin/resetPassword/test123') . "' target='_blank'>Test Admin Reset</a></p>";
        echo "<p><a href='" . base_url('FranchiseLogin/resetPassword/test123') . "' target='_blank'>Test Franchise Reset</a></p>";
        
        echo "<h3>Email Test:</h3>";
        echo "<p><a href='" . base_url('DirectMailTest') . "' target='_blank'>Test Email to farazahmad280@gmail.com</a></p>";
        
        echo "<h3>Debug Email URLs:</h3>";
        echo "<p><a href='" . base_url('DebugEmail') . "' target='_blank'>Debug Email URL Generation</a></p>";
        
        echo "<h3>Configuration Status:</h3>";
        echo "<p><strong>Base URL:</strong> " . base_url() . "</p>";
        echo "<p><strong>Index Page:</strong> " . (config_item('index_page') ?: 'empty') . "</p>";
        echo "<p><strong>URL Protocol:</strong> " . config_item('uri_protocol') . "</p>";
        
        echo "<h3>Next Steps:</h3>";
        echo "<ol>";
        echo "<li>Test the direct controller links above</li>";
        echo "<li>If they work, try the email test</li>";
        echo "<li>Check your email at farazahmad280@gmail.com</li>";
        echo "<li>Click the password reset link in the email</li>";
        echo "</ol>";
    }
}
