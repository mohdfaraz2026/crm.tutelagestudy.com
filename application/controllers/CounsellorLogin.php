<?php
defined('BASEPATH') or exit('No direct script access allowed');

class CounsellorLogin extends CI_Controller
{

  function __construct()
  {
    parent::__construct();
    $this->load->model('LoginModel');
    $this->load->model('MasterModel', 'mm');
    $this->load->model('PasswordResetModel');
    date_default_timezone_set("Asia/kolkata");
  }
  public function login()
  {
    if (isset($_SESSION['adminLoggedIn'])) {
      redirect(base_url('admin/index'));
    } else if (isset($_SESSION['counsellorLoggedIn'])) {
      redirect(base_url('Counsellor/index'));
    } else if (isset($_SESSION['employeeLoggedIn'])) {
      redirect(base_url('employee-dashboard'));
    } else if (isset($_SESSION['franchiseLoggedIn'])) {
      redirect(base_url('Franchise/index'));
    } else {
      $this->load->view('counsellor/login');
    }
  }

  public function signin()
  {
    $username = $this->input->post('username');
    $password = $this->input->post('password');

    // Validate login using the model
    $user = $this->LoginModel->validateLogin2($username);

    if ($user && password_verify($password, $user->password)) {
      // Set session data
      $newdata = [
        'loginid'  => $user->loginid,
        'userid'   => $user->id,
        'counsellorLoggedIn' => TRUE
      ];
      $this->session->set_userdata($newdata);

      // Fetch user agent and IP details
      $this->load->library('user_agent');
      $data = [
        'browser'          => $this->agent->browser(),
        'browser_version'  => $this->agent->version(),
        'os'               => $this->agent->platform(),
        'ip_address'       => $this->input->ip_address(),
        'last_login'       => date('Y-m-d H:i:s'),
      ];

      // Update last login details in the users table
      $this->mm->updateData($data, $user->id, 'users');

      // Insert login details
      $data['loggerid'] = $user->loginid;
      $this->mm->addData($data, 'login_details');

      redirect(base_url('counsellor/index'));
    } else {
      // Invalid credentials
      $this->session->set_flashdata('error_msg', 'Username or Password is incorrect.');
      redirect(base_url('CounsellorLogin/login'));
    }
  }


  public function forgotPassword()
  {
    $this->load->view('counsellor/forgot_password');
  }

  public function sendResetLink()
  {
    $email = $this->input->post('email');
    
    $user = $this->PasswordResetModel->findUserByEmail($email, 'counsellor');
    
    if (!$user) {
      $this->session->set_flashdata('error_msg', 'Email address not found in our system.');
      redirect(base_url('CounsellorLogin/forgotPassword'));
      return;
    }

    $this->PasswordResetModel->invalidateUserTokens($email);
    $token = $this->PasswordResetModel->createResetToken($email, 'counsellor');
    
    // Generate clean reset link - try hardcoded URL to isolate issue
    $baseUrl = 'http://localhost/crm.tutelagestudy.com/'; // Hardcoded to avoid base_url issues
    $controllerName = 'CounsellorLogin'; // Explicitly define to avoid any hidden characters
    $resetLink = $baseUrl . $controllerName . '/resetPassword/' . $token;
    
    // Debug: Show exactly what URL is generated
    error_log("Generated reset link: " . $resetLink);
    error_log("Token: " . $token);
    error_log("Base URL: " . base_url());
    error_log("Controller name: CounsellorLogin");
    
    // Try sending email with SMTP first
    $this->load->library('email');
    
    // Load email config properly
    $email_config = [
        'protocol'  => 'smtp',
        'smtp_host' => 'vector.herosite.pro',
        'smtp_port' => 465,
        'smtp_user' => 'contact@tutelagestudy.com',
        'smtp_pass' => '4hm3df4r42!@#$',
        'mailtype'  => 'html',
        'charset'   => 'utf-8',
        'wordwrap'  => FALSE,
        'newline'   => "\r\n",
        'smtp_crypto' => 'ssl'
    ];
    
    $this->email->initialize($email_config);
    $this->email->from('contact@tutelagestudy.com', 'Tutelage CRM');
    $this->email->to($email);
    $this->email->subject('Password Reset Request - Counsellor Dashboard');
    
    $message = "Hello {$user->loginid},<br><br>";
    $message .= "You requested a password reset for your Counsellor Dashboard account.<br><br>";
    $message .= "Click the link below to reset your password:<br>";
    $message .= "<a href='{$resetLink}'>{$resetLink}</a><br><br>";
    $message .= "This link will expire in 1 hour.<br><br>";
    $message .= "If you didn't request this, please ignore this email.<br><br>";
    $message .= "Thank you,<br>Tutelage CRM Team";
    
    // Debug: Log the exact message content
    error_log("Email message content: " . $message);
    error_log("Reset link in message: " . $resetLink);
    error_log("Reset link length: " . strlen($resetLink));
    error_log("Reset link hex: " . bin2hex($resetLink));
    
    $this->email->message($message);
    
    if ($this->email->send()) {
      $this->session->set_flashdata('success_msg', 'Password reset link has been sent to your email.');
    } else {
      // Fallback to PHP mail
      $subject = 'Password Reset Request - Counsellor Dashboard';
      $headers = "MIME-Version: 1.0" . "\r\n";
      $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
      $headers .= "From: Tutelage CRM <contact@tutelagestudy.com>" . "\r\n";
      
      if (mail($email, $subject, $message, $headers)) {
        $this->session->set_flashdata('success_msg', 'Password reset link has been sent to your email.');
      } else {
        error_log("Email sending failed with both SMTP and PHP mail");
        $this->session->set_flashdata('error_msg', 'Failed to send reset email. Please contact administrator.');
      }
    }
    
    redirect(base_url('CounsellorLogin/forgotPassword'));
  }

  public function resetPassword($token = null)
  {
    // Debug - show basic info first
    echo "<h2>Reset Password Debug</h2>";
    echo "<p>Token: " . ($token ?? 'No token') . "</p>";
    echo "<p>Controller: CounsellorLogin</p>";
    echo "<p>Method: resetPassword</p>";
    
    if (!$token) {
      echo "<p style='color: red;'>No token provided</p>";
      $this->session->set_flashdata('error_msg', 'Invalid reset token.');
      redirect(base_url('CounsellorLogin/login'));
      return;
    }

    echo "<p>Loading PasswordResetModel...</p>";
    
    try {
      $resetData = $this->PasswordResetModel->findValidToken($token);
      
      if (!$resetData) {
        echo "<p style='color: red;'>Invalid or expired token</p>";
        $this->session->set_flashdata('error_msg', 'Invalid or expired reset token.');
        redirect(base_url('CounsellorLogin/login'));
        return;
      }
      
      echo "<p style='color: green;'>Token is valid!</p>";
      echo "<p>Email: " . $resetData->email . "</p>";
      echo "<p>User Type: " . $resetData->user_type . "</p>";
      
      $data['token'] = $token;
      echo "<p>Loading view...</p>";
      $this->load->view('counsellor/reset_password', $data);
      
    } catch (Exception $e) {
      echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    }
  }

  public function updatePassword()
  {
    $token = $this->input->post('token');
    $password = $this->input->post('password');
    $confirmPassword = $this->input->post('confirm_password');

    if (!$token || $password !== $confirmPassword) {
      $this->session->set_flashdata('error_msg', 'Passwords do not match.');
      redirect(base_url('CounsellorLogin/resetPassword/' . $token));
      return;
    }

    $resetData = $this->PasswordResetModel->findValidToken($token);
    
    if (!$resetData) {
      $this->session->set_flashdata('error_msg', 'Invalid or expired reset token.');
      redirect(base_url('CounsellorLogin/login'));
      return;
    }

    $user = $this->PasswordResetModel->findUserByEmail($resetData->email, 'counsellor');
    
    if ($this->PasswordResetModel->updateUserPassword($user->id, $password)) {
      $this->PasswordResetModel->markTokenAsUsed($token);
      $this->session->set_flashdata('success_msg', 'Password has been reset successfully. Please login with your new password.');
      redirect(base_url('CounsellorLogin/login'));
    } else {
      $this->session->set_flashdata('error_msg', 'Failed to reset password. Please try again.');
      redirect(base_url('CounsellorLogin/resetPassword/' . $token));
    }
  }

  public function test()
  {
    echo "<h2>CounsellorLogin Test Method</h2>";
    echo "<p>This method is accessible!</p>";
    echo "<p>Controller: CounsellorLogin</p>";
    echo "<p>Method: test</p>";
    echo "<p>Base URL: " . base_url() . "</p>";
    echo "<p><a href='" . base_url('CounsellorLogin/forgotPassword') . "'>Forgot Password</a></p>";
  }

  public function logout()
  {
    unset($_SESSION);
    session_destroy();
    redirect(base_url('CounsellorLogin/login'), "refresh");
  }
}
