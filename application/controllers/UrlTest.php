<?php
defined('BASEPATH') or exit('No direct script access allowed');

class UrlTest extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        echo "<h2>URL Test for Password Reset</h2>";
        
        // Test direct access to CounsellorLogin resetPassword
        echo "<h3>Testing CounsellorLogin/resetPassword</h3>";
        
        // Generate a test token
        $test_token = 'test123';
        
        echo "<p>Testing URL: " . base_url('CounsellorLogin/resetPassword/' . $test_token) . "</p>";
        
        // Test if the method exists
        if (method_exists($this, 'testReset')) {
            echo "<p style='color: green;'>Test method exists</p>";
        } else {
            echo "<p style='color: red;'>Test method does not exist</p>";
        }
        
        echo "<h3>Current Base URL:</h3>";
        echo "<p>" . base_url() . "</p>";
        
        echo "<h3>Test Links:</h3>";
        echo "<p><a href='" . base_url('CounsellorLogin/forgotPassword') . "' target='_blank'>Counsellor Forgot Password</a></p>";
        echo "<p><a href='" . base_url('AdminLogin/forgotPassword') . "' target='_blank'>Admin Forgot Password</a></p>";
        echo "<p><a href='" . base_url('FranchiseLogin/forgotPassword') . "' target='_blank'>Franchise Forgot Password</a></p>";
        
        echo "<h3>Manual Test:</h3>";
        echo "<p>Try accessing: <code>" . base_url('CounsellorLogin/resetPassword/test123') . "</code></p>";
    }
    
    public function testReset($token = null)
    {
        echo "<h2>Test Reset Method</h2>";
        echo "<p>Token received: " . ($token ?? 'No token') . "</p>";
        echo "<p>Method is accessible!</p>";
    }
}
