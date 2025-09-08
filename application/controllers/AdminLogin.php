<?php
defined('BASEPATH') or exit('No direct script access allowed');

class AdminLogin extends CI_Controller
{

  function __construct()
  {
    parent::__construct();
    $this->load->model('LoginModel');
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

    // Fetch user details based on username
    $user = $this->LoginModel->getUserByUsername($username);

    if ($user && password_verify($password, $user->password)) {
      // Password matched, set session data
      $newdata = [
        'username'      => $user->loginid,
        'loginid'       => $user->loginid,
        'userid'        => $user->id,
        'role'          => $user->user_role, // From user_roles table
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


  public function logout()
  {
    unset($_SESSION);
    session_destroy();
    redirect(base_url('AdminLogin/login'));
  }
}
