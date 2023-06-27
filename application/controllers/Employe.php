<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Employe extends CI_Controller
{

  function __construct()
  {
    parent::__construct();
    $this->load->model('MasterModel', 'mm');
    $this->load->helper('url');
    $this->load->library('session');
    $this->load->library('csvimport');
    date_default_timezone_set("Asia/kolkata");
    if (!isset($_SESSION['employeeLoggedIn'])) {
      redirect(base_url('employee-login'));
    }
  }
  public function index()
  {
    $this->load->view('employee/header');
    $this->load->view('employee/index');
    $this->load->view('employee/footer');
  }
  public function Profile()
  {
    $tbl = 'users';
    $id = $this->session->userdata('empid');
    $data['profile'] = $this->mm->getDataById($id, $tbl);
    $this->load->view('employee/header');
    $this->load->view('employee/profile', $data);
    $this->load->view('employee/footer');
  }
  public function UpdateProfile()
  {
    $tbl = 'users';
    $id = $this->session->userdata('empid');
    $arr = array(
      //'name'=>$this->input->post('name'),
      'password' => $this->input->post('password'),
      //'email'=>$this->input->post('email'),
    );
    $this->mm->UpdateData($arr, $id, $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url('employee-profile'));
  }

  public function Task()
  {
    $this->load->view('employee/header');
    $this->load->view('employee/todolist');
    $this->load->view('employee/footer');
  }
  public function report()
  {
    $tbl = 'work_reports';
    if ($this->uri->segment(2) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(3), $tbl);
    }
    $this->load->view('employee/header');
    $this->load->view('employee/report', $data);
    $this->load->view('employee/footer');
  }
  public function addReport()
  {
    $title = $this->input->post('title');
    $task = $this->input->post('task');
    $task_date = $this->input->post('task_date');
    $tbl = 'work_reports';
    $arr = array(
      'empid' => $this->session->userdata('loginid'),
      'title' => $title,
      'task' => $task,
      'task_date' => $task_date,
      'status' => '0',
      'created_on' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
  }
  public function addDailyReport()
  {
    // echo "<pre>";
    // print_r($_FILES);
    // echo "</pre>";
    // echo "<pre>";
    // print_r($_POST);
    // echo "</pre>";
    //die();
    $insert = 0;
    $tbl2 = 'work_reports';
    if (!empty($_FILES['upload_Files']['name'])) {
      $filesCount = count($_FILES['upload_Files']['name']);
      for ($i = 0; $i < $filesCount; $i++) {
        $_FILES['upload_File']['name'] = $_FILES['upload_Files']['name'][$i];
        $_FILES['upload_File']['type'] = $_FILES['upload_Files']['type'][$i];
        $_FILES['upload_File']['tmp_name'] = $_FILES['upload_Files']['tmp_name'][$i];
        $_FILES['upload_File']['error'] = $_FILES['upload_Files']['error'][$i];
        $_FILES['upload_File']['size'] = $_FILES['upload_Files']['size'][$i];
        $uploadPath = './assets/uploadFiles/document/';
        $config['upload_path'] = $uploadPath;
        $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx|mp4|xlsm|xlsb|xltx|xltm|csv|xlsx';
        $this->load->library('upload', $config);
        $this->upload->initialize($config);
        if ($this->upload->do_upload('upload_File')) {
          $fileData = $this->upload->data();
          $uploadData[$i]['imgname'] = $fileData['file_name'];
          //$uploadData[$i]['file_type'] = $_FILES['upload_File']['type'];
          $uploadData[$i]['imgpath'] = base_url('assets/uploadFiles/document/') . $fileData['file_name'];
          $uploadData[$i]['empid'] = $this->session->userdata('loginid');
          $uploadData[$i]['title'] = $this->input->post('title');
          $uploadData[$i]['task'] = $this->input->post('task');
          $uploadData[$i]['task_date'] = $this->input->post('task_date');
          $uploadData[$i]['created_on'] = date("Y-m-d H:i:s");
        }
      }
      if (!empty($uploadData)) {
        //Insert file information into the database
        $insert = $this->mm->insert2($uploadData, $tbl2);

        $statusMsg = $insert ? 'Files uploaded successfully.' : 'Some problem occurred, please try again.';
        $this->session->set_flashdata('smsg', $statusMsg);
      }
    }
    //echo $insert;
    if ($insert == 0) {
      $arr = array(
        'empid' => $this->session->userdata('loginid'),
        'title' => $this->input->post('title'),
        'task' => $this->input->post('task'),
        'task_date' => $this->input->post('task_date'),
        'created_on' => date('Y-m-d H:i:s')
      );
      $this->mm->addData($arr, $tbl2);
      $this->session->set_flashdata('smsg', 'Report submitted.');
    }
    redirect(base_url('employee-report'));
  }
  public function updateDailyReport()
  {
    $tbl = 'work_reports';
    $arr = array(
      'title' => $this->input->post('title'),
      'task' => $this->input->post('task'),
      'task_date' => $this->input->post('task_date')
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url('employee-report'));
  }
  public function asignTask()
  {
    $this->load->view('employee/header');
    $this->load->view('employee/empprofile');
    $this->load->view('employee/footer');
  }

  public function updEmpTab()
  {
    if ($this->input->post('val')) {
      $_SESSION['emp_page_tab'] = $this->input->post('val');
    }
  }
  public function updateField()
  {
    if ($this->input->post('val')) {
      $arr = array($this->input->post('col') => $this->input->post('val'));
      echo $this->mm->updateData($arr, $this->input->post('id'), $this->input->post('tbl'));
    }
  }
  public function addEmpTask()
  {
    $empid = $this->input->post('empid');
    $task = $this->input->post('task');
    $title = $this->input->post('title');
    $task_date = $this->input->post('task_date');
    $tbl = 'to_do_lists';
    $arr = array(
      'asign_by' => $this->session->userdata('loginid'),
      'empid' => $empid,
      'task' => $task,
      'title' => $title,
      'task_date' => $task_date,
      'status' => '0',
      'created_on' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Task addded.');
  }
  public function DeleteAjax()
  {
    if ($this->input->post('id')) {
      echo $this->mm->deleteData($this->input->post('id'), $this->input->post('tbl'));
    }
  }
  public function chats()
  {
    $this->load->view('employee/header');
    $this->load->view('employee/chats');
    $this->load->view('employee/footer');
  }

  public function  addStudentLeads()
  {
    //print_r($_POST);die;
    $tbl = 'tbl_users';
    $arr = array(
      'name' => $this->input->post('name'),
      'father' => $this->input->post('father'),
      'mother' => $this->input->post('mother'),
      'email' => $this->input->post('email'),
      'email2' => $this->input->post('email2'),
      'email3' => $this->input->post('email3'),
      'mobile' => $this->input->post('mobile'),
      'mobile2' => $this->input->post('mobile2'),
      'mobile3' => $this->input->post('mobile3'),
      'city' => $this->input->post('city'),
      'state' => $this->input->post('state'),
      'country' => $this->input->post('country'),
      'pincode' => $this->input->post('pincode'),
      'intrested_course' => $this->input->post('intrested_course'),
      'event' => $this->input->post('event'),
      'lead_type' => $this->input->post('lead_type') == '' ? 'new' : $this->input->post('lead_type'),
      'status' => '1',
      'userid' => $this->session->userdata('empid'),
      'created_on' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Employe/' . $this->uri->segment(3) . '/' . $this->uri->segment(4));
  }
  public function  updateStudentLeads()
  {
    //print_r($_POST);die;
    $tbl = 'tbl_users';
    $arr = array(
      'name' => $this->input->post('name'),
      'father' => $this->input->post('father'),
      'mother' => $this->input->post('mother'),
      'email' => $this->input->post('email'),
      'email2' => $this->input->post('email2'),
      'email3' => $this->input->post('email3'),
      'mobile' => $this->input->post('mobile'),
      'mobile2' => $this->input->post('mobile2'),
      'mobile3' => $this->input->post('mobile3'),
      'city' => $this->input->post('city'),
      'state' => $this->input->post('state'),
      'country' => $this->input->post('country'),
      'pincode' => $this->input->post('pincode'),
      'intrested_course' => $this->input->post('intrested_course'),
      'event' => $this->input->post('event'),
      'lead_type' => $this->input->post('lead_type') == '' ? 'new' : $this->input->post('lead_type')
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully.');
    redirect(base_url() . 'Employe/StudentLeads/' . $this->uri->segment(3));
  }
  public function DeleteStudentLeads()
  {
    $tbl = 'tbl_users';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Employe/StudentLeads/' . $this->uri->segment(4));
  }
  public function uploadCSV()
  {
    $this->mm->uploadData();
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Employe/StudentLeadsForm');
  }
  public function StudentLeadsForm()
  {
    $tbl = 'tbl_users';
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('employee/header');
    $this->load->view('employee/addstudentleads', $data);
    $this->load->view('employee/footer');
  }
  public function StudentLeads()
  {
    $tbl = 'tbl_users';
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('employee/header');
    $this->load->view('employee/leads');
    $this->load->view('employee/footer');
  }
  public function StudentLeads2()
  {
    //print_r($_POST);die();
    if ($_POST) {
      if ($_POST['program'] != '') {
        $data['program'] = $_SESSION['program'] = $_POST['program'];
      } else {
        //unset($_SESSION['program']);
      }
      if ($_POST['state'] != '') {
        $data['state'] = $_SESSION['state'] = $_POST['state'];
      } else {
        //unset($_SESSION['state']);
      }
      if ($_POST['country'] != '') {
        $data['country'] = $_SESSION['country'] = $_POST['country'];
      } else {
        //unset($_SESSION['country']);
      }
      if ($_POST['start_date'] != '') {

        $data['start_date'] = $_SESSION['start_date'] = $_POST['start_date'];
      } else {
        //unset($_SESSION['country']);
      }
      if ($_POST['end_date'] != '') {
        $data['end_date'] = $_SESSION['end_date'] = $_POST['end_date'];
      } else {
        //unset($_SESSION['country']);
      }
      if ($_POST['lead_date'] != '') {
        $data['lead_date'] = $_SESSION['lead_date'] = $_POST['lead_date'];
      } else {
        //unset($_SESSION['country']);
      }


      //print_r($data);
      $_SESSION['page_number'] = '1';
    }
    redirect(base_url() . 'Employe/StudentLeads/' . $this->uri->segment(3));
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
        'lead_type'  => $row["lead_type"] == '' ? 'new' : $row["lead_type"],
        'created_on' => date('Y-m-d H:i:s'),
        'userid' => $this->session->userdata('empid')
      );
    }
    $this->session->set_flashdata('smsg', 'Data import Sucessfully');
    $this->mm->insert($data);
  }
  public function Clear()
  {
    unset($_SESSION[$this->uri->segment(3)]);
    redirect(base_url() . 'Employe/StudentLeads/' . $this->uri->segment(4));
  }
  public function ClearAll()
  {
    unset($_SESSION['program']);
    unset($_SESSION['country']);
    unset($_SESSION['state']);
    unset($_SESSION['start_date']);
    unset($_SESSION['end_date']);
    unset($_SESSION['lead_date']);
    redirect(base_url() . 'Employe/StudentLeads/' . $this->uri->segment(3));
  }
  public function setPageNumber()
  {
    if ($this->input->post('id1')) {
      $_SESSION['page_number'] = $this->input->post('id1');
    } else {
      $_SESSION['page_number'] = '1';
    }
  }
  public function setNumber()
  {
    if ($this->input->post('limit_per_page')) {
      $_SESSION['limit_per_page'] = $this->input->post('limit_per_page');
    } else {
      $_SESSION['limit_per_page'] = '100';
    }
  }
  public function updateMobile()
  {
    if ($this->input->post('mobile')) {
      $arr = array('mobile' => $this->input->post('mobile'));
      echo $this->mm->updateData($arr, $this->input->post('id'), 'tbl_users');
    }
  }
  public function updateCourse()
  {
    if ($this->input->post('course')) {
      $arr = array('intrested_course' => $this->input->post('course'));
      echo $this->mm->updateData($arr, $this->input->post('id'), 'tbl_users');
    }
  }

  public function updateEmail()
  {
    if ($this->input->post('email')) {
      $arr = array('email' => $this->input->post('email'));
      echo $this->mm->updateData($arr, $this->input->post('id'), 'tbl_users');
    }
  }
  public function updateName()
  {
    if ($this->input->post('name')) {
      $arr = array('name' => $this->input->post('name'));
      echo $this->mm->updateData($arr, $this->input->post('id'), 'tbl_users');
    }
  }

  public function updateAll()
  {
    if ($this->input->post('id')) {
      $arr = array(
        'name' => $this->input->post('uname'),
        'father' => $this->input->post('ufather'),
        'email' => $this->input->post('uemail'),
        'mobile' => $this->input->post('umobile'),
        'city' => $this->input->post('ucity'),
        'state' => $this->input->post('ustate'),
        'country' => $this->input->post('ucountry')
      );
      echo $this->mm->updateData($arr, $this->input->post('id'), 'tbl_users');
    }
  }
  public function updateDtl()
  {
    if ($this->input->post('id')) {
      $arr = array(
        'name' => $this->input->post('name'),
        'father' => $this->input->post('father'),
        'mother' => $this->input->post('mother'),
        'email' => $this->input->post('email'),
        'email2' => $this->input->post('email2'),
        'email3' => $this->input->post('email3'),
        'mobile' => $this->input->post('mobile'),
        'mobile2' => $this->input->post('mobile2'),
        'mobile3' => $this->input->post('mobile3'),
        'city' => $this->input->post('city'),
        'state' => $this->input->post('state'),
        'country' => $this->input->post('country'),
        'event' => $this->input->post('event'),
        'intrested_course' => $this->input->post('course')
      );
      echo $this->mm->updateData($arr, $this->input->post('id'), 'tbl_users');
    }
  }
}
