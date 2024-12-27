<?php
defined('BASEPATH') or exit('No direct script access allowed');

class CounsellorLogin extends CI_Controller
{

  function __construct()
  {
    parent::__construct();
    $this->load->model('LoginModel');
    $this->load->model('MasterModel', 'mm');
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


  public function logout()
  {
    unset($_SESSION);
    session_destroy();
    redirect(base_url('CounsellorLogin/login'), "refresh");
  }
}
