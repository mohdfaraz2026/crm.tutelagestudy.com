<?php
defined('BASEPATH') or exit('No direct script access allowed');

class FranchiseLogin extends CI_Controller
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
      $this->load->view('franchise/login');
    }
  }

  public function signin()
  {
    //print_r($_POST);die;
    $username = $this->input->post('username');
    $password = $this->input->post('password');
    $res = $this->LoginModel->validatefranchiseLogin($username, $password);
    $count = $this->LoginModel->countFranchise($username, $password);
    if ($count > 0) {
      $newdata = array(
        'loginid'  => $res->loginid,
        'userid'  => $res->id,
        'franchiseLoggedIn' => TRUE
      );
      $this->session->set_userdata($newdata);
      $this->load->library('user_agent');
      $data['browser'] = $this->agent->browser();
      $data['browser_version'] = $this->agent->version();
      $data['os'] = $this->agent->platform();
      $data['ip_address'] = $this->input->ip_address();
      $data['last_login'] = date('Y-m-d H:i:s');

      // $MAC = exec('getmac');
      // $MAC = strtok($MAC, ' ');
      // $data['mac'] = $MAC;
      $this->mm->updateData($data, $res->id, 'users');
      $data['loggerid'] = $res->loginid;
      $this->mm->addData($data, 'login_details');
      redirect(base_url('Franchise'));
    } else {
      $this->session->set_flashdata('error_msg', 'Username or Password is incorrect.');
      redirect(base_url('FranchiseLogin/login'));
    }
  }

  public function logout()
  {
    unset($_SESSION);
    session_destroy();
    redirect(base_url('FranchiseLogin/login'));
  }
}
