<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Franchise extends CI_Controller
{

  function __construct()
  {
    parent::__construct();
    $this->load->model('MasterModel', 'mm');
    $this->load->model('FranchiseModel', 'fm');
    $this->load->helper('url');
    $this->load->library('session');
    $this->load->library('csvimport');
    date_default_timezone_set("Asia/kolkata");
    if (!isset($_SESSION['franchiseLoggedIn'])) {
      redirect(base_url('FranchiseLogin/login'));
    }
  }
  public function generateId2($pre, $tbl)
  {
    $totalR = $this->mm->getCount(array('role' => 'uni'), $tbl);
    $totalR = $totalR + 999;
    $randomString = rand(100, $totalR);
    $lgid = $pre . $randomString;
    $where = array('username' => $lgid, 'role' => 'uni');
    $clgid = $this->mm->getCount($where, $tbl);
    if ($clgid > 0) {
      $this->generateId2($pre, $tbl);
    } else {
      return $lgid;
    }
  }
  public function generatePass($n)
  {
    $characters = '0123456789abcdefghijklmnpqrstuvwxyz';
    $randomString = '';
    for ($i = 0; $i < $n; $i++) {
      $index = rand(0, strlen($characters) - 1);
      $randomString .= $characters[$index];
    }
    return $randomString;
  }
  public function slugify3($text)
  {
    //$text = $this->input->post('text');
    // Swap out Non "Letters" with a -
    $text = preg_replace('/[^\\pL\d]+/u', '-', $text);
    // Trim out extra -'s
    $text = trim($text, '-');
    // Convert letters that we have left to the closest ASCII representation
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    // Make text lowercase
    $text = strtolower($text);
    // Strip out anything we haven't been able to convert
    $text = preg_replace('/[^-\w]+/', '', $text);
    return $text;
  }
  public function Profile()
  {
    $id = $this->session->userdata('userid');
    $data['profile'] = $this->mm->getUserDetails($id);
    //print_r($data);die();
    $this->load->view('franchise/header');
    $this->load->view('franchise/profile', $data);
    $this->load->view('franchise/footer');
  }
  public function UpdateProfile()
  {
    $tbl = 'users';
    $id = $this->session->userdata('userid');
    $arr = array(
      'name' => $this->input->post('name'),
      'password' => $this->input->post('password'),
      'email' => $this->input->post('email'),
    );
    $this->mm->UpdateData($arr, $id, $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'franchise/Profile');
  }

  public function ChangeStatus()
  {
    $id = $this->uri->segment('3');
    $sts = $this->uri->segment('4');
    $tbl = $this->uri->segment('5');
    $this->mm->ChangeStatus($id, $sts, $tbl);
    $this->session->set_flashdata('smsg', 'Status updated Sucessfully');
    redirect(base_url('franchise/' . $this->uri->segment('6') . '/' . $this->uri->segment('7')));
  }


  public function index()
  {
    $this->load->view('franchise/header');
    $this->load->view('franchise/index');
    $this->load->view('franchise/footer');
  }


  public function fetch_subject()
  {
    if ($this->input->post('sgid')) {
      echo $this->mm->fetch_subject($this->input->post('sgid'));
    }
  }
  public function fetch_course()
  {
    if ($this->input->post('sid')) {
      echo $this->mm->fetch_course($this->input->post('sid'));
    }
  }

  public function Delete()
  {
    $tbl = $this->uri->segment('3');
    $res = $this->mm->emptyTable($tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    if ($tbl == 'tbl_subjectgroup') {
      redirect(base_url() . 'franchise/Delete/tbl_subject/' . $this->uri->segment(4));
    }
    if ($tbl == 'tbl_subject') {
      redirect(base_url() . 'franchise/Delete/tbl_courses/' . $this->uri->segment(4));
    }
    redirect(base_url() . 'franchise/' . $this->uri->segment(4));
  }

  public function  addStudentLeads()
  {
    //print_r($_POST);die;
    $tbl = 'tbl_users';
    $arr = array(
      'userid' => $this->session->userdata('userid'),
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
      'created_on' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $last_id = $this->db->insert_id();
    if (!empty($this->input->post('comment'))) {
      $arr2 = array(
        'userid' => $this->session->userdata('userid'),
        'std_id' => $last_id,
        'comment' => $this->input->post('comment'),
        'created_on ' => date('Y-m-d H:i:s')
      );
      $this->mm->addData($arr2, 'tbl_comment');
    }
    $arr3 = array(
      'clr_id' => $this->session->userdata('userid'),
      'std_id' => $last_id,
      'lead_type' => $this->input->post('lead_type') == '' ? 'new' : $this->input->post('lead_type'),
      'status' => 1,
      'created_on ' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr3, 'asigned_leads');
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url('franchise/add-leads'));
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
      'lead_type' => $this->input->post('lead_type')
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully.');
    redirect(base_url('franchise/add-leads'));
  }
  public function DeleteStudentLeads()
  {
    $tbl = 'tbl_users';
    $id = $this->uri->segment('3');
    $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url('franchise/StudentLeads/' . $this->uri->segment(4)));
  }
  // public function DeleteDocument(){
  // 	$tbl = 'tbl_studentdocument';
  // 	$id= $this->uri->segment('3');
  // 	$img= $this->uri->segment('5');
  // 	$res=$this->mm->deleteDataImg2($id,$img,$tbl);
  // 	$this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
  // 	redirect(base_url().'franchise/Communication/'.$this->uri->segment(4));
  // }
  public function uploadCSV()
  {
    $this->mm->uploadData();
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'franchise/StudentLeadsForm');
  }
  public function StudentLeadsForm()
  {
    $tbl = 'tbl_users';
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('franchise/header');
    $this->load->view('franchise/addstudentleads', $data);
    $this->load->view('franchise/footer');
  }
  public function StudentLeads()
  {

    $this->load->view('franchise/header');
    $this->load->view('franchise/studentleads');
    $this->load->view('franchise/footer');
  }
  public function StudentLeads2()
  {
    //print_r($_POST);die();
    if ($_POST) {
      if ($_POST['program'] != '') {
        $data['program'] = $_SESSION['program'] = $_POST['program'];
      }
      if ($_POST['website'] != '') {
        $data['website'] = $_SESSION['website'] = $_POST['website'];
      }
      if ($_POST['country'] != '') {
        $data['country'] = $_SESSION['country'] = $_POST['country'];
      }
      if ($_POST['start_date'] != '') {
        $data['start_date'] = $_SESSION['start_date'] = $_POST['start_date'];
      }
      if ($_POST['end_date'] != '') {
        $data['end_date'] = $_SESSION['end_date'] = $_POST['end_date'];
      }
      if ($_POST['source'] != '') {
        $data['source'] = $_SESSION['source'] = $_POST['source'];
      }
      if ($_POST['followup_date'] != '') {
        $data['followup_date'] = $_SESSION['followup_date'] = $_POST['followup_date'];
      }
      if ($_POST['comment_date'] != '') {
        $_SESSION['comment_date'] = $_POST['comment_date'];
      }
      if ($_POST['reminder_date'] != '') {
        $_SESSION['reminder_date'] = $_POST['reminder_date'];
      }
      //print_r($data);
      $_SESSION['page_number'] = '1';
    }
    redirect(base_url() . 'franchise/StudentLeads/' . $this->uri->segment(3));
  }
  public function NotRelevant()
  {
    $this->load->view('franchise/header');
    $this->load->view('franchise/notrelevant');
    $this->load->view('franchise/footer');
  }


  public function Communication()
  {
    $this->load->view('franchise/header');
    $this->load->view('franchise/communication');
    $this->load->view('franchise/footer');
  }

  public function  SendReply()
  {
    $tbl = 'tbl_chats';
    $sndr = explode('|', $this->input->post('senderemail'));
    $sender_name = $sndr[0];
    $sender_email = $sndr[1];
    $arr = array(
      'enq_id' => $this->uri->segment(3),
      'msg' => $this->input->post('p'),
      'sender' => $this->session->userdata('userid'),
      'senddate' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    if ($this->input->post('pleadtype') == 'new') {
      $arr2 = array(
        'lead_type' => 'ongoing'
      );
      $this->mm->updateData2($arr2, $this->uri->segment(3), 'asigned_leads');
    }
    $arr3 = array(
      'program' => $this->input->post('sg'),
      'egreeting' => $this->input->post('egreeting'),
      'greetname' => $this->input->post('greetname'),
      'email' => $this->input->post('email'),
      'p' => $this->input->post('p'),
      'postsignature' => $this->input->post('postsignature'),
      'senderemail' => $this->input->post('senderemail'),
      'pmobile' => $this->input->post('pmobile')
    );
    //print_r($_POST);die;
    if (!empty($this->input->post('email'))) {
      $atf = explode(',', $this->input->post('pattachfile'));
      // send mail
      $config = array(
        'mailtype' => 'html',
        'charset'  => 'utf-8',
        'priority' => '1'
      );

      $dataMail = $arr3;

      $this->email->initialize($config);
      $this->email->from($sender_email, $sender_name);
      $this->email->to($this->input->post('email'));
      $this->email->subject($this->input->post('mailsubject'));
      $message = $this->load->view('mailTemplate/replyemail', $dataMail, TRUE);
      $this->email->message($message);
      foreach ($atf as $atf) {
        $this->email->attach($atf);
      }
      $this->email->send();
    }
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'franchise/Communication/' . $this->uri->segment(3) . '/' . $this->uri->segment(4));
  }
  public function fetch_template()
  {
    if ($this->input->post('sgid')) {
      echo $this->mm->fetch_template($this->input->post('sgid'));
    }
  }
  public function fetch_template2()
  {
    if ($this->input->post('sgid')) {
      echo $this->mm->fetch_template2($this->input->post('sgid'));
    }
  }
  public function fetch_template3()
  {
    if ($this->input->post('sgid')) {
      echo $this->mm->fetch_template3($this->input->post('sgid'));
    }
  }

  public function MoveTo()
  {
    //print_r($_POST);die();
    $tbl = 'asigned_leads';
    if ($this->input->post('lead_type')) {
      $arr = array(
        'lead_type' => $this->input->post('lead_type')
      );
      $id = $this->input->post('id');
    } else {
      $arr = array(
        'lead_type' => $this->uri->segment(5)
      );
      $id = $this->uri->segment(4);
    }
    $this->mm->updateData2($arr, $id, $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'franchise/StudentLeads/' . $this->uri->segment(3));
  }
  public function MoveTo3()
  {
    //print_r($_POST);die();
    $tbl = 'asigned_leads';

    $arr = array(
      'lead_type' => $this->uri->segment(5)
    );
    $id = $this->uri->segment(4);

    $this->mm->updateData2($arr, $id, $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'franchise/Communication/' . $this->uri->segment(3));
  }
  public function MoveTo2()
  {
    //print_r($_POST);die();
    $tbl = 'tbl_users';

    $arr = array(
      'lead_type' => $this->input->post('lead_type')
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'franchise/StudentLeads/' . $this->uri->segment(3));
  }
  public function MarkAs()
  {
    $tbl = 'tbl_users';

    $arr = array(
      'called' => $this->uri->segment(4)
    );
    $this->mm->updateData($arr, $this->uri->segment(3), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'franchise/' . $this->uri->segment(5) . '/' . $this->uri->segment(6));
  }
  public function MarkAs2()
  {
    $tbl = 'tbl_users';

    $arr = array(
      'wapp' => $this->uri->segment(4)
    );
    $this->mm->updateData($arr, $this->uri->segment(3), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'franchise/' . $this->uri->segment(5) . '/' . $this->uri->segment(6));
  }
  public function import()
  {
    $file_data = $this->csvimport->get_array($_FILES["csv_file"]["tmp_name"]);
    foreach ($file_data as $row) {
      $arr = [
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
        'intrested_course' => $row["intrested_course"],
        'approximate_budget' => $row["approximate_budget"],
        'neet_qualified' => $row["neet_qualified"],
        'event'  => $row["source"],
        'lead_type'  => $row["lead-type"] == '' ? 'new' : $this->slugify3($row["lead-type"]),
        'created_on' => date('Y-m-d H:i:s'),
        'userid' => $this->session->userdata('userid'),
        'asign' => 1
      ];
      $this->mm->addData($arr, 'tbl_users');
      $std_id = $this->db->insert_id();
      $arr2 = [
        'std_id' =>  $std_id,
        'userid' =>  $this->session->userdata('userid'),
        'comment' =>  $row["comment"],
      ];
      if ($row["comment"] != '') {
        $this->mm->addData($arr2, 'tbl_comment');
      }
    }
    //$this->mm->insert($data);
    $ids = $this->mm->getAllData7(array('userid' => $this->session->userdata('userid'), 'asign' => 1), 'tbl_users');
    foreach ($ids as $row) {
      $web = array(
        'clr_id' => $this->session->userdata('userid'),
        'std_id' => $row->id
      );
      $checkAsignedLead = $this->mm->getCount($web, 'asigned_leads');
      if ($checkAsignedLead == 0) {
        $tbl = 'asigned_leads';
        $arr = array(
          'std_id' => $row->id,
          'clr_id' => $this->session->userdata('userid'),
          'lead_type' => $row->lead_type,
          'status' => '1',
          'created_on' => date('Y-m-d H:i:s')
        );
        $this->mm->addData($arr, 'asigned_leads');
      }
      $this->mm->updateData(array('asign' => 0), $row->id, 'tbl_users');
    }
    $this->session->set_flashdata('smsg', 'Data import Sucessfully');
    //redirect(base_url('Franchise/StudentLeads/new'));	
  }

  public function AddReminder()
  {
    //print_r($_POST);die();
    $tbl = 'tbl_reminder';
    $arr = array(
      'userid' => $this->session->userdata('userid'),
      'std_id' => $this->input->post('id'),
      'followup' => $this->input->post('followup'),
      'comment' => $this->input->post('comment'),
      'status' => '0',
      'created_on' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->mm->updateDataWhere(array('id' => $this->input->post('id')), array('reminder_date' => $this->input->post('followup')), 'tbl_users');
    $this->session->set_flashdata('smsg', 'Reminder set Sucessfully.');
    redirect(base_url() . 'franchise/' . $this->uri->segment(3) . '/' . $this->uri->segment(4));
  }
  public function Reminder()
  {
    $this->load->view('franchise/header');
    $this->load->view('franchise/reminder');
    $this->load->view('franchise/footer');
  }
  public function deleteReminder()
  {
    $tbl = 'tbl_reminder';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'franchise/' . $this->uri->segment(4) . '/' . $this->uri->segment(5));
  }

  public function leadtype()
  {
    $tbl = 'tbl_leadtype';
    $where = array('userid' => $this->session->userdata('userid'));
    $data['leadtype'] = $this->mm->getAllData7($where, $tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('franchise/header');
    $this->load->view('franchise/leadtype', $data);
    $this->load->view('franchise/footer');
  }
  public function addleadtype()
  {
    $slug = $this->slugify3($this->input->post('title'));
    $tbl = 'tbl_leadtype';
    $arr = array(
      'userid' => $this->session->userdata('userid'),
      'title' => trim(preg_replace('/\s+/', ' ', $this->input->post('title'))),
      'slug' => $slug,
      'status' => '1',
      'created_on' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'franchise/leadtype/');
  }
  public function updateleadtype()
  {
    function slugify($text)
    {
      // Swap out Non "Letters" with a -
      $text = preg_replace('/[^\\pL\d]+/u', '-', $text);

      // Trim out extra -'s
      $text = trim($text, '-');

      // Convert letters that we have left to the closest ASCII representation
      $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);

      // Make text lowercase
      $text = strtolower($text);

      // Strip out anything we haven't been able to convert
      $text = preg_replace('/[^-\w]+/', '', $text);

      return $text;
    }
    $oldlt = $this->mm->getDataById($this->input->post('id'), 'tbl_leadtype');
    $oldltype = $oldlt->slug;
    $slug = slugify($this->input->post('title'));
    $tbl = 'tbl_leadtype';
    $arr = array(
      'title' => trim(preg_replace('/\s+/', ' ', $this->input->post('title'))),
      'slug' => $slug
    );

    $upd = $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    if ($upd == true) {
      $arr2 = array('lead_type' => $slug);
      $whr = array(
        'lead_type' => $oldltype,
        'clr_id' => $this->session->userdata('userid')
      );
      $this->mm->updateDataWhere($whr, $arr2, 'asigned_leads');
    }
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'franchise/leadtype/');
  }
  public function deleteleadtype()
  {
    $tbl = 'tbl_leadtype';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'franchise/leadtype');
  }
  public function Clear()
  {
    unset($_SESSION[$this->uri->segment(3)]);
    redirect(base_url() . 'franchise/StudentLeads/' . $this->uri->segment(4));
  }
  public function ClearAll()
  {
    unset($_SESSION['program']);
    unset($_SESSION['country']);
    unset($_SESSION['website']);
    unset($_SESSION['source']);
    unset($_SESSION['start_date']);
    unset($_SESSION['end_date']);
    unset($_SESSION['followup_date']);
    unset($_SESSION['comment_date']);
    unset($_SESSION['reminder_date']);
    redirect(base_url() . 'franchise/StudentLeads/' . $this->uri->segment(3));
  }

  public function franchise()
  {
    $n = 6;
    function getName($n)
    {
      $characters = '0123456789';
      $randomString = '';

      for ($i = 0; $i < $n; $i++) {
        $index = rand(0, strlen($characters) - 1);
        $randomString .= $characters[$index];
      }

      return 'CR' . $randomString;
    }
    $loginid = getName($n);
    $where = array('loginid' => $loginid,);
    $tbl = 'users';
    $loginidc = $this->mm->getCount($where, $tbl);
    if ($loginidc == 1) {
      redirect(base_url() . 'franchise/franchise/');
    } else {
      $data['grloginid'] = $loginid;
    }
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
    $data['grpassword'] = getPass(8);
    $data['franchise'] = $this->mm->getAllData($tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('franchise/header');
    $this->load->view('franchise/franchise', $data);
    $this->load->view('franchise/footer');
  }

  public function Asign()
  {
    //print_r($_POST);die();
    $tbl = 'asigned_leads';
    foreach ($this->input->post('students') as $std) {
      $arr = array(
        'clr_id' => $this->input->post('id'),
        'std_id' => $std,
        'status' => '1',
        'created_on' => date('Y-m-d H:i:s')
      );

      $this->mm->addData($arr, $tbl);
    }

    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'franchise/franchise/');
  }
  public function Universities()
  {
    $tbl = 'tbl_asignbrochure';
    $where = array('userid' => $this->session->userdata('userid'));
    $data['alluni'] = $this->mm->getAllData7($where, $tbl);
    $this->load->view('franchise/header');
    $this->load->view('franchise/universities', $data);
    $this->load->view('franchise/footer');
  }
  public function AddComment()
  {
    //print_r($_POST);die();
    $tbl = 'tbl_comment';
    $arr = array(
      'userid' => $this->session->userdata('userid'),
      'std_id' => $this->input->post('id'),
      'followup' => $this->input->post('followup'),
      'comment' => $this->input->post('comment'),
      'status' => '0',
      'created_on' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->mm->updateDataWhere(array('id' => $this->input->post('id')), array('comment_date' => date('Y-m-d')), 'tbl_users');
    $this->session->set_flashdata('smsg', 'Comment added Sucessfully.');
    redirect(base_url() . 'franchise/' . $this->uri->segment(3) . '/' . $this->uri->segment(4));
  }
  public function Comment()
  {
    $this->load->view('franchise/header');
    $this->load->view('franchise/comment');
    $this->load->view('franchise/footer');
  }
  public function deleteComment()
  {
    $tbl = 'tbl_comment';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'franchise/' . $this->uri->segment(4));
  }
  public function Test()
  {
    error_reporting(0);
    $formSubmit = $this->input->post('btn_delete1');
    if ($formSubmit == 'delete') {
      //print_r($_POST['selected_id']);die();
      $ids = $_POST['selected_id'];
      // $all_id = array();
      // 	foreach($_POST['selected_id'] as $row){
      //  		$all_id[] = $row;
      //  	}
      //  	$all_idimp = implode(",",$all_id);
      // $ids = explode(",", $all_idimp);
      // echo '<br>';
      //print_r($ids);
      $tbl = 'tbl_users';
      $res = $this->mm->deleteBulk($ids, $tbl);
      if ($res == true) {
        $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
      } else {
        $this->session->set_flashdata('emsg', 'Record not deleted. Error...');
      }
      redirect(base_url() . 'franchise/StudentLeads/' . $this->uri->segment(3));
    }
    if ($formSubmit == 'view') {
      $col = 'id';
      $ids = $_POST['selected_id'];
      $tbl = 'tbl_users';
      $data['alllead'] = $this->mm->getWhereIn($col, $ids, $tbl);
      //print_r($data['alllead']);die();
      $this->load->view('franchise/header');
      $this->load->view('franchise/bulkemail', $data);
      $this->load->view('franchise/footer');
    }
    if ($formSubmit == 'asign') {
      $col = 'id';
      $ids = $_POST['selected_id'];
      $tbl = 'tbl_users';
      $data['alllead'] = $this->mm->getWhereIn($col, $ids, $tbl);
      //print_r($data['alllead']);die();
      $this->load->view('franchise/header');
      $this->load->view('franchise/asign', $data);
      $this->load->view('franchise/footer');
    }
    if ($formSubmit == 'moveto') {
      $col = 'id';
      $ids = $_POST['selected_id'];
      $tbl = 'tbl_users';
      $data['alllead'] = $this->mm->getWhereIn($col, $ids, $tbl);
      //print_r($data['alllead']);die();
      $this->load->view('franchise/header');
      $this->load->view('franchise/moveto', $data);
      $this->load->view('franchise/footer');
    }
    if ($formSubmit == 'markcall') {
      $ids = $_POST['selected_id'];
      foreach ($ids as $rowid) {
        $rowid = $rowid;
        $tbl = 'tbl_users';
        $arr = array(
          'called' => '1'
        );
        $this->mm->updateData($arr, $rowid, $tbl);
      }
      $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
      redirect(base_url() . 'franchise/StudentLeads/' . $this->uri->segment(3));
    }
    if ($formSubmit == 'marknotcall') {
      $ids = $_POST['selected_id'];
      foreach ($ids as $rowid) {
        $rowid = $rowid;
        $tbl = 'tbl_users';
        $arr = array(
          'called' => '0'
        );
        $this->mm->updateData($arr, $rowid, $tbl);
      }
      $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
      redirect(base_url() . 'franchise/StudentLeads/' . $this->uri->segment(3));
    }
    if ($formSubmit == 'wapp') {
      $ids = $_POST['selected_id'];
      foreach ($ids as $rowid) {
        $rowid = $rowid;
        $tbl = 'tbl_users';
        $arr = array(
          'wapp' => '1'
        );
        $this->mm->updateData($arr, $rowid, $tbl);
      }
      $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
      redirect(base_url() . 'franchise/StudentLeads/' . $this->uri->segment(3));
    }
    if ($formSubmit == 'uwapp') {
      $ids = $_POST['selected_id'];
      foreach ($ids as $rowid) {
        $rowid = $rowid;
        $tbl = 'tbl_users';
        $arr = array(
          'wapp' => '0'
        );
        $this->mm->updateData($arr, $rowid, $tbl);
      }
      $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
      redirect(base_url() . 'franchise/StudentLeads/' . $this->uri->segment(3));
    }
  }
  public function  SendBulkEmail()
  {
    //print_r($_POST);die();

    $id = explode(',', $this->input->post('ids'));
    array_pop($id);
    //print_r($id);die();
    foreach ($id as $rowid) {
      $rowid = $rowid;
      $ts = 'tbl_users';
      $stud = $this->mm->getDataById($rowid, $ts);
      //print_r($stud);
      $tbl = 'tbl_chats';
      $arr = array(
        'enq_id' => $rowid,
        'msg' => $this->input->post('p'),
        'sender' => 'admin',
        'senddate' => date('Y-m-d H:i:s')
      );
      $this->mm->addData($arr, $tbl);

      if ($stud->lead_type == 'new') {
        $arr2 = array(
          'lead_type' => 'ongoing'
        );
        $this->mm->updateData($arr2, $stud->id, 'tbl_users');
      }
      $arr3 = array(
        'program' => $this->input->post('sg'),
        'egreeting' => $this->input->post('egreeting'),
        'greetname' => $stud->name,
        'email' => $stud->email,
        'p' => $this->input->post('p'),
        'postsignature' => $this->input->post('postsignature'),
        'senderemail' => $this->input->post('senderemail'),
        'pmobile' => $stud->mobile
      );
      if (!empty($stud->email)) {
        // send mail
        $config = array(
          'mailtype' => 'html',
          'charset'  => 'utf-8',
          'priority' => '1'
        );

        $dataMail = $arr3;

        $this->email->initialize($config);
        $this->email->from($this->input->post('senderemail'), "Aman Ahlawat");
        $this->email->to($stud->email);
        $this->email->subject('Aman Ahlawat');
        $message = $this->load->view('mailTemplate/replyemail', $dataMail, TRUE);
        $this->email->message($message);
        $this->email->send();
      }
    }

    $this->session->set_flashdata('smsg', 'Email sent Succesfully.');
    redirect(base_url() . 'franchise/StudentLeads/' . $this->uri->segment(3));
  }

  public function  AsignLead()
  {
    //print_r($_POST);die();
    $id = explode(',', $this->input->post('ids'));
    array_pop($id);
    //print_r($id);die();
    foreach ($id as $rowid) {
      $rowid = $rowid;
      $tbl = 'asigned_leads';
      $arr = array(
        'std_id' => $rowid,
        'clr_id' => $this->input->post('clr_id'),
        'status' => '1',
        'created_on' => date('Y-m-d H:i:s')
      );
      $this->mm->addData($arr, $tbl);
    }

    $this->session->set_flashdata('smsg', 'Leads asigned Succesfully.');
    redirect(base_url() . 'franchise/StudentLeads/' . $this->uri->segment(3));
  }

  public function  MoveLeads()
  {
    //print_r($_POST);die();
    $id = explode(',', $this->input->post('ids'));
    array_pop($id);
    //print_r($id);die();
    foreach ($id as $rowid) {
      $rowid = $rowid;
      $tbl = 'asigned_leads';
      $arr = array(
        'lead_type' => $this->input->post('lead_type')
      );
      $this->mm->updateData2($arr, $rowid, $tbl);
    }
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'franchise/StudentLeads/' . $this->uri->segment(3));
  }
  // public function setNumber(){
  // if($this->input->post('limit_per_page')){
  // 	$_SESSION['limit_per_page'] = $this->input->post('limit_per_page');
  // }else{
  // 	$_SESSION['limit_per_page'] = '100';
  // }
  // }
  public function setPageNumber()
  {
    if ($this->input->post('id1')) {
      $_SESSION['page_number'] = $this->input->post('id1');
    } else {
      $_SESSION['page_number'] = '1';
    }
  }
  public function setPageNumber2()
  {
    if ($this->input->post('uri3')) {
      $_SESSION['page_number'] = '1';
    } else {
      $_SESSION['page_number'] = '1';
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
        'event' => $this->input->post('event')
      );
      echo $this->mm->updateData($arr, $this->input->post('id'), 'tbl_users');
    }
  }
  public function ajaxBulkUpdate()
  {
    if ($this->input->post('ids')) {
      $id = $this->input->post('ids');
      $val = $this->input->post('val');
      $tbl = $this->input->post('tbl');
      $col = $this->input->post('col');
      for ($count = 0; $count < count($id); $count++) {
        $arr = [$col => $val];
        $where = [
          'std_id' => $id[$count],
          'clr_id' => $this->session->userdata('userid')
        ];
        $done = $this->mm->updateDataWhere($where, $arr, $tbl);
        if ($done) {
          $where2 = ['id' => $id[$count]];
          echo $this->mm->updateDataWhere($where2, $arr, 'tbl_users');
        }
      }
    }
  }
  public function ajaxUpdate()
  {
    if ($this->input->post('id')) {
      $id = $this->input->post('id');
      $val = $this->input->post('val');
      $tbl = $this->input->post('tbl');
      $col = $this->input->post('col');
      $arr = [$col => $val];
      $where = [
        'std_id' => $id,
        'clr_id' => $this->session->userdata('userid')
      ];
      $done = $this->mm->updateDataWhere($where, $arr, $tbl);
      if ($done) {
        echo $this->mm->updateData($arr, $id, 'tbl_users');
      }
    }
  }
  public function Task()
  {
    $this->load->view('franchise/header');
    $this->load->view('franchise/todolist');
    $this->load->view('franchise/footer');
  }
  public function report()
  {
    $tbl = 'tbl_dailyreport';
    if ($this->uri->segment(2) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(3), $tbl);
    }
    $this->load->view('franchise/header');
    $this->load->view('franchise/report', $data);
    $this->load->view('franchise/footer');
  }
  public function addReport()
  {
    $title = $this->input->post('title');
    $task = $this->input->post('task');
    $task_date = $this->input->post('task_date');
    $tbl = 'tbl_dailyreport';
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
    $tbl2 = 'tbl_dailyreport';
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
    redirect(base_url('franchise-report'));
  }
  public function updateDailyReport()
  {
    $tbl = 'tbl_dailyreport';
    $arr = array(
      'title' => $this->input->post('title'),
      'task' => $this->input->post('task'),
      'task_date' => $this->input->post('task_date')
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url('franchise-report'));
  }
  public function chats()
  {
    $this->load->view('franchise/header');
    $this->load->view('common/chats');
    $this->load->view('franchise/footer');
  }
  public function user()
  {
    $this->load->view('franchise/header');
    $this->load->view('common/userprofile');
    $this->load->view('franchise/footer');
  }
  public function uploadDocument()
  {
    //print_r($_POST);print_r($_FILES);die();
    $tbl = 'tbl_studentdocument';
    $arr = array(
      'std_id' => $this->uri->segment(3),
      'doc_name' => $this->input->post('doc_name'),
      'status' => '1',
      'created_on' => date('Y-m-d H:i:s')
    );
    if ($_FILES["files"]["name"] != '') {
      $fname = str_replace(' ', '-', $this->input->post('doc_name')) . "_" . date("Ymd_His");
      $ext = $file_ext = pathinfo($_FILES["files"]["name"], PATHINFO_EXTENSION);
      $config1['upload_path'] = './assets/uploadFiles/document/';
      $config1['allowed_types'] = 'gif|jpg|png|jpeg|pdf';
      $config1['file_name'] = $fname . '.' . $ext;
      $this->load->library('upload', $config1);
      if ($this->upload->do_upload('files')) {
        $data1 = array('upload_data' => $this->upload->data());
        $arr['imgpath'] = base_url('assets/uploadFiles/document/') . $data1['upload_data']['file_name'];
        $arr['imgname'] = $data1['upload_data']['file_name'];
      } else {
        $this->session->set_flashdata('emsg', 'Corrupt file.');
        redirect(base_url() . 'franchise/User/' . $this->uri->segment(3));
      }
    }
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'franchise/User/' . $this->uri->segment(3));
  }
  public function uploadDocumentsfdsfds()
  {
    echo "<pre>";
    print_r($_FILES);
    echo "</pre>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    die();
    $insert = 0;
    $tbl2 = 'tbl_dailyreport';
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
    redirect(base_url('franchise-report'));
  }
  public function updatephoto()
  {
    $tbl = 'tbl_users';
    if ($_FILES["files"]["name"] != '') {
      $fname = "IMG_" . date("Ymd_His");
      $ext = $file_ext = pathinfo($_FILES["files"]["name"], PATHINFO_EXTENSION);
      $config1['upload_path'] = './assets/uploadFiles/document/';
      $config1['allowed_types'] = 'gif|jpg|png|jpeg|pdf';
      $config1['file_name'] = $fname . '.' . $ext;
      //$c2['image_library'] = 'gd2';
      //$c2['create_thumb'] = TRUE;
      //$c2['maintain_ratio'] = FALSE;
      //$c2['width']         = 200;
      //$c2['height']       = 200;
      $this->load->library('upload', $config1);
      if ($this->upload->do_upload('files')) {
        $data1 = array('upload_data' => $this->upload->data());
        $arr['imgpath'] = base_url('assets/uploadFiles/document/') . $data1['upload_data']['file_name'];
        $arr['imgname'] = $data1['upload_data']['file_name'];
        //$this->load->library('image_lib', $c2);
        //$this->image_lib->resize();
      } else {
        $this->session->set_flashdata('emsg', 'Corrupt file.');
        redirect(base_url() . 'franchise/Communication/' . $this->uri->segment(3));
      }
    }
    $this->mm->updateData($arr, $this->uri->segment(3), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'franchise/Communication/' . $this->uri->segment(3));
  }
  public function DeleteDocument()
  {
    $tbl = 'tbl_studentdocument';
    $id = $this->uri->segment('3');
    $img = $this->uri->segment('5');
    $path = 'assets/uploadFiles/document/';
    $res = $this->mm->deleteStdDoc($id, $img, $tbl, $path);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'franchise/User/' . $this->uri->segment(4));
  }
  public function updateStdInfo()
  {
    $tbl = 'tbl_users';
    $arr = array();
    foreach ($_POST as $key => $value) {
      $arr[$key] = $value;
    }
    $done = $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    if ($done) {
      $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    }
  }
  public function updateStdEdInfo()
  {
    $tbl = 'tbl_users';
    $arr = array();
    foreach ($_POST as $key => $value) {
      $arr[$key] = $value;
    }
    $done = $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    if ($done) {
      $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    }
  }
  public function updUserTab()
  {
    if ($this->input->post('val')) {
      $_SESSION['emp_page_tab'] = $this->input->post('val');
    }
  }
  public function AddFollowUp()
  {
    //print_r($_POST);die();
    $tbl = 'tbl_followup';
    $arr = array(
      'userid' => $this->session->userdata('userid'),
      'std_id' => $this->input->post('std_id'),
      'type' => $this->input->post('type'),
      'f_status' => $this->input->post('status'),
      'followup_date' => $this->input->post('followup_date'),
      'description' => $this->input->post('description'),
      'status' => '0',
      'created_on' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->mm->updateDataWhere(array('id' => $this->input->post('std_id')), array('followup_date' => $this->input->post('followup_date')), 'tbl_users');
    $this->session->set_flashdata('smsg', 'Follow added Sucessfully.');
    redirect(base_url('franchise/' . $this->uri->segment(3) . '/' . $this->uri->segment(4)));
  }
  public function followupLeads()
  {
    $this->load->view('franchise/header');
    $this->load->view('franchise/followupleads');
    $this->load->view('franchise/footer');
  }
  public function commentLeads()
  {
    $this->load->view('franchise/header');
    $this->load->view('franchise/commentleads');
    $this->load->view('franchise/footer');
  }
  public function reminderLeads()
  {
    $this->load->view('franchise/header');
    $this->load->view('franchise/reminderleads');
    $this->load->view('franchise/footer');
  }
  public function exp()
  {
    $whr = array('clr_id' => $this->session->userdata('userid'));
    $leads = $this->mm->getAllData7($whr, 'asigned_leads');
    $tf = 0;
    $today = date("Y-m-d");
    foreach ($leads as $row) {
      $whr = array('std_id' => $row->std_id);
      //$al = $this->mm->getAllData7($whr,$tbllead);
      $al = $this->mm->getAllData10($whr, 'tbl_followup');
      echo "<pre>";
      print_r($al);
      echo "</pre>";
      if ($al != false) {
        if ($al->followup_date == $today) {
          $tf = $tf + 1;
        }
      }
    }
    echo $al = $tf;
  }
  public function SendEmail()
  {
    $this->load->view('franchise/header');
    $this->load->view('common/mailform');
    $this->load->view('franchise/footer');
  }
  public function viewSentEmail()
  {
    $this->load->view('franchise/header');
    $this->load->view('common/mailtable');
    $this->load->view('franchise/footer');
  }
  public function EmailTemplate()
  {
    $tbl = 'tbl_template';
    $data['template'] = $this->mm->getAllData7(array('type' => 'type1'), $tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('franchise/header');
    $this->load->view('franchise/emailtemplate', $data);
    $this->load->view('franchise/footer');
  }
  public function addEmailTemplate()
  {
    //print_r($_POST);die();
    $tbl = 'tbl_template';
    $text = $this->mm->getCount(array('prog_id' => $this->input->post('prog_id')), $tbl);
    $arr = array(
      'prog_id' => $this->input->post('prog_id'),
      'template' => $this->input->post('template'),
      'status' => 1,
      'created_on' => date('Y-m-d H:i:s')
    );
    $arr2 = array(
      'prog_id' => $this->input->post('prog_id'),
      'template' => $this->input->post('template'),
      'updated_on' => date('Y-m-d H:i:s')
    );
    if ($text == 0) {
      $this->mm->addData($arr, $tbl);
      $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    } else {
      $this->mm->updateDataWhere(array('prog_id' => $this->input->post('prog_id')), $arr2, $tbl);
      $this->session->set_flashdata('smsg', 'Record updated Sucessfully.');
    }
    redirect(base_url('Franchise/EmailTemplate/'));
  }
  public function updateEmailTemplate()
  {
    $tbl = 'tbl_template';
    $arr = array(
      'template' => $this->input->post('template'),
      'updated_on' => date('Y-m-d H:i:s')
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Franchise/EmailTemplate/');
  }
  public function EmailTemplate2()
  {
    $tbl = 'tbl_template';
    $data['template'] = $this->mm->getAllData7(array('type' => 'type2', 'userid' => $this->session->userdata('userid')), $tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('franchise/header');
    $this->load->view('franchise/emailtemplate2', $data);
    $this->load->view('franchise/footer');
  }
  public function addEmailTemplate2()
  {
    //print_r($_POST);die();
    $tbl = 'tbl_template';
    $userid = $this->session->userdata('userid');
    $prog_id = $this->slugify3($this->input->post('name')) . '-' . $userid;
    $text = $this->mm->getCount(array('prog_id' => $prog_id, 'userid' => $userid), $tbl);
    $arr = array(
      'userid' => $userid,
      'prog_id' => $prog_id,
      'type' => 'type2',
      'name' => $this->input->post('name'),
      'template' => $this->input->post('template'),
      'status' => 0,
      'created_on' => date('Y-m-d H:i:s')
    );
    if ($text == 0) {
      $this->mm->addData($arr, $tbl);
      $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    } else {
      $this->session->set_flashdata('smsg', 'Template name is already exist.');
    }
    redirect(base_url('Franchise/EmailTemplate2/'));
  }
  public function updateEmailTemplate2()
  {
    $tbl = 'tbl_template';
    $arr = array(
      'name' => $this->input->post('name'),
      'template' => $this->input->post('template'),
      'updated_on' => date('Y-m-d H:i:s')
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Franchise/EmailTemplate2/');
  }
  public function EmailSignature()
  {
    $tbl = 'tbl_signature';
    $data['emailsignature'] = $this->mm->getAllData7(array('userid' => $this->session->userdata('userid')), $tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('franchise/header');
    $this->load->view('franchise/emailsignature', $data);
    $this->load->view('franchise/footer');
  }
  public function addEmailSignature()
  {
    $tbl = 'tbl_signature';
    $arr = array(
      'userid' => $this->session->userdata('userid'),
      'title' => $this->input->post('title'),
      'signature' => $this->input->post('signature'),
      'status' => 0,
      'created_on' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url('Franchise/EmailSignature/'));
  }
  public function updateEmailSignature()
  {
    $tbl = 'tbl_signature';
    $arr = array(
      'title' => $this->input->post('title'),
      'signature' => $this->input->post('signature')
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url('Franchise/EmailSignature/'));
  }

  public function fetch_signature()
  {
    if ($this->input->post('signatureID')) {
      echo $this->mm->fetch_signature($this->input->post('signatureID'));
    }
  }
  public function setDefaultSign()
  {
    $tbl = 'tbl_signature';
    $arr = array('defaultsign' => '0');
    $whr = array('userid' => $this->session->userdata('userid'));
    $this->mm->updateDataWhere($whr, $arr, $tbl);

    $arr2 = array('defaultsign' => '1');
    $whr2 = array('id' => $this->input->post('id'));
    $this->mm->updateDataWhere($whr2, $arr2, $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
  }

  public function SenderEmail()
  {
    $tbl = 'tbl_senderemail';
    $whr = array('userid' => $this->session->userdata('userid'));
    $data['senderemail'] = $this->mm->getAllData7($whr, $tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('franchise/header');
    $this->load->view('franchise/senderemail', $data);
    $this->load->view('franchise/footer');
  }
  public function addSenderEmail()
  {
    $tbl = 'tbl_senderemail';
    $arr = array(
      'userid' => $this->session->userdata('userid'),
      'sender_name' => $this->input->post('sender_name'),
      'email' => $this->input->post('email'),
      'smtp_host' => $this->input->post('smtp_host'),
      'smtp_pass' => $this->input->post('smtp_pass'),
      'protocol' => $this->input->post('protocol'),
      'status' => 0,
      'created_on' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url('Franchise/SenderEmail/'));
  }
  public function setDefaultAddrs()
  {
    $tbl = 'tbl_senderemail';
    $arr = array('defaultaddrs' => '0');
    $whr = array('userid' => $this->session->userdata('userid'));
    $this->mm->updateDataWhere($whr, $arr, $tbl);

    $arr2 = array('defaultaddrs' => '1');
    $whr2 = array('id' => $this->input->post('id'));
    $this->mm->updateDataWhere($whr2, $arr2, $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
  }
  public function updateSenderEmail()
  {
    $tbl = 'tbl_senderemail';
    $arr = array(
      'sender_name' => $this->input->post('sender_name'),
      'email' => $this->input->post('email'),
      'smtp_host' => $this->input->post('smtp_host'),
      'smtp_pass' => $this->input->post('smtp_pass'),
      'protocol' => $this->input->post('protocol')
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url('Franchise/SenderEmail/'));
  }
  public function Employees()
  {
    $tbl = 'users';
    $whr = array('role' => 'counsellor', 'created_by' => $this->session->userdata('userid'));
    $data['counsellor'] = $this->mm->getAllData7($whr, $tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('franchise/header');
    $this->load->view('franchise/counsellor', $data);
    $this->load->view('franchise/footer');
  }
  public function addCounsellor()
  {
    //print_r($_POST);die();
    $tbl = 'users';
    $loginid = '';
    $password = $this->generatePass(8);
    while ($loginid == '') {
      $loginid = $this->generateId2('EMP', 'users');
    }
    $arr = array(
      'created_by' => $this->session->userdata('userid'),
      'role' => 'counsellor',
      'loginid' => $loginid,
      'password' => $password,
      'name' => $this->input->post('name'),
      'email' => $this->input->post('email'),
      'mobile' => $this->input->post('mobile'),
      'status' => '1',
      'created_on' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    if (!empty($this->input->post('email'))) {
      // send mail
      $config = array(
        'mailtype' => 'html',
        'charset'  => 'utf-8',
        'priority' => '1'
      );

      $dataMail = $arr;

      $this->email->initialize($config);
      $this->email->from("noreply", "Create Id");
      $this->email->to($this->input->post('email'));
      $this->email->subject('Login details');
      $message = $this->load->view('mailTemplate/sendlogindetail', $dataMail, TRUE);
      $this->email->message($message);
      $this->email->send();
    }
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url('Franchise/Employees/'));
  }
  public function updateCounsellor()
  {
    $tbl = 'users';
    $arr = array(
      'password' => $this->input->post('password'),
      'name' => $this->input->post('name'),
      'email' => $this->input->post('email'),
      'mobile' => $this->input->post('mobile')
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url('Franchise/Employees/'));
  }
  public function empProfile()
  {
    $this->load->view('franchise/header');
    $this->load->view('franchise/cprofile');
    $this->load->view('franchise/footer');
  }

  public function setPageNumberCl()
  {
    if ($this->input->post('uri3')) {
      $_SESSION['cl_leadtype'] = $this->input->post('uri3');
    } else {
      $_SESSION['cl_leadtype'] = 'new';
    }
    $_SESSION['page_number'] = '1';
  }
  public function ClearCl()
  {
    unset($_SESSION[$this->input->post('sval')]);
  }
  public function ClearAllCl()
  {
    unset($_SESSION['cl_program']);
    unset($_SESSION['cl_country']);
    unset($_SESSION['cl_website']);
    unset($_SESSION['cl_source']);
    unset($_SESSION['cl_start_date']);
    unset($_SESSION['cl_end_date']);
  }
  public function setPageTab()
  {
    if ($this->input->post('val')) {
      $_SESSION['c_page_tab'] = $this->input->post('val');
    }
  }
  public function setNumber()
  {
    if ($this->input->post('limit_per_page')) {
      $_SESSION['limit_per_page'] = $this->input->post('limit_per_page');
    } else {
      $_SESSION['limit_per_page'] = '100';
    }
    $_SESSION['page_number'] = '1';
  }
  public function ajaxAsignLeads()
  {
    if ($this->input->post('ids')) {
      $email_to = $this->input->post('email_to');
      $role = $this->input->post('role');
      $id = $this->input->post('ids');
      for ($count = 0; $count < count($id); $count++) {
        $web = array(
          'clr_id' => $this->input->post('clr_id'),
          'std_id' => $id[$count]
        );
        $checkAsignedLead = $this->mm->getCount($web, 'asigned_leads');
        if ($checkAsignedLead == 0) {
          $tbl = 'asigned_leads';
          $arr = array(
            'std_id' => $id[$count],
            'clr_id' => $this->input->post('clr_id'),
            'status' => '1',
            'created_on' => date('Y-m-d H:i:s')
          );
          $this->mm->addData($arr, 'asigned_leads');
        }
      }
    }
  }
  public function ajaxAsignLeadDelete()
  {
    if ($this->input->post('ids')) {
      $id = $this->input->post('ids');
      $tbl = $this->input->post('tbl');
      $clr_id = $this->input->post('clr_id');
      for ($count = 0; $count < count($id); $count++) {
        $where = array(
          'std_id' => $id[$count],
          'clr_id' => $clr_id
        );
        echo $this->mm->deleteByWhere($where, $tbl);
      }
    }
  }
  public function Brochure()
  {
    $tbl = 'tbl_brochure';
    $data['Brochure'] = $this->mm->getAllData($tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('franchise/header');
    $this->load->view('franchise/Brochure', $data);
    $this->load->view('franchise/footer');
  }
  public function addBrochure()
  {
    //print_r($_POST);die();
    $tbl = 'tbl_brochure';
    $un = trim(str_replace(' ', '-', $this->input->post('name')), '-');
    $arr = array(
      'name' => $this->input->post('name'),
      'status' => '1',
      'created_on' => date('Y-m-d H:i:s')
    );
    if ($_FILES["files"]["name"] != '') {
      $fname = $un . "_" . date("Ymd_His");
      $ext = $file_ext = pathinfo($_FILES["files"]["name"], PATHINFO_EXTENSION);
      $config1['upload_path'] = './assets/uploadFiles/brochure/';
      $config1['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx';
      $config1['file_name'] = $fname . '.' . $ext;
      // $c2['image_library'] = 'gd2';
      // $c2['create_thumb'] = TRUE;
      // $c2['maintain_ratio'] = FALSE;
      // $c2['width']         = 200;
      // $c2['height']       = 200;
      $this->load->library('upload', $config1);
      $this->upload->do_upload('files');
      $data1 = array('upload_data' => $this->upload->data());
      $arr['imgpath'] = base_url('assets/uploadFiles/brochure/') . $data1['upload_data']['file_name'];
      $arr['imgname'] = $data1['upload_data']['file_name'];
      // $this->load->library('image_lib', $c2);
      // $this->image_lib->resize();
    }
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Franchise/Brochure/');
  }
  public function updateBrochure()
  {
    $tbl = 'tbl_brochure';
    $un = trim(str_replace(' ', '-', $this->input->post('name')), '-');
    $arr = array(
      'name' => $this->input->post('name')
    );
    if ($_FILES["files"]["name"] != '') {
      $fname = $un . "_" . date("Ymd_His");
      $ext = $file_ext = pathinfo($_FILES["files"]["name"], PATHINFO_EXTENSION);
      $config1['upload_path'] = './assets/uploadFiles/brochure/';
      $config1['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx';
      $config1['file_name'] = $fname . '.' . $ext;
      // $c2['image_library'] = 'gd2';
      // $c2['create_thumb'] = TRUE;
      // $c2['maintain_ratio'] = FALSE;
      // $c2['width']         = 200;
      // $c2['height']       = 200;
      $this->load->library('upload', $config1);
      $this->upload->do_upload('files');
      $data1 = array('upload_data' => $this->upload->data());
      $arr['imgpath'] = base_url('assets/uploadFiles/brochure/') . $data1['upload_data']['file_name'];
      $arr['imgname'] = $data1['upload_data']['file_name'];
      // $this->load->library('image_lib', $c2);
      // $this->image_lib->resize();
    }
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Franchise/Brochure/');
  }
  public function DeleteBrochure()
  {
    $tbl = 'tbl_brochure';
    $id = $this->uri->segment('3');
    $img = $this->uri->segment('4');
    $res = $this->mm->deleteBrochure($id, $img, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Franchise/Brochure/');
  }
  public function Leave()
  {
    $tbl = 'tbl_leaves';
    $where = ['emp_id' => $this->session->userdata('userid')];
    $data['rows'] = $this->mm->getDataByOW('id', 'DESC', $where, $tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('franchise/header');
    $this->load->view('franchise/leave', $data);
    $this->load->view('franchise/footer');
  }
  public function addLeave()
  {
    $tbl2 = 'tbl_leaves';
    $arr = array(
      'emp_id' => $this->session->userdata('userid'),
      'start_date' => $this->input->post('start_date'),
      'end_date' => $this->input->post('end_date'),
      'description' => $this->input->post('description'),
      'leave_type' => $this->input->post('leave_type'),
      'created_on' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl2);
    $this->session->set_flashdata('smsg', 'Leave applied successfully.');
    redirect(base_url('Franchise/Leave'));
  }
  public function updateLeave()
  {
    $tbl = 'tbl_leaves';
    $arr = array(
      'start_date' => $this->input->post('start_date'),
      'end_date' => $this->input->post('end_date'),
      'description' => $this->input->post('description'),
      'leave_type' => $this->input->post('leave_type'),
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url('Franchise/Leave'));
  }
  public function AsignTask()
  {
    $tbl = 'tbl_emptodolist';
    $whr = array('asign_by=' => $this->session->userdata('userid'));
    $data['rows'] = $this->mm->getDataByOW('id', 'DESC', $whr, $tbl);
    $data['logger'] = $this->mm->getUserDetails3(['id' => $this->session->userdata('userid')], 'users');
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('franchise/header', $data);
    $this->load->view('common/asign-task');
    $this->load->view('franchise/footer');
  }
  public function TrackComment()
  {
    $this->load->view('franchise/header');
    $this->load->view('track/comment');
    $this->load->view('franchise/footer');
  }
  public function student()
  {
    $data['student'] = $this->mm->getAllData3('id', $this->uri->segment(3), 'tbl_users');
    $data['userrole'] = 'franchise';
    $this->load->view('franchise/header', $data);
    $this->load->view('common/studentprofile');
    $this->load->view('franchise/footer');
  }
  public function addLeads()
  {
    $consdet = $this->mm->getAllData3('id', $this->session->userdata('userid'), 'users');
    $leadcount = $this->mm->getCount(['clr_id' => $consdet->id], 'asigned_leads');

    $this->load->view('franchise/header');
    $this->load->view('franchise/add-leads');
    $this->load->view('franchise/footer');
  }

  public function export_csv()
  {
    $wd['lead_type !='] = 'trash';
    // file name
    $filename = 'all_leads_' . date('Ymd_His') . '.csv';
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: application/csv; ");
    // get data
    $usersData = $this->mm->getXLDataW($wd, 'tbl_users');
    // file creation
    $file = fopen('php://output', 'w');
    $header = array("name", "father", "mother", "email", "mobile", "city", "state", "country", "intrested_course", "source", "lead_type");
    fputcsv($file, $header);
    foreach ($usersData as $key => $line) {
      fputcsv($file, $line);
    }
    fclose($file);
    exit;
  }
  public function export_csv4()
  {
    if (isset($_SESSION['ls']['intrested_course'])) {
      $wd['intrested_course'] = $_SESSION['ls']['intrested_course'];
    }
    if (isset($_SESSION['ls']['country'])) {
      $wd['country'] = $_SESSION['ls']['country'];
    }
    if (isset($_SESSION['ls']['state'])) {
      $wd['state'] = $_SESSION['ls']['state'];
    }
    if (isset($_SESSION['ls']['event'])) {
      $wd['event'] = $_SESSION['ls']['event'];
    }
    if (isset($_SESSION['ls']['lead_status'])) {
      $wd['lead_status'] = $_SESSION['ls']['lead_status'];
    }
    if (isset($_SESSION['ls']['lead_sub_status'])) {
      $wd['lead_sub_status'] = $_SESSION['ls']['lead_sub_status'];
    }
    if (isset($_SESSION['ls']['start_date'])) {
      $wd['created_on >='] = $_SESSION['ls']['start_date'];
    }
    if (isset($_SESSION['ls']['end_date'])) {
      $wd['created_on <='] = $_SESSION['ls']['end_date'];
    }

    $wd['lead_type !='] = 'trash';
    $filename = 'leads_' . date('Ymd_His') . '.csv';
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: application/csv; ");
    // get data 
    $usersData = $this->mm->getXLDataW2($wd);
    // file creation 
    $file = fopen('php://output', 'w');
    $header = array("name", "father", "mother", "email", "mobile", "city", "state", "country", "intrested_course", "source", "lead_type", "lead_status", "lead_sub_status");
    fputcsv($file, $header);
    foreach ($usersData as $key => $line) {
      fputcsv($file, $line);
    }
    fclose($file);
    exit;
  }
  public function export_csv2()
  {
    $wd['lead_type'] = $this->uri->segment(3);
    $filename = $this->uri->segment(3) . '_leads_' . date('Ymd_His') . '.csv';
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: application/csv; ");
    // get data
    $usersData = $this->mm->getXLData2($wd, 'tbl_users');
    // file creation
    $file = fopen('php://output', 'w');
    $header = array("name", "father", "mother", "email", "mobile", "city", "state", "country", "intrested_course", "source", "lead_type");
    fputcsv($file, $header);
    foreach ($usersData as $key => $line) {
      fputcsv($file, $line);
    }
    fclose($file);
    exit;
  }
  public function export_csv3()
  {
    if (isset($_SESSION['ls']['intrested_course'])) {
      $wd['intrested_course'] = $_SESSION['ls']['intrested_course'];
    }
    if (isset($_SESSION['ls']['country'])) {
      $wd['country'] = $_SESSION['ls']['country'];
    }
    if (isset($_SESSION['ls']['state'])) {
      $wd['state'] = $_SESSION['ls']['state'];
    }
    if (isset($_SESSION['ls']['event'])) {
      $wd['event'] = $_SESSION['ls']['event'];
    }
    if (isset($_SESSION['ls']['lead_status'])) {
      $wd['lead_status'] = $_SESSION['ls']['lead_status'];
    }
    if (isset($_SESSION['ls']['lead_sub_status'])) {
      $wd['lead_sub_status'] = $_SESSION['ls']['lead_sub_status'];
    }
    if (isset($_SESSION['ls']['start_date'])) {
      //$wd['created_on >='] = $_SESSION['ls']['start_date'];
      $wd['created_on >'] = date('Y-m-d', strtotime($_SESSION['ls']['start_date'] . '-1 day'));
    }
    if (isset($_SESSION['ls']['end_date'])) {
      //$wd['created_on <='] = $_SESSION['ls']['end_date'];
      $wd['created_on <'] = date('Y-m-d', strtotime($_SESSION['ls']['end_date'] . '+1 day'));
    }
    $wd['lead_type'] = $this->uri->segment(3);
    $filename = $this->uri->segment(3) . '_leads_' . date('Ymd_His') . '.csv';
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: application/csv; ");
    // get data 
    $usersData = $this->mm->getXLDataW2($wd);
    // file creation 
    $file = fopen('php://output', 'w');
    $header = array("name", "father", "mother", "email", "mobile", "city", "state", "country", "intrested_course", "source", "lead_type", "lead_status", "lead_sub_status");
    fputcsv($file, $header);
    foreach ($usersData as $key => $line) {
      fputcsv($file, $line);
    }
    fclose($file);
    exit;
  }
}
