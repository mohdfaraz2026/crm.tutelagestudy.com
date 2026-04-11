<?php
defined('BASEPATH') or exit('No direct script access allowed');

class AdminLogin extends CI_Controller
{

  function __construct()
  {
    parent::__construct();
    $this->load->model('LoginModel');
    $this->load->model('PasswordResetModel');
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
      $this->load->view('admin/login');
    }
  }

  public function signin()
  {
    $username = $this->input->post('username');
    $password = $this->input->post('password');

    $user = $this->LoginModel->getUserByUsername($username);

    if (!$user) {
      $this->session->set_flashdata('error_msg', 'User does not exist.');
      redirect(base_url('AdminLogin/login'));
      return;
    }

    if (!password_verify($password, $user->password)) {
      $this->session->set_flashdata('error_msg', 'Password is incorrect.');
      redirect(base_url('AdminLogin/login'));
      return;
    }

    $newdata = [
      'username'      => $user->loginid,
      'loginid'       => $user->loginid,
      'userid'        => $user->id,
      'role'          => $user->user_role,
      'adminLoggedIn' => TRUE
    ];
    $this->session->set_userdata($newdata);
    redirect(base_url('admin/index'));
  }


  public function signin_X()
  {
    $username = $this->input->post('username');
    $password = $this->input->post('password');

    // Fetch user details based on username
    $user = $this->LoginModel->getUserByUsername($username);

    if ($user && password_verify($password, $user->password)) {
      // Password matched, set session data
      $newdata = [
        'username'  => $user->loginid,
        'loginid'   => $user->loginid,
        'userid'    => $user->id,
        'role'      => $user->role,
        'adminLoggedIn' => TRUE
      ];
      $this->session->set_userdata($newdata);
      redirect(base_url('admin/index'));
    } else {
      // Invalid credentials
      $this->session->set_flashdata('error_msg', 'Username or Password is incorrect.');
      redirect(base_url('AdminLogin/login'));
    }
  }


  public function forgotPassword()
  {
    $this->load->view('admin/forgot_password');
  }

  public function sendResetLink()
  {
    $email = $this->input->post('email');
    
    $user = $this->PasswordResetModel->findUserByEmail($email, 'admin');
    
    if (!$user) {
      $this->session->set_flashdata('error_msg', 'Email address not found in our system.');
      redirect(base_url('AdminLogin/forgotPassword'));
      return;
    }

    $this->PasswordResetModel->invalidateUserTokens($email);
    $token = $this->PasswordResetModel->createResetToken($email, 'admin');
    
    // Generate clean reset link
    $baseUrl = base_url();
    $controllerName = 'AdminLogin'; // Explicitly define to avoid any hidden characters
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
    $this->email->subject('Password Reset Request - Admin Dashboard');
    
    $message = "Hello {$user->loginid},<br><br>";
    $message .= "You requested a password reset for your Admin Dashboard account.<br><br>";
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
      $subject = 'Password Reset Request - Admin Dashboard';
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
    
    redirect(base_url('AdminLogin/forgotPassword'));
  }

  public function resetPassword($token = null)
  {
    if (!$token) {
      $this->session->set_flashdata('error_msg', 'Invalid reset token.');
      redirect(base_url('AdminLogin/login'));
      return;
    }

    $resetData = $this->PasswordResetModel->findValidToken($token);
    
    if (!$resetData) {
      $this->session->set_flashdata('error_msg', 'Invalid or expired reset token.');
      redirect(base_url('AdminLogin/login'));
      return;
    }

    $data['token'] = $token;
    $this->load->view('admin/reset_password', $data);
  }

  public function updatePassword()
  {
    $token = $this->input->post('token');
    $password = $this->input->post('password');
    $confirmPassword = $this->input->post('confirm_password');

    if (!$token || $password !== $confirmPassword) {
      $this->session->set_flashdata('error_msg', 'Passwords do not match.');
      redirect(base_url('AdminLogin/resetPassword/' . $token));
      return;
    }

    $resetData = $this->PasswordResetModel->findValidToken($token);
    
    if (!$resetData) {
      $this->session->set_flashdata('error_msg', 'Invalid or expired reset token.');
      redirect(base_url('AdminLogin/login'));
      return;
    }

    $user = $this->PasswordResetModel->findUserByEmail($resetData->email, 'admin');
    
    if ($this->PasswordResetModel->updateUserPassword($user->id, $password)) {
      $this->PasswordResetModel->markTokenAsUsed($token);
      $this->session->set_flashdata('success_msg', 'Password has been reset successfully. Please login with your new password.');
      redirect(base_url('AdminLogin/login'));
    } else {
      $this->session->set_flashdata('error_msg', 'Failed to reset password. Please try again.');
      redirect(base_url('AdminLogin/resetPassword/' . $token));
    }
  }

  public function logout()
  {
    unset($_SESSION);
    session_destroy();
    redirect(base_url('AdminLogin/login'));
  }
}
