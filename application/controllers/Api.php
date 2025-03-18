<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Api extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->load->model('api_model');
    $this->load->model('MasterModel', 'mm');
    $this->load->library('form_validation');
  }

  function index()
  {
    $data = $this->api_model->fetch_all();
    echo json_encode($data->result_array());
  }

  function insert()
  {
    $this->form_validation->set_rules("first_name", "First Name", "required");
    $this->form_validation->set_rules("last_name", "Last Name", "required");
    $array = array();
    if ($this->form_validation->run()) {
      $data = array(
        'first_name' => trim($this->input->post('first_name')),
        'last_name'  => trim($this->input->post('last_name'))
      );
      $this->api_model->insert_api($data);
      $array = array(
        'success'  => true
      );
    } else {
      $array = array(
        'error'    => true,
        'first_name_error' => form_error('first_name'),
        'last_name_error' => form_error('last_name')
      );
    }
    echo json_encode($array, true);
  }

  function fetch_single()
  {
    if ($this->input->post('id')) {
      $data = $this->api_model->fetch_single_user($this->input->post('id'));
      foreach ($data as $row) {
        $output['first_name'] = $row["first_name"];
        $output['last_name'] = $row["last_name"];
      }
      echo json_encode($output);
    }
  }

  function update()
  {
    $this->form_validation->set_rules("first_name", "First Name", "required");
    $this->form_validation->set_rules("last_name", "Last Name", "required");
    $array = array();
    if ($this->form_validation->run()) {
      $data = array(
        'first_name' => trim($this->input->post('first_name')),
        'last_name'  => trim($this->input->post('last_name'))
      );
      $this->api_model->update_api($this->input->post('id'), $data);
      $array = array(
        'success'  => true
      );
    } else {
      $array = array(
        'error'    => true,
        'first_name_error' => form_error('first_name'),
        'last_name_error' => form_error('last_name')
      );
    }
    echo json_encode($array, true);
  }

  function delete()
  {
    if ($this->input->post('id')) {
      if ($this->api_model->delete_single_user($this->input->post('id'))) {
        $array = array(
          'success' => true
        );
      } else {
        $array = array(
          'error' => true
        );
      }
      echo json_encode($array);
    }
  }
  function insertLead()
  {
    $pd = $_POST;
    foreach ($pd as $key => $value) {
      $data[$key] = $value;
    }
    //echo json_encode($data, true);
    $data['created_at'] = date('Y-m-d H:i:s');
    $this->api_model->insertLead($data);
    $array = array(
      'success'  => true
    );

    echo json_encode($array, true);
  }

  function submitInquiryFromTutelageWeb()
  {
    $tids = $this->mm->getTeamIdsByWhr(['automatic_asign_lead' => 1]);
    $data = [
      'name' => $_POST['name'],
      'email' => $_POST['email'],
      'mobile' => $_POST['c_code'] . $_POST['mobile'],
      'country' => $_POST['nationality'],
      'nationality' => $_POST['nationality'],
      'intrested_course' => $_POST['destination'],
      'event' => $_POST['source'],
      'website' => 'tutelagestudy',
    ];
    $done = $this->api_model->submitTSWLead($data);
    $last_id = $this->db->insert_id();
    if ($tids == true) {
      foreach ($tids as $tid) {
        $arr = [
          'std_id' => $last_id,
          'clr_id' => $tid->id,
          'status' => '1',
        ];
        $this->mm->addData($arr, 'asigned_leads');
      }
    }
    if ($done == true) {
      $array = ['success'  => true];
    } else {
      $array = ['success'  => false];
    }
    echo json_encode($array, true);
  }
  function submitNeetInquiryFromTutelageWeb()
  {
    $tids = $this->mm->getTeamIdsByWhr(['automatic_asign_lead' => 1]);
    $data = [
      'name' => $_POST['name'],
      'email' => $_POST['email'],
      'mobile' => $_POST['mobile'],
      'state' => $_POST['state'],
      'neet_qualified' => $_POST['neet_qualified'],
      'intrested_course' => $_POST['question'],
      'question' => $_POST['question'],
      'source_url' => $_POST['source_path'],
      'event' => $_POST['source'],
      'website' => 'tutelagestudy',
    ];
    $done = $this->api_model->submitTSWLead($data);
    $last_id = $this->db->insert_id();
    if ($tids == true) {
      foreach ($tids as $tid) {
        $arr = [
          'std_id' => $last_id,
          'clr_id' => $tid->id,
          'status' => '1',
        ];
        $this->mm->addData($arr, 'asigned_leads');
      }
    }
    if ($done == true) {
      $array = ['success'  => true];
    } else {
      $array = ['success'  => false];
    }
    echo json_encode($array, true);
  }
  function submitDestinationInquiryFromTutelageWeb()
  {
    $tids = $this->mm->getTeamIdsByWhr(['automatic_asign_lead' => 1]);
    $data = [
      'name' => $_POST['name'],
      'email' => $_POST['email'],
      'mobile' => $_POST['c_code'] . $_POST['mobile'],
      'country' => $_POST['nationality'],
      'nationality' => $_POST['nationality'],
      'intrested_course' => $_POST['destination'],
      'preferred_destination' => $_POST['destination'],
      'source_url' => $_POST['source_path'],
      'event' => $_POST['source'],
      'website' => 'tutelagestudy',
    ];
    $done = $this->api_model->submitTSWLead($data);
    $last_id = $this->db->insert_id();
    if ($tids == true) {
      foreach ($tids as $tid) {
        $arr = [
          'std_id' => $last_id,
          'clr_id' => $tid->id,
          'status' => '1',
        ];
        $this->mm->addData($arr, 'asigned_leads');
      }
    }
    if ($done == true) {
      $array = ['success'  => true];
    } else {
      $array = ['success'  => false];
    }
    echo json_encode($array, true);
  }

  function submitBrochureInquiryFromTutelageWeb()
  {
    $tids = $this->mm->getTeamIdsByWhr(['automatic_asign_lead' => 1]);
    $data = [
      'name' => $_POST['name'],
      'email' => $_POST['email'],
      'mobile' => $_POST['c_code'] . $_POST['mobile'],
      'preferred_destination' => $_POST['destination'],
      'intrested_course' => $_POST['destination'],
      'intrested_university' => $_POST['intrested_university'],
      'source_url' => $_POST['source_url'],
      'event' => $_POST['source'],
      'website' => 'tutelagestudy',
    ];
    $done = $this->api_model->submitTSWLead($data);
    $last_id = $this->db->insert_id();
    if ($tids == true) {
      foreach ($tids as $tid) {
        $arr = [
          'std_id' => $last_id,
          'clr_id' => $tid->id,
          'status' => '1',
        ];
        $this->mm->addData($arr, 'asigned_leads');
      }
    }
    if ($done == true) {
      $array = ['success'  => true];
    } else {
      $array = ['success'  => false];
    }
    echo json_encode($array, true);
  }

  function submitBrochureInquiryFromTutelageWeb2()
  {
    $tids = $this->mm->getTeamIdsByWhr(['automatic_asign_lead' => 1]);
    $data = [
      'name' => $_POST['name'],
      'email' => $_POST['email'],
      'mobile' => $_POST['c_code'] . $_POST['mobile'],
      'preferred_destination' => $_POST['destination'],
      'intrested_course' => $_POST['destination'],
      'intrested_university' => $_POST['intrested_university'],
      'source_url' => $_POST['source_url'],
      'event' => 'Brochure',
      'website' => 'tutelagestudy',
    ];
    $done = $this->api_model->submitTSWLead($data);
    $last_id = $this->db->insert_id();
    if ($tids == true) {
      foreach ($tids as $tid) {
        $arr = [
          'std_id' => $last_id,
          'clr_id' => $tid->id,
          'status' => '1',
        ];
        $this->mm->addData($arr, 'asigned_leads');
      }
    }
    if ($done == true) {
      $array = ['success'  => true];
    } else {
      $array = ['success'  => false];
    }
    echo json_encode($array, true);
  }
  function submitDownloadExamPaperInquiry()
  {
    $tids = $this->mm->getTeamIdsByWhr(['automatic_asign_lead' => 1]);
    $data = [
      'name' => $_POST['name'],
      'email' => $_POST['email'],
      'mobile' => $_POST['mobile'],
      'source_url' => $_POST['source_url'],
      'event' => 'Download Exam Paper',
      'website' => 'tutelagestudy',
    ];
    $done = $this->api_model->submitTSWLead($data);
    $last_id = $this->db->insert_id();
    if ($tids == true) {
      foreach ($tids as $tid) {
        $arr = [
          'std_id' => $last_id,
          'clr_id' => $tid->id,
          'status' => '1',
        ];
        $this->mm->addData($arr, 'asigned_leads');
      }
    }
    if ($done == true) {
      $array = ['success'  => true];
    } else {
      $array = ['success'  => false];
    }
    echo json_encode($array, true);
  }

  function createNewUser()
  {
    $officeBranch = $this->mm->getRowByWhere(['branch_name' => $_POST['officeBranchName']], 'branches');
    $branchId = $officeBranch->id;

    $data = [
      'name' => $_POST['name'],
      'email' => $_POST['email'],
      'mobile' => $_POST['mobile'],
      'role' => $_POST['role'],
      'loginid' => $_POST['loginid'],
      'password' => $_POST['password'],
      'new_applicant' => $_POST['new_applicant'],
      'branch_id' => $branchId,
      'status' => '1',
    ];
    $done = $this->api_model->createNewUser($data);
    $user_id = $this->db->insert_id();



    $asignBranchArr = [
      'user_id' => $user_id,
      'office_branch_id' => $branchId,
    ];
    $this->mm->addData($asignBranchArr, 'asign_branches');

    $default_department_ids = $this->mm->get_default_department_ids();
    foreach ($default_department_ids as $department_id) {
      $data = array(
        'user_id' => $user_id,
        'department_id' => $department_id
      );
      $this->db->insert('asign_departments', $data);
    }

    if ($done == true) {
      $array = ['success'  => true];
    } else {
      $array = ['success'  => false];
    }
    echo json_encode($array, true);
  }

  function fromWeb()
  {
    $tids = $this->mm->getTeamIdsByWhr(['automatic_asign_lead' => 1]);
    $data = [
      'name' => $_POST['name'],
      'email' => $_POST['email'],
      'mobile' => $_POST['c_code'] . $_POST['mobile'],
      'nationality' => $_POST['nationality'],
      'preferred_destination' => $_POST['destination'],
      'neet_qualified' => $_POST['neet_qualified'],
      'intrested_course' => $_POST['question'],
      'question' => $_POST['question'],
      'source_url' => $_POST['source_url'],
      'event' => 'Tutelage Study',
    ];
    $done = $this->api_model->submitTSWLead($data);
    $last_id = $this->db->insert_id();
    if ($tids == true) {
      foreach ($tids as $tid) {
        $arr = [
          'std_id' => $last_id,
          'clr_id' => $tid->id,
          'status' => '1',
        ];
        $this->mm->addData($arr, 'asigned_leads');
      }
    }
    if ($done == true) {
      $array = ['success'  => true];
    } else {
      $array = ['success'  => false];
    }
    echo json_encode($array, true);
  }
}
