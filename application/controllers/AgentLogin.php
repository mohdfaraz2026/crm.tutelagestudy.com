<?php
defined('BASEPATH') or exit('No direct script access allowed');

class AgentLogin extends CI_Controller
{

  function __construct()
  {
    parent::__construct();
    $this->load->model('LoginModel');
    $this->load->model('MasterModel', 'mm');
  }
  public function login()
  {
    if (isset($_SESSION['agentLoggedIn'])) {
      redirect(base_url('Agent'));
    } else {
      $this->load->view('agent/login');
    }
  }

  public function signin()
  {

    //print_r($_POST);die;
    $username = $this->input->post('username');
    $password = $this->input->post('password');
    $res = $this->LoginModel->validateAgentLogin($username, $password);
    if (count($res) > 0) {
      if ($res->is_valid == 1) {
        $newdata = array(
          'agentid'  => $res->agentid,
          'aid'     => $res->id,
          'agentLoggedIn' => TRUE
        );
        $this->session->set_userdata($newdata);
        redirect(base_url('agent'));
      } else {
        redirect(base_url('thankyou'));
      }
    } else {
      $this->session->set_flashdata('error_msg', 'Username or Password is incorrect.');
      redirect(base_url('agent-login'));
    }
  }

  public function logout()
  {
    unset($_SESSION);
    session_destroy();
    redirect(base_url('agent-login'));
  }

  public function Signup()
  {
    $this->load->view('agent/register');
  }
  public function Thankyou()
  {
    $this->load->view('agent/thankyou');
  }

  public function Register()
  {
    //print_r($_POST);print_r($_FILES);die();
    $tbl = 'tbl_agent';
    $n = 6;
    $agentid = uniqid();
    function getPass($n)
    {
      $characters = '123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
      $randomString = '';
      for ($i = 0; $i < $n; $i++) {
        $index = rand(0, strlen($characters) - 1);
        $randomString .= $characters[$index];
      }
      return $randomString;
    }
    $password = getPass($n);
    $arr = array(
      'name' => $this->input->post('name'),
      'email' => $this->input->post('email'),
      'mobile' => $this->input->post('mobile'),
      'company_name' => $this->input->post('company_name'),
      'company_email' => $this->input->post('company_email'),
      'company_mobile' => $this->input->post('company_phone'),
      'company_url' => $this->input->post('company_url'),
      'territory' => $this->input->post('territory'),
      'territory2' => $this->input->post('territory2'),
      'territory3' => $this->input->post('territory3'),
      'territory4' => $this->input->post('territory4'),
      'territory5' => $this->input->post('territory5'),
      'company_addrs_name' => $this->input->post('address_local_name'),
      'company_addrs_country' => $this->input->post('address_local_country'),
      'company_addrs_city' => $this->input->post('address_local_city'),
      'company_addrs_street' => $this->input->post('address_local_street'),
      'company_addrs_pincode' => $this->input->post('address_local_postal'),
      'local_addrs_name' => $this->input->post('address_office_name'),
      'local_addrs_country' => $this->input->post('address_office_country'),
      'local_addrs_city' => $this->input->post('address_office_city'),
      'local_addrs_street' => $this->input->post('address_office_street'),
      'local_addrs_pincode' => $this->input->post('address_office_postal'),
      'mail_addrs_name' => $this->input->post('address_courier_name'),
      'mail_addrs_country' => $this->input->post('address_courier_country'),
      'mail_addrs_city' => $this->input->post('address_courier_city'),
      'mail_addrs_street' => $this->input->post('address_courier_street'),
      'mail_addrs_pincode' => $this->input->post('address_courier_postal'),
      'bank_ach_name' => $this->input->post('bank_holder_name'),
      'bank_ac_number' => $this->input->post('bank_account_number'),
      'bank_address' => $this->input->post('bank_beneficiary_address'),
      'bank_name' => $this->input->post('bank_beneficiary_name'),
      'bank_code' => $this->input->post('bank_swift_code'),
      'agentid' => $agentid,
      'password' => $password,
      'status' => '1',
      'created_at' => date('Y-m-d H:i:s')
    );
    if ($_FILES["picture"]["name"] != '') {
      $fname = "IMG_" . date("Ymd_His");
      $ext = $file_ext = pathinfo($_FILES["picture"]["name"], PATHINFO_EXTENSION);
      $config1['upload_path'] = './assets/uploadFiles/agent/';
      $config1['allowed_types'] = 'gif|jpg|png|jpeg';
      $config1['file_name'] = $fname . '.' . $ext;
      $this->load->library('upload', $config1);
      $this->upload->do_upload('picture');
      $data1 = array('upload_data' => $this->upload->data());
      $arr['imgpath'] = base_url('assets/uploadFiles/agent/') . $data1['upload_data']['file_name'];
      $arr['imgname'] = $data1['upload_data']['file_name'];
    }
    if ($_FILES["company_logo"]["name"] != '') {
      $fname = "IMG_" . date("Ymd_His");
      $ext = $file_ext = pathinfo($_FILES["company_logo"]["name"], PATHINFO_EXTENSION);
      $config1['upload_path'] = './assets/uploadFiles/agent/';
      $config1['allowed_types'] = 'gif|jpg|png|jpeg';
      $config1['file_name'] = $fname . '.' . $ext;
      $this->load->library('upload', $config1);
      $this->upload->do_upload('company_logo');
      $data1 = array('upload_data' => $this->upload->data());
      $arr['company_logopath'] = base_url('assets/uploadFiles/agent/') . $data1['upload_data']['file_name'];
      $arr['company_logo'] = $data1['upload_data']['file_name'];
    }
    $this->mm->addData($arr, $tbl);
    $thisuser = $this->mm->getAllData3('agentid', $agentid, $tbl);
    $rn = mt_rand(1000, 9999);
    $agentid = 'TSA' . $rn . $thisuser->id;
    $aru = array('agentid' => $agentid);
    $this->mm->updateData($aru, $thisuser->id, $tbl);
    $this->session->set_flashdata('smsg', 'Thank you for registering with TUTELAGE STUDY! Your application is under review. You will be notified about your status via e-mail. In the meantime get to know us through our website!');
    redirect(base_url() . 'thankyou');
  }
}
