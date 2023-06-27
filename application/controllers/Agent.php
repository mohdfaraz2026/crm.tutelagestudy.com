<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Agent extends CI_Controller
{

  function __construct()
  {
    parent::__construct();
    $this->load->model('MasterModel', 'mm');
    $this->load->library('pagination');
    $this->load->helper('text');
    $this->load->helper('url');
    $this->load->library('session');
    $this->load->library('csvimport');
    date_default_timezone_set("Asia/kolkata");
    if (!isset($_SESSION['agentLoggedIn'])) {
      redirect(base_url('agent-login'));
    }
  }
  public function index()
  {
    $this->load->view('agent/header');
    $this->load->view('agent/index');
    $this->load->view('agent/footer');
  }
  public function ContactDetail()
  {
    $aid = $this->session->userdata('aid');
    $data['agentd'] = $this->mm->getAllData3('id', $aid, 'tbl_agent');
    $this->load->view('agent/header');
    $this->load->view('agent/contactdetail', $data);
    $this->load->view('agent/footer');
  }
  public function AgentDocument()
  {
    $aid = $this->session->userdata('aid');
    $data['agentd'] = $this->mm->getAllData3('id', $aid, 'tbl_agent');
    $this->load->view('agent/header');
    $this->load->view('agent/agent-documents', $data);
    $this->load->view('agent/footer');
  }
  public function Downloads()
  {
    $aid = $this->session->userdata('aid');
    $data['agentd'] = $this->mm->getAllData3('id', $aid, 'tbl_agent');
    $this->load->view('agent/header');
    $this->load->view('agent/downloads', $data);
    $this->load->view('agent/footer');
  }

  public function BrochureRequest()
  {
    $aid = $this->session->userdata('aid');
    $data['agentd'] = $this->mm->getAllData3('id', $aid, 'tbl_agent');
    $this->load->view('agent/header');
    $this->load->view('agent/brochure-request', $data);
    $this->load->view('agent/footer');
  }
  public function SendBrochureRequest()
  {
    //print_r($_POST);die();
    $tbl = 'tbl_brochurerequest';
    $arr = array(
      'agentid' => $this->session->userdata('agentid'),
      'qty' => $this->input->post('qty'),
      'name' => $this->input->post('name'),
      'country' => $this->input->post('country'),
      'city' => $this->input->post('city'),
      'street' => $this->input->post('street'),
      'pincode' => $this->input->post('pincode'),
      'status' => 1,
      'created_on' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Request submitted Sucessfully.');
    redirect(base_url('brochure-request'));
  }


  public function uploadDoc()
  {
    $tbl = 'tbl_agentdoc';
    $arr = array(
      'title' => $this->input->post('title'),
      'agentid' => $this->session->userdata('agentid'),
      'created_on' => date('Y-m-d H:i:s')
    );
    if ($_FILES["files"]["name"] != '') {
      $fname = $this->session->userdata('agentid') . "_" . date("Ymd_His");
      $ext = $file_ext = pathinfo($_FILES["files"]["name"], PATHINFO_EXTENSION);
      $config1['upload_path'] = './assets/uploadFiles/agent/';
      $config1['allowed_types'] = 'gif|jpg|png|jpeg';
      $config1['file_name'] = $fname . '.' . $ext;

      $this->load->library('upload', $config1);
      $this->upload->do_upload('files');
      $data1 = array('upload_data' => $this->upload->data());
      $arr['imgpath'] = base_url('assets/uploadFiles/agent/') . $data1['upload_data']['file_name'];
      $arr['imgname'] = $data1['upload_data']['file_name'];
    }
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Document uploaded Sucessfully.');
    redirect(base_url('agent-documents'));
  }

  public function checkPasswordOld()
  {
    if ($this->input->post('oldpass')) {
      $where = array(
        'password' => $this->input->post('oldpass'),
        'agentid' => $this->session->userdata('agentid')
      );
      echo $this->mm->getCount($where, 'tbl_agent');
    }
  }
  public function updAgentPass()
  {
    if ($this->input->post('cnewpass')) {
      $arr = array(
        'password' => $this->input->post('cnewpass')
      );
      if ($this->mm->updateData($arr, $this->session->userdata('aid'), 'tbl_agent') == true) {
        $this->session->set_flashdata('smsg', 'Password changed Sucessfully.');
        return true;
      }
    }
  }
  public function AgentStudent()
  {
    $aid = $this->session->userdata('aid');
    $data['agentd'] = $this->mm->getAllData3('id', $aid, 'tbl_agent');
    $this->load->view('agent/header');
    $this->load->view('agent/your-students', $data);
    $this->load->view('agent/footer');
  }
  public function  addStudentLeads()
  {
    //print_r($_POST);die;
    $tbl = 'leads';
    $arr = array(
      'name' => $this->input->post('name'),
      'father' => $this->input->post('father'),
      'mother' => $this->input->post('mother'),
      'email' => $this->input->post('email'),
      'mobile' => $this->input->post('mobile'),
      'city' => $this->input->post('city'),
      'state' => $this->input->post('state'),
      'country' => $this->input->post('country'),
      'intrested_course' => $this->input->post('intrested_course'),
      'lead_type' => 'agent',
      'userid' => $this->session->userdata('agentid'),
      'created_on' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url('your-students'));
  }
  public function emailCheck()
  {
    if ($this->input->post('email')) {
      $arr = array(
        'email' => $this->input->post('email')
      );
      echo $this->mm->getCount($arr, 'leads');
    }
  }
  public function mobileCheck()
  {
    if ($this->input->post('mobile')) {
      $arr = array(
        'mobile' => $this->input->post('mobile')
      );
      echo $this->mm->getCount($arr, 'leads');
    }
  }
  public function import()
  {
    $file_data = $this->csvimport->get_array($_FILES["csv_file"]["tmp_name"]);
    foreach ($file_data as $row) {
      $data[] = array(
        'name' =>  $row["name"],
        'father' =>  $row["father"],
        'mother' => $row["mother"],
        'email'  => $row["email"],
        'email2' =>  $row["email2"],
        'email3' => $row["email3"],
        'mobile' => $row["mobile"],
        'mobile2'  => $row["mobile2"],
        'mobile3'  => $row["mobile3"],
        'city' => $row["city"],
        'state'  => $row["state"],
        'country'  => $row["country"],
        'pincode'  => $row["pincode"],
        'intrested_course' => $row["course"],
        'event'  => $row["source"],
        'lead_type'  => 'agent',
        'userid' => $this->session->userdata('agentid'),
        'created_on' => date('Y-m-d H:i:s')
      );
    }
    $this->session->set_flashdata('smsg', 'Data import Sucessfully');
    $this->mm->insert($data);
  }
}
