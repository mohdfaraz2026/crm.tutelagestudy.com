<?php
defined('BASEPATH') or exit('No direct script access allowed');

class FranchiseLogin extends CI_Controller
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
      $this->load->view('franchise/login');
    }
  }

  public function signin()
  {
    $username = $this->input->post('username');
    $password = $this->input->post('password');

    // Validate login using the model (only fetch user details)
    $res = $this->LoginModel->validatefranchiseLogin($username);

    // Check if user exists and verify the password
    if ($res && password_verify($password, $res->password)) {
      // Password matched, set session data
      $newdata = array(
        'loginid'  => $res->loginid,
        'userid'   => $res->id,
        'franchiseLoggedIn' => TRUE
      );
      $this->session->set_userdata($newdata);

      // Fetch user agent and IP details
      $this->load->library('user_agent');
      $data = [
        'browser'          => $this->agent->browser(),
        'browser_version'  => $this->agent->version(),
        'os'               => $this->agent->platform(),
        'ip_address'       => $this->input->ip_address(),
        'last_login'       => date('Y-m-d H:i:s')
      ];

      // Update last login details in the users table
      $this->mm->updateData($data, $res->id, 'users');

      // Insert login details
      $data['loggerid'] = $res->loginid;
      $this->mm->addData($data, 'login_details');

      redirect(base_url('Franchise'));
    } else {
      // Invalid credentials
      $this->session->set_flashdata('error_msg', 'Username or Password is incorrect.');
      redirect(base_url('FranchiseLogin/login'));
    }
  }


  public function forgotPassword()
  {
    $this->load->view('franchise/forgot_password');
  }

  public function sendResetLink()
  {
    $email = $this->input->post('email');
    
    $user = $this->PasswordResetModel->findUserByEmail($email, 'franchise');
    
    if (!$user) {
      $this->session->set_flashdata('error_msg', 'Email address not found in our system.');
      redirect(base_url('FranchiseLogin/forgotPassword'));
      return;
    }

    $this->PasswordResetModel->invalidateUserTokens($email);
    $token = $this->PasswordResetModel->createResetToken($email, 'franchise');
    
    // Generate clean reset link
    $baseUrl = base_url();
    $controllerName = 'FranchiseLogin'; // Explicitly define to avoid any hidden characters
    $resetLink = $baseUrl . $controllerName . '/resetPassword/' . $token;
    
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
    $this->email->subject('Password Reset Request - Franchise Dashboard');
    
    $message = "Hello {$user->loginid},<br><br>";
    $message .= "You requested a password reset for your Franchise Dashboard account.<br><br>";
    $message .= "Click the link below to reset your password:<br>";
    $message .= "<a href='{$resetLink}'>{$resetLink}</a><br><br>";
    $message .= "This link will expire in 1 hour.<br><br>";
    $message .= "If you didn't request this, please ignore this email.<br><br>";
    $message .= "Thank you,<br>Tutelage CRM Team";
    
    $this->email->message($message);
    
    if ($this->email->send()) {
      $this->session->set_flashdata('success_msg', 'Password reset link has been sent to your email.');
    } else {
      // Fallback to PHP mail
      $subject = 'Password Reset Request - Franchise Dashboard';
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
    
    redirect(base_url('FranchiseLogin/forgotPassword'));
  }

  public function resetPassword($token = null)
  {
    if (!$token) {
      $this->session->set_flashdata('error_msg', 'Invalid reset token.');
      redirect(base_url('FranchiseLogin/login'));
      return;
    }

    $resetData = $this->PasswordResetModel->findValidToken($token);
    
    if (!$resetData) {
      $this->session->set_flashdata('error_msg', 'Invalid or expired reset token.');
      redirect(base_url('FranchiseLogin/login'));
      return;
    }

    $data['token'] = $token;
    $this->load->view('franchise/reset_password', $data);
  }

  public function updatePassword()
  {
    $token = $this->input->post('token');
    $password = $this->input->post('password');
    $confirmPassword = $this->input->post('confirm_password');

    if (!$token || $password !== $confirmPassword) {
      $this->session->set_flashdata('error_msg', 'Passwords do not match.');
      redirect(base_url('FranchiseLogin/resetPassword/' . $token));
      return;
    }

    $resetData = $this->PasswordResetModel->findValidToken($token);
    
    if (!$resetData) {
      $this->session->set_flashdata('error_msg', 'Invalid or expired reset token.');
      redirect(base_url('FranchiseLogin/login'));
      return;
    }

    $user = $this->PasswordResetModel->findUserByEmail($resetData->email, 'franchise');
    
    if ($this->PasswordResetModel->updateUserPassword($user->id, $password)) {
      $this->PasswordResetModel->markTokenAsUsed($token);
      $this->session->set_flashdata('success_msg', 'Password has been reset successfully. Please login with your new password.');
      redirect(base_url('FranchiseLogin/login'));
    } else {
      $this->session->set_flashdata('error_msg', 'Failed to reset password. Please try again.');
      redirect(base_url('FranchiseLogin/resetPassword/' . $token));
    }
  }

  public function logout()
  {
    unset($_SESSION);
    session_destroy();
    redirect(base_url('FranchiseLogin/login'));
  }
}
