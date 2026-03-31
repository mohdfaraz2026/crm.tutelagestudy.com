<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->load->model('MasterModel', 'mm');
    $this->load->library('pagination');
    $this->load->helper('text');
    $this->load->helper('url');
    $this->load->library('session');
    $this->load->library('csvimport');
    date_default_timezone_set("Asia/kolkata");
    if (!isset($_SESSION['adminLoggedIn'])) {
      redirect(base_url('AdminLogin/login'));
    }
  }
  public function slugify($text)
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
  public function generateId2($pre, $tbl)
  {
    $randomString = rand(100, 9999);
    $lgid = $pre . $randomString;
    $where = array('loginid' => $lgid);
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
  public function export_csv()
  {
    $wd['trash !='] = '1';
    // file name
    $filename = 'all_leads_' . date('Ymd_His') . '.csv';
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: application/csv; ");
    // get data
    $usersData = $this->mm->getXLDataW($wd, 'leads');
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
  public function agent_export_csv()
  {
    // file name
    $whr = array('userid' => $this->uri->segment(3));
    $filename = $this->uri->segment(3) . '_' . date('Ymd_His') . '.csv';
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: application/csv; ");
    // get data
    $usersData = $this->mm->getXLData2($whr, 'leads');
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
  public function export_csv2()
  {
    $wd['lead_type'] = $this->uri->segment(3);
    $filename = $this->uri->segment(3) . '_leads_' . date('Ymd_His') . '.csv';
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: application/csv; ");
    // get data
    $usersData = $this->mm->getXLData2($wd, 'leads');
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
  public function asign_export_csv2()
  {
    // file name
    $whr = array('lead_type' => $this->uri->segment(3));
    $filename = 'leads_' . date('Ymd_His') . '.csv';
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: application/csv; ");
    // get data
    $usersData = $this->mm->getXLData2($whr, 'leads');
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
      //$wd['created_at >='] = $_SESSION['ls']['start_date'];
      $wd['created_at >'] = date('Y-m-d', strtotime($_SESSION['ls']['start_date'] . '-1 day'));
    }
    if (isset($_SESSION['ls']['end_date'])) {
      //$wd['created_at <='] = $_SESSION['ls']['end_date'];
      $wd['created_at <'] = date('Y-m-d', strtotime($_SESSION['ls']['end_date'] . '+1 day'));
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
      $wd['created_at >='] = $_SESSION['ls']['start_date'];
    }
    if (isset($_SESSION['ls']['end_date'])) {
      $wd['created_at <='] = $_SESSION['ls']['end_date'];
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

  public function Profile()
  {
    $id = $this->session->userdata('userid');
    $data['profile'] = $this->mm->getAllData3('id', $id, 'users');
    $this->load->view('admin/header');
    $this->load->view('admin/profile', $data);
    $this->load->view('admin/footer');
  }
  public function UpdateProfile()
  {
    $tbl = 'users';
    $id = $this->session->userdata('userid');
    $arr = array(
      'name' => $this->input->post('name'),
      'loginid' => $this->input->post('username'),
      'password' => $this->input->post('password'),
      'email' => $this->input->post('email'),
    );
    $this->mm->UpdateData($arr, $id, $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Admin/Profile');
  }

  public function ChangeStatus()
  {
    $id = $this->uri->segment('3');
    $sts = $this->uri->segment('4');
    $tbl = $this->uri->segment('5');
    $this->mm->ChangeStatus($id, $sts, $tbl);
    $this->session->set_flashdata('smsg', 'Status updated Sucessfully');
    redirect(base_url('Admin/' . $this->uri->segment('6') . '/' . $this->uri->segment('7')));
  }

  public function index()
  {
    $this->load->view('admin/header');
    $this->load->view('admin/index');
    $this->load->view('admin/footer');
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
      redirect(base_url() . 'Admin/Delete/tbl_subject/' . $this->uri->segment(4));
    }
    if ($tbl == 'tbl_subject') {
      redirect(base_url() . 'Admin/Delete/tbl_courses/' . $this->uri->segment(4));
    }
    redirect(base_url() . 'Admin/' . $this->uri->segment(4));
  }

  public function updateForm1()
  {
    $id = $this->uri->segment('4');
    $val = $this->uri->segment('3');
    $tbl = 'tbl_uri';
    $where = array('uri' => $id);
    $arr = array('form' => $val);
    $this->mm->updateDataWhere($where, $arr, $tbl);
    //$this->session->set_flashdata('smsg', 'Status updated Sucessfully');
    redirect(base_url() . 'Admin/' . $id);
  }
  public function updateForm2()
  {
    $id = $this->uri->segment('4');
    $val = $this->uri->segment('3');
    $tbl = 'tbl_uri';
    $where = array('uri' => $id);
    $arr = array('form' => $val);
    $this->mm->updateDataWhere($where, $arr, $tbl);
    //$this->session->set_flashdata('smsg', 'Status updated Sucessfully');
    redirect(base_url() . 'Admin/' . $id . '/' . $this->uri->segment('5') . '/' . $this->uri->segment('6'));
  }
  public function updateForm3()
  {
    $id = $this->uri->segment('4');
    $val = $this->uri->segment('3');
    $tbl = 'tbl_uri';
    $where = array('uri' => $id);
    $arr = array('form' => $val);
    $this->mm->updateDataWhere($where, $arr, $tbl);
    //$this->session->set_flashdata('smsg', 'Status updated Sucessfully');
    redirect(base_url() . 'Admin/' . $this->uri->segment('5') . '/' . $id);
  }
  public function addStudentLeads()
  {
    // printArray($_POST);
    // die;
    $tids = $this->mm->getTeamIdsByWhr(['automatic_asign_lead' => 1]);
    //printArray($tids);die;
    $tbl = 'leads';
    $arr = [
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
      'created_at' => date('Y-m-d H:i:s'),
    ];
    $this->mm->addData($arr, $tbl);
    $last_id = $this->db->insert_id();
    if ($tids == true) {
      foreach ($tids as $tid) {
        $arr = [
          'std_id' => $last_id,
          'clr_id' => $tid->id,
          'status' => '1',
          'created_at' => date('Y-m-d H:i:s'),
        ];
        $this->mm->addData($arr, 'asigned_leads');
      }
    }
    if (!empty($this->input->post('comment'))) {
      $arr2 = array(
        'userid' => $this->session->userdata('userid'),
        'std_id' => $last_id,
        'comment' => $this->input->post('comment'),
        'created_at ' => date('Y-m-d H:i:s'),
      );
      $this->mm->addData($arr2, 'lead_followups');
    }
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url('Admin/add_leads'));
  }
  public function updateStudentLeads()
  {
    //print_r($_POST);die;
    $tbl = 'leads';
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
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully.');
    redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
  }
  public function DeleteStudentLeads()
  {
    $tbl = 'leads';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(4));
  }
  public function DeleteDocument()
  {
    $tbl = 'student_documents';
    $id = $this->uri->segment('3');
    $img = $this->uri->segment('5');
    $res = $this->mm->deleteDataImg2($id, $img, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Admin/Communication/' . $this->uri->segment(4));
  }
  public function uploadCSV()
  {
    $this->mm->uploadData();
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Admin/StudentLeadsForm');
  }
  public function StudentLeadsForm()
  {
    $tbl = 'leads';
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('admin/header');
    $this->load->view('admin/addstudentleads', $data);
    $this->load->view('admin/footer');
  }
  public function StudentLeads()
  {
    $tbl = 'leads';
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('admin/header');
    $this->load->view('admin/studentleads');
    $this->load->view('admin/footer');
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
      //print_r($data);
      $_SESSION['page_number'] = '1';
    }
    redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
  }
  public function filterByCl()
  {
    if ($_POST) {
      if ($_POST['program'] != '') {
        $_SESSION['cl_program'] = $_POST['program'];
      }
      if ($_POST['state'] != '') {
        $_SESSION['cl_state'] = $_POST['state'];
      }
      if ($_POST['country'] != '') {
        $_SESSION['cl_country'] = $_POST['country'];
      }
      if ($_POST['start_date'] != '') {
        $_SESSION['cl_start_date'] = $_POST['start_date'];
      }
      if ($_POST['end_date'] != '') {
        $_SESSION['cl_end_date'] = $_POST['end_date'];
      }
    }
    redirect(base_url($_POST['retpath']));
  }
  public function StudentLeads3()
  {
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
      //print_r($data);
    }
    redirect(base_url() . 'Admin/ContactInfoLeads/');
  }

  public function Communication()
  {
    $this->load->view('admin/header');
    $this->load->view('admin/communication');
    $this->load->view('admin/footer');
  }
  public function uploadDocument()
  {
    //print_r($_POST);print_r($_FILES);die();
    $tbl = 'student_documents';
    $arr = array(
      'std_id' => $this->uri->segment(3),
      'doc_name' => $this->input->post('doc_name'),
      'status' => '1',
      'created_at' => date('Y-m-d H:i:s'),
    );
    if ($_FILES["files"]["name"] != '') {
      $fname = $this->input->post('doc_name') . "_" . date("Ymd_His");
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
        redirect(base_url() . 'Admin/Communication/' . $this->uri->segment(3));
      }
    }
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Admin/Communication/' . $this->uri->segment(3));
  }
  public function updatephoto()
  {
    $tbl = 'leads';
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
        redirect(base_url() . 'Admin/Communication/' . $this->uri->segment(3));
      }
    }
    $this->mm->updateData($arr, $this->uri->segment(3), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Admin/Communication/' . $this->uri->segment(3));
  }

  public function SendReply()
  {
    // print_r($_POST);
    // die();
    $tbl = 'tbl_chats';
    $sndr = explode('|', $this->input->post('senderemail'));
    $sender_name = $sndr[0];
    $sender_email = $sndr[1];
    $arr = array(
      'enq_id' => $this->uri->segment(3),
      'msg' => $this->input->post('p'),
      'sender' => 'admin',
      'senddate' => date('Y-m-d H:i:s'),
    );
    $this->mm->addData($arr, $tbl);
    if ($this->input->post('pleadtype') == 'new') {
      $arr2 = array(
        'lead_type' => 'ongoing',
      );
      $this->mm->updateData($arr2, $this->uri->segment(3), 'leads');
    }
    $arr3 = array(
      'program' => $this->input->post('sg'),
      'egreeting' => $this->input->post('egreeting'),
      'greetname' => $this->input->post('greetname'),
      'email' => $this->input->post('email'),
      'p' => $this->input->post('p'),
      'postsignature' => $this->input->post('postsignature'),
      'senderemail' => $sender_email,
      'pmobile' => $this->input->post('pmobile'),
    );
    //print_r($_POST);die;
    if (!empty($this->input->post('email'))) {
      $atf = explode(',', $this->input->post('pattachfile'));

      $dataMail = $arr3;

      $this->config->load('email', TRUE);
      $config = $this->config->item('email');

      $this->email->initialize($config);
      $this->email->from($sender_email, $sender_name);
      $this->email->to($this->input->post('email'));
      $this->email->subject($this->input->post('mailsubject'));
      $message = $this->load->view('mailTemplate/replyemail', $dataMail, true);
      $this->email->message($message);
      foreach ($atf as $atf) {
        $this->email->attach($atf);
      }
      $this->email->send();
    }
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Admin/Communication/' . $this->uri->segment(3) . '/' . $this->uri->segment(4));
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

  public function EmailTemplate()
  {
    $tbl2 = 'tbl_subjectgroup';
    $data['SubjectGroup'] = $this->mm->getAllData($tbl2);
    $tbl3 = 'tbl_courses';
    $data['courses'] = $this->mm->getAllData($tbl3);
    $where = array('is_default' => '0');
    $tbl4 = 'signatures';
    $data['signature'] = $this->mm->getAllData7($where, $tbl4);
    $tbl = 'mail_templates';
    $data['template'] = $this->mm->getAllData($tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('admin/header');
    $this->load->view('admin/emailtemplate', $data);
    $this->load->view('admin/footer');
  }
  public function addEmailTemplate()
  {

    if ($this->input->post('course_name') == 'empty') {
      $program = $this->input->post('cuscourse');
      $tc = 'tbl_courses';
      $ad = array('coursename' => $program);
      $this->mm->addData($ad, $tc);
    } else {
      $program = $this->input->post('course_name');
    }
    if ($this->input->post('stype') == 'yes') {
      $col = 'is_default';
      $val = '1';
      $tbl = 'signatures';
      $sign = $this->mm->getAllData3($col, $val, $tbl);
      $signature = $sign->id;
    } else {
      $signature = $this->input->post('signature');
    }
    $arr = array(
      'program' => $program,
      'greeting' => $this->input->post('greeting'),
      'template' => $this->input->post('template'),
      'signature' => $signature,
      'created_at' => date('Y-m-d H:i:s'),
    );
    $tbl = 'mail_templates';
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Admin/EmailTemplate/');
  }
  public function updateEmailTemplate()
  {

    if ($this->input->post('course_name') == 'empty') {
      $program = $this->input->post('cuscourse');
      $tc = 'tbl_courses';
      $ad = array('coursename' => $program);
      $this->mm->addData($ad, $tc);
    } else {
      $program = $this->input->post('course_name');
    }
    if ($this->input->post('stype') == 'yes') {
      $col = 'is_default';
      $val = '1';
      $tbl2 = 'signatures';
      $sign = $this->mm->getAllData3($col, $val, $tbl2);
      $signature = $sign->id;
    } else {
      $signature = $this->input->post('signature');
    }
    $tbl = 'mail_templates';
    $arr = array(
      'program' => $program,
      'greeting' => $this->input->post('greeting'),
      'template' => $this->input->post('template'),
      'signature' => $signature,
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Admin/EmailTemplate/');
  }
  public function deleteEmailTemplate()
  {
    $tbl = 'mail_templates';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Admin/EmailTemplate');
  }
  public function MoveTo()
  {
    //print_r($_POST);die();
    $tbl = 'leads';
    if ($this->input->post('lead_type')) {
      $arr = array(
        'lead_type' => $this->input->post('lead_type'),
      );
      $id = $this->input->post('id');
    } else {
      $arr = array(
        'lead_type' => $this->uri->segment(5),
      );
      $id = $this->uri->segment(4);
    }
    $this->mm->updateData($arr, $id, $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
  }
  public function MoveTo3()
  {
    //print_r($_POST);die();
    $tbl = 'leads';

    $arr = array(
      'lead_type' => $this->uri->segment(5),
    );
    $id = $this->uri->segment(4);

    $this->mm->updateData($arr, $id, $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Admin/Communication/' . $this->uri->segment(3));
  }
  public function MoveTo2()
  {
    //print_r($_POST);die();
    $tbl = 'leads';

    $arr = array(
      'lead_type' => $this->input->post('lead_type'),
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
  }
  public function MarkAs()
  {
    $tbl = 'leads';

    $arr = array(
      'called' => $this->uri->segment(4),
    );
    $this->mm->updateData($arr, $this->uri->segment(3), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Admin/' . $this->uri->segment(5) . '/' . $this->uri->segment(6));
  }
  public function MarkAs2()
  {
    $tbl = 'leads';

    $arr = array(
      'wapp' => $this->uri->segment(4),
    );
    $this->mm->updateData($arr, $this->uri->segment(3), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Admin/' . $this->uri->segment(5) . '/' . $this->uri->segment(6));
  }

  public function EmailHeader()
  {
    $tbl = 'email_headers';
    $data['emailheader'] = $this->mm->getAllData($tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('admin/header');
    $this->load->view('admin/emailheader', $data);
    $this->load->view('admin/footer');
  }
  public function addEmailHeader()
  {
    $tbl = 'email_headers';
    $arr = array(
      'status' => '1',
      'created_at' => date('Y-m-d H:i:s'),
    );
    if ($_FILES["files2"]["name"] != '') {
      $fname = "IMG_" . date("Ymd_His");
      $ext = $file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
      $config1['upload_path'] = './assets/uploadFiles/study/';
      $config1['allowed_types'] = 'gif|jpg|png|jpeg';
      $config1['file_name'] = $fname . '.' . $ext;
      $c2['image_library'] = 'gd2';
      $c2['create_thumb'] = true;
      $c2['maintain_ratio'] = false;
      $c2['width'] = 200;
      $c2['height'] = 200;
      $this->load->library('upload', $config1);
      $this->upload->do_upload('files2');
      $data1 = array('upload_data' => $this->upload->data());
      $arr['imgpath'] = base_url('assets/uploadFiles/study/') . $data1['upload_data']['file_name'];
      $arr['imgname'] = $data1['upload_data']['file_name'];
      $this->load->library('image_lib', $c2);
      $this->image_lib->resize();
    }
    // elseif($this->input->post('imgurl')!=''){
    //     $arr['imgpath'] = $this->input->post('imgurl');
    //     $arr['imgname'] = 'noname';
    // }
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Admin/EmailHeader/');
  }
  public function updateEmailHeader()
  {
    $tbl = 'email_headers';
    if ($_FILES["files2"]["name"] != '') {
      $fname = "header";
      $ext = $file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
      $config1['upload_path'] = './assets/uploadFiles/study/';
      $config1['allowed_types'] = 'gif|jpg|png|jpeg';
      $config1['file_name'] = $fname . '.' . $ext;
      $c2['image_library'] = 'gd2';
      $c2['create_thumb'] = true;
      $c2['maintain_ratio'] = false;
      $c2['width'] = 200;
      $c2['height'] = 200;
      $this->load->library('upload', $config1);
      $this->upload->do_upload('files2');
      $data1 = array('upload_data' => $this->upload->data());
      $arr['imgpath'] = base_url('assets/uploadFiles/study/') . $data1['upload_data']['file_name'];
      $arr['imgname'] = $data1['upload_data']['file_name'];
      $this->load->library('image_lib', $c2);
      $this->image_lib->resize();
    }
    // elseif($this->input->post('imgurl')!=''){
    //     $arr['imgpath'] = $this->input->post('imgurl');
    //     $arr['imgname'] = 'noname';
    // }

    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Admin/EmailHeader/');
  }
  public function EmailSignature()
  {
    $tbl = 'signatures';
    $data['emailsignature'] = $this->mm->getAllData($tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('admin/header');
    //$this->load->view('admin/undercon',$data);
    $this->load->view('admin/emailsignature', $data);
    $this->load->view('admin/footer');
  }
  public function addEmailSignature()
  {
    $tbl = 'signatures';
    $arr = array(
      'title' => $this->input->post('title'),
      'signature' => $this->input->post('signature'),
      'created_at' => date('Y-m-d H:i:s'),
    );
    // if($_FILES["files2"]["name"]!=''){
    //      $fname = "IMG_".date("Ymd_His");
    //      $ext=$file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
    //     $config1['upload_path'] = './assets/uploadFiles/study/';
    //     $config1['allowed_types'] = 'gif|jpg|png|jpeg';
    //     $config1['file_name'] = $fname.'.'.$ext;
    //     $c2['image_library'] = 'gd2';
    //     $c2['create_thumb'] = TRUE;
    //     $c2['maintain_ratio'] = FALSE;
    //     $c2['width']         = 200;
    //     $c2['height']       = 200;
    //     $this->load->library('upload', $config1);
    //     $this->upload->do_upload('files2');
    //     $data1 = array('upload_data' => $this->upload->data());
    //     $arr['imgpath'] = base_url('assets/uploadFiles/study/').$data1['upload_data']['file_name'];
    //     $arr['imgname'] = $data1['upload_data']['file_name'];
    //     $this->load->library('image_lib', $c2);
    //     $this->image_lib->resize();
    // }
    // elseif($this->input->post('imgurl')!=''){
    //     $arr['imgpath'] = $this->input->post('imgurl');
    //     $arr['imgname'] = 'noname';
    // }
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Admin/EmailSignature/');
  }
  public function updateEmailSignature()
  {
    $tbl = 'signatures';
    $arr = array(
      'title' => $this->input->post('title'),
      'signature' => $this->input->post('signature'),
    );
    // if($_FILES["files2"]["name"]!=''){
    //      $fname = "IMG_".date("Ymd_His");
    //      $ext=$file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
    //     $config1['upload_path'] = './assets/uploadFiles/study/';
    //     $config1['allowed_types'] = 'gif|jpg|png|jpeg';
    //     $config1['file_name'] = $fname.'.'.$ext;
    //     $c2['image_library'] = 'gd2';
    //     $c2['create_thumb'] = TRUE;
    //     $c2['maintain_ratio'] = FALSE;
    //     $c2['width']         = 200;
    //     $c2['height']       = 200;
    //     $this->load->library('upload', $config1);
    //     $this->upload->do_upload('files2');
    //     $data1 = array('upload_data' => $this->upload->data());
    //     $arr['imgpath'] = base_url('assets/uploadFiles/study/').$data1['upload_data']['file_name'];
    //     $arr['imgname'] = $data1['upload_data']['file_name'];
    //     $this->load->library('image_lib', $c2);
    //     $this->image_lib->resize();
    // }
    // elseif($this->input->post('imgurl')!=''){
    //     $arr['imgpath'] = $this->input->post('imgurl');
    //     $arr['imgname'] = 'noname';
    // }

    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Admin/EmailSignature/');
  }
  public function deleteEmailSignature()
  {
    $tbl = 'signatures';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Admin/EmailSignature');
  }
  public function SenderEmail()
  {
    $tbl = 'tbl_senderemail';
    $data['senderemail'] = $this->mm->getAllData($tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('admin/header');
    //$this->load->view('admin/undercon',$data);
    $this->load->view('admin/senderemail', $data);
    $this->load->view('admin/footer');
  }
  public function addSenderEmail()
  {
    $tbl = 'tbl_senderemail';
    $arr = array(
      'sender_name' => $this->input->post('sender_name'),
      'email' => $this->input->post('email'),
      'created_at' => date('Y-m-d H:i:s'),
    );
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Admin/SenderEmail/');
  }
  public function updateSenderEmail()
  {
    $tbl = 'tbl_senderemail';
    $arr = array(
      'sender_name' => $this->input->post('sender_name'),
      'email' => $this->input->post('email'),
    );

    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Admin/SenderEmail/');
  }
  public function deleteSenderEmail()
  {
    $tbl = 'tbl_senderemail';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Admin/SenderEmail');
  }
  public function SetDefaultEmail()
  {
    $tbl = 'tbl_senderemail';
    $arr = array(
      'is_default' => '0',
    );
    $this->mm->updateTable($arr, $tbl);
    $arr2 = array(
      'is_default' => '1',
    );
    $this->mm->updateData($arr2, $this->uri->segment(3), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Admin/SenderEmail/');
  }

  public function fetch_signature()
  {
    if ($this->input->post('signatureID')) {
      echo $this->mm->fetch_signature($this->input->post('signatureID'));
    }
  }

  public function SetDefaultSign()
  {
    $tbl = 'signatures';
    $arr = array(
      'is_default' => '0',
    );
    $this->mm->updateTable($arr, $tbl);
    $arr2 = array(
      'is_default' => '1',
    );
    $this->mm->updateData($arr2, $this->uri->segment(3), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Admin/EmailSignature/');
  }
  public function Users()
  {
    $tbl = 'leads';
    $data['users'] = $this->mm->getAllData($tbl);

    $this->load->view('admin/header');
    $this->load->view('admin/undercon', $data);
    $this->load->view('admin/users', $data);
    $this->load->view('admin/footer');
  }

  public function import()
  {
    set_time_limit(0);
    ini_set('memory_limit', '512M');

    if (empty($_FILES["csv_file"]["tmp_name"])) {
      echo json_encode([
        'status' => 'error',
        'message' => 'Please choose a CSV file first.',
      ]);
      return;
    }

    $file_data = $this->csvimport->get_array($_FILES["csv_file"]["tmp_name"]);
    if ($file_data === false || empty($file_data)) {
      echo json_encode([
        'status' => 'error',
        'message' => 'CSV file could not be read or does not contain import data.',
      ]);
      return;
    }

    $insertedLeadIds = [];
    $insertedLeadTypes = [];
    $createdAt = date('Y-m-d H:i:s');
    $userid = $this->session->userdata('userid');

    $this->db->trans_start();
    foreach ($file_data as $row) {
      $arr = [
        'name' => isset($row["name"]) ? $row["name"] : '',
        'father' => isset($row["father"]) ? $row["father"] : '',
        'mother' => isset($row["mother"]) ? $row["mother"] : '',
        'email' => isset($row["email"]) ? $row["email"] : '',
        'email2' => isset($row["email2"]) ? $row["email2"] : '',
        'email3' => isset($row["email3"]) ? $row["email3"] : '',
        'mobile' => isset($row["mobile"]) ? $row["mobile"] : '',
        'mobile2' => isset($row["mobile2"]) ? $row["mobile2"] : '',
        'mobile3' => isset($row["mobile3"]) ? $row["mobile3"] : '',
        'city' => isset($row["city"]) ? $row["city"] : '',
        'state' => isset($row["state"]) ? $row["state"] : '',
        'country' => isset($row["country"]) ? $row["country"] : '',
        'pincode' => isset($row["pincode"]) ? $row["pincode"] : '',
        'intrested_course' => isset($row["intrested_course"]) ? $row["intrested_course"] : '',
        'approximate_budget' => isset($row["approximate_budget"]) ? $row["approximate_budget"] : '',
        'neet_qualified' => isset($row["neet_qualified"]) ? $row["neet_qualified"] : '',
        'event' => isset($row["source"]) ? $row["source"] : '',
        'dob' => isset($row["dob"]) ? $row["dob"] : '',
        'cast_category' => isset($row["cast_category"]) ? $row["cast_category"] : '',
        'neet_rank' => isset($row["neet_rank"]) ? $row["neet_rank"] : '',
        'lead_type' => empty($row["lead-type"]) ? 'new' : $row["lead-type"],
        'created_at' => $createdAt,
        'asign' => 1,
      ];
      $this->mm->addData($arr, 'leads');
      $std_id = $this->db->insert_id();
      $insertedLeadIds[] = $std_id;
      $insertedLeadTypes[$std_id] = $arr['lead_type'];
      $arr2 = [
        'std_id' =>  $std_id,
        'userid' =>  $userid,
        'comment' =>  isset($row["comment"]) ? $row["comment"] : '',
      ];
      if (!empty($arr2['comment'])) {
        $this->mm->addData($arr2, 'lead_followups');
      }
    }

    $tids = $this->mm->getTeamIdsByWhr(['automatic_asign_lead' => 1]);
    if ($tids == true && !empty($insertedLeadIds)) {
      foreach ($insertedLeadIds as $leadId) {
        foreach ($tids as $tid) {
          $arr = array(
            'std_id' => $leadId,
            'clr_id' => $tid->id,
            'lead_type' => isset($insertedLeadTypes[$leadId]) ? $insertedLeadTypes[$leadId] : 'new',
            'status' => '1',
            'created_at' => $createdAt,
          );
          $this->mm->addData($arr, 'asigned_leads');
        }
      }

      $this->db->where_in('id', $insertedLeadIds);
      $this->db->update('leads', ['asign' => 0]);
    }

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
      echo json_encode([
        'status' => 'error',
        'message' => 'Import failed while saving data. Please try again.',
      ]);
      return;
    }

    $this->session->set_flashdata('smsg', 'Data import Sucessfully');
    echo json_encode([
      'status' => 'success',
      'message' => count($insertedLeadIds) . ' leads imported successfully.',
    ]);
  }

  public function import_bk()
  {
    $file_data = $this->csvimport->get_array($_FILES["csv_file"]["tmp_name"]);
    foreach ($file_data as $row) {
      $arr = [
        'name' => $row["name"],
        'father' => $row["father"],
        'mother' => $row["mother"],
        'email' => $row["email"],
        'email2' => $row["email2"],
        'email3' => $row["email3"],
        'mobile' => $row["mobile"],
        'mobile2' => $row["mobile2"],
        'mobile3' => $row["mobile3"],
        'city' => $row["city"],
        'state' => $row["state"],
        'country' => $row["country"],
        'pincode' => $row["pincode"],
        'intrested_course' => $row["intrested_course"],
        'approximate_budget' => $row["approximate_budget"],
        'neet_qualified' => $row["neet_qualified"],
        'event' => $row["source"],
        'dob' => $row["dob"],
        'cast_category' => $row["cast_category"],
        'neet_rank' => $row["neet_rank"],
        'lead_type' => $row["lead-type"] == '' ? 'new' : $row["lead-type"],
        'created_at' => date('Y-m-d H:i:s'),
        'asign' => 1,
      ];
      $this->mm->addData($arr, 'leads');
      $std_id = $this->db->insert_id();
      $arr2 = [
        'std_id' =>  $std_id,
        'userid' =>  $this->session->userdata('userid'),
        'comment' =>  $row["comment"],
      ];
      if ($row["comment"] != '') {
        $this->mm->addData($arr2, 'lead_followups');
      }
    }
    $this->session->set_flashdata('smsg', 'Data import Sucessfully');
    //$this->mm->insert($data);
    $ids = $this->mm->getAllData7(['asign' => 1], 'leads');
    $tids = $this->mm->getTeamIdsByWhr(['automatic_asign_lead' => 1]);
    if ($tids == true) {
      foreach ($ids as $row) {
        foreach ($tids as $tid) {
          $web = array(
            'clr_id' => $tid->id,
            'std_id' => $row->id,
          );
          $checkAsignedLead = $this->mm->getCount($web, 'asigned_leads');
          if ($checkAsignedLead == 0) {
            $tbl = 'asigned_leads';
            $arr = array(
              'std_id' => $row->id,
              'clr_id' => $tid->id,
              'lead_type' => $row->lead_type,
              'status' => '1',
              'created_at' => date('Y-m-d H:i:s'),
            );
            $this->mm->addData($arr, 'asigned_leads');
          }
        }
        $this->mm->updateData(['asign' => 0], $row->id, 'leads');
      }
    }
  }


  public function AddReminder()
  {
    //print_r($_POST);die();
    $tbl = 'tbl_reminder';
    $arr = array(
      'std_id' => $this->input->post('id'),
      'followup' => $this->input->post('followup'),
      'comment' => $this->input->post('comment'),
      'status' => '0',
      'created_at' => date('Y-m-d H:i:s'),
    );
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Reminder set Sucessfully.');
    redirect(base_url() . 'Admin/' . $this->uri->segment(3) . '/' . $this->uri->segment(4));
  }
  public function Reminder()
  {
    $this->load->view('admin/header');
    $this->load->view('admin/reminder');
    $this->load->view('admin/footer');
  }
  public function deleteReminder()
  {
    $tbl = 'tbl_reminder';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Admin/' . $this->uri->segment(4) . '/' . $this->uri->segment(5));
  }
  public function AddComment()
  {
    //print_r($_POST);die();
    $tbl = 'lead_followups';
    $arr = array(
      'std_id' => $this->input->post('id'),
      'followup' => $this->input->post('followup'),
      'comment' => $this->input->post('comment'),
      'status' => '0',
      'created_at' => date('Y-m-d H:i:s'),
    );
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Comment added Sucessfully.');
    redirect(base_url() . 'Admin/' . $this->uri->segment(3) . '/' . $this->uri->segment(4));
  }
  // public function Comment()
  // {
  // 	$this->load->view('admin/header');
  // 	$this->load->view('admin/comment');
  // 	$this->load->view('admin/footer');
  // }
  public function deleteComment()
  {
    $tbl = 'lead_followups';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Admin/' . $this->uri->segment(4));
  }

  public function leadtype()
  {
    $data['departments'] = $this->mm->getAllData('lead_departments');
    $tbl = 'lead_types';
    $whr = ['userid' => $_SESSION['userid']];
    $data['leadtype'] = $this->mm->getAllDataByWO('order_weight', 'asc', $whr,  $tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('admin/header', $data);
    $this->load->view('admin/leadtype');
    $this->load->view('admin/footer');
  }
  public function addleadtype()
  {
    $tbl = 'lead_types';
    $chk = $this->mm->getCount(['title' => $this->input->post('title')], $tbl);
    $arr = [
      'userid' => $_SESSION['userid'],
      'title' => $this->input->post('title'),
      'slug' => slugify($this->input->post('title')),
      'department_id' => $this->input->post('department_id'),
      'status' => '1',
    ];
    if ($chk == 0) {
      $this->mm->addData($arr, $tbl);
      $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    } else {
      $this->session->set_flashdata('emsg', 'Record already exist.');
    }
    redirect(base_url('Admin/leadtype/'));
  }
  public function updateleadtype()
  {
    $oldlt = $this->mm->getDataById($this->input->post('id'), 'lead_types');
    $oldltype = $oldlt->slug;
    $slug = slugify($this->input->post('title'));
    $tbl = 'lead_types';
    $arr = [
      'title' => $this->input->post('title'),
      'slug' => slugify($this->input->post('title')),
      'department_id' => $this->input->post('department_id'),
    ];
    $chk = $this->mm->getCount(['title' => $this->input->post('title'), 'id !=' => $this->input->post('id')], $tbl);

    if ($chk == 0) {
      $upd = $this->mm->updateData($arr, $this->input->post('id'), $tbl);
      if ($upd == true) {
        $arr2 = ['lead_type' => $slug];
        $whr = ['lead_type' => $oldltype];
        $this->mm->updateDataWhere($whr, $arr2, 'leads');
        $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
      }
    } else {
      $this->session->set_flashdata('emsg', 'Record already exist.');
    }
    redirect(base_url('Admin/leadtype/'));
  }
  public function deleteleadtype()
  {
    $tbl = 'lead_types';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Admin/leadtype');
  }
  public function Clear()
  {
    unset($_SESSION[$this->uri->segment(3)]);
    redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(4));
  }
  public function ClearAll()
  {
    unset($_SESSION['program']);
    unset($_SESSION['country']);
    unset($_SESSION['state']);
    unset($_SESSION['start_date']);
    unset($_SESSION['end_date']);
    unset($_SESSION['lead_date']);
    redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
  }
  public function ClearCl()
  {
    unset($_SESSION[$this->input->post('sval')]);
  }
  public function ClearAllCl()
  {
    unset($_SESSION['cl_program']);
    unset($_SESSION['cl_country']);
    unset($_SESSION['cl_state']);
    unset($_SESSION['cl_start_date']);
    unset($_SESSION['cl_end_date']);
  }

  public function Clear2()
  {
    unset($_SESSION[$this->uri->segment(3)]);
    redirect(base_url() . 'Admin/ContactInfoLeads/');
  }
  public function ClearAll2()
  {
    unset($_SESSION['program']);
    unset($_SESSION['country']);
    unset($_SESSION['state']);
    redirect(base_url() . 'Admin/ContactInfoLeads/');
  }

  public function Counsellor()
  {
    $tbl = 'users';
    if (isset($_GET['status']) && $_GET['status'] != '') {
      $sts = $_GET['status'] == 'active' ? '1' : '0';
    } else {
      $sts = '1';
    }

    $whr = '(role = "counsellor" or role = "employee") and (status="' . $sts . '")';
    $data['counsellor'] = $this->mm->getAllData7($whr, $tbl);
    $data['franchise'] = $this->mm->getAllData7(['role' => 'franchise', 'status' => 1], $tbl);
    $data['branches'] = $this->mm->getAllData('branches');
    $data['sts'] = $sts;
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('admin/header');
    $this->load->view('admin/counsellor', $data);
    $this->load->view('admin/footer');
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
    $arr = [
      'role' => $this->input->post('role'),
      'loginid' => $loginid,
      'password' => $password,
      'name' => $this->input->post('name'),
      'email' => $this->input->post('email'),
      'mobile' => $this->input->post('mobile'),
      'branch_id' => $this->input->post('branch_id'),
      'status' => '1',
      'created_at' => date('Y-m-d H:i:s'),
    ];
    if ($this->input->post('franchise') != null) {
      $arr['created_by'] = $this->input->post('franchise');
    }
    $this->mm->addData($arr, $tbl);
    $last_id = $this->db->insert_id();
    $depts = $this->input->post('department_id');
    if ($depts != null) {
      for ($i = 0; $i < count($depts); $i++) {
        $chk = $this->mm->getCount(['user_id' => $last_id, 'department_id' => $depts[$i]], 'asign_departments');
        if ($chk == 0) {
          $this->mm->addData(['user_id' => $last_id, 'department_id' => $depts[$i]], 'asign_departments');
        }
      }
    }
    $ofcIds = $this->input->post('office_branch_id');
    if ($ofcIds != null) {
      for ($i = 0; $i < count($ofcIds); $i++) {
        $chk = $this->mm->getCount(['user_id' => $last_id, 'office_branch_id' => $ofcIds[$i]], 'asign_branches');
        if ($chk == 0) {
          $this->mm->addData(['user_id' => $last_id, 'office_branch_id' => $ofcIds[$i]], 'asign_branches');
        }
      }
    }
    $userRole = $this->input->post('user_role');
    if ($userRole != null) {
      for ($i = 0; $i < count($userRole); $i++) {
        $chk = $this->mm->getCount(['user_id' => $last_id, 'role' => $userRole[$i]], 'user_roles');
        if ($chk == 0) {
          $this->mm->addData(['user_id' => $last_id, 'role' => $userRole[$i]], 'user_roles');
        }
      }
    }
    if (!empty($this->input->post('email'))) {

      $dataMail = $arr;

      $this->config->load('email', TRUE);
      $config = $this->config->item('email');

      $this->email->initialize($config);
      $this->email->from("noreply", "Create Id");
      $this->email->to($this->input->post('email'));
      $this->email->subject('Login details');
      $message = $this->load->view('mailTemplate/sendlogindetail', $dataMail, true);
      $this->email->message($message);
      $this->email->send();
    }
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url('Admin/counsellor/'));
  }
  public function updateCounsellor()
  {
    $tbl = 'users';
    $arr = [
      'role' => $this->input->post('role'),
      'name' => $this->input->post('name'),
      'email' => $this->input->post('email'),
      'mobile' => $this->input->post('mobile'),
      'branch_id' => $this->input->post('branch_id'),
    ];
    if ($this->input->post('password') != null) {
      $arr['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
      $arr['password_copy'] = $this->input->post('password');
    }
    if ($this->input->post('franchise') != null) {
      $arr['created_by'] = $this->input->post('franchise');
    }
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $last_id = $this->input->post('id');
    $depts = $this->input->post('department_id');
    if ($depts != null) {
      for ($i = 0; $i < count($depts); $i++) {
        $chk = $this->mm->getCount(['user_id' => $last_id, 'department_id' => $depts[$i]], 'asign_departments');
        if ($chk == 0) {
          $this->mm->addData(['user_id' => $last_id, 'department_id' => $depts[$i]], 'asign_departments');
        }
      }
    }
    $ofcIds = $this->input->post('office_branch_id');
    if ($ofcIds != null) {
      for ($i = 0; $i < count($ofcIds); $i++) {
        $chk = $this->mm->getCount(['user_id' => $last_id, 'office_branch_id' => $ofcIds[$i]], 'asign_branches');
        if ($chk == 0) {
          $this->mm->addData(['user_id' => $last_id, 'office_branch_id' => $ofcIds[$i]], 'asign_branches');
        }
      }
    }
    $userRole = $this->input->post('user_role');
    if ($userRole != null) {
      for ($i = 0; $i < count($userRole); $i++) {
        $chk = $this->mm->getCount(['user_id' => $last_id, 'role' => $userRole[$i]], 'user_roles');
        if ($chk == 0) {
          $this->mm->addData(['user_id' => $last_id, 'role' => $userRole[$i]], 'user_roles');
        }
      }
    }
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url('Admin/counsellor/'));
  }
  public function deleteCounsellor()
  {
    $tbl = 'users';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url('Admin/counsellor'));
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
        'created_at' => date('Y-m-d H:i:s'),
      );

      $this->mm->addData($arr, $tbl);
    }

    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Admin/counsellor/');
  }

  public function Agents()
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
    $where = array('loginid' => $loginid);
    $tbl = 'tbl_agents';
    $loginidc = $this->mm->getCount($where, $tbl);
    if ($loginidc == 1) {
      redirect(base_url() . 'Admin/Agents/');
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
    $data['agents'] = $this->mm->getAllData($tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('admin/header');
    $this->load->view('admin/agents', $data);
    $this->load->view('admin/footer');
  }
  public function addAgents()
  {
    //print_r($_POST);die();
    $tbl = 'tbl_agents';
    $arr = array(
      'loginid' => $this->input->post('loginid'),
      'password' => $this->input->post('password'),
      'name' => $this->input->post('name'),
      'email' => $this->input->post('email'),
      'mobile' => $this->input->post('mobile'),
      'status' => '1',
      'created_at' => date('Y-m-d H:i:s'),
    );
    $this->mm->addData($arr, $tbl);
    if ($this->input->post('sendemail')) {
      if (!empty($this->input->post('email'))) {

        $dataMail = $arr;

        $this->config->load('email', TRUE);
        $config = $this->config->item('email');

        $this->email->initialize($config);
        $this->email->from("noreply", "Create Id");
        $this->email->to($this->input->post('email'));
        $this->email->subject('Login details');
        $message = $this->load->view('mailTemplate/sendlogindetail', $dataMail, true);
        $this->email->message($message);
        $this->email->send();
      }
    }
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Admin/Agents/');
  }
  public function updateAgents()
  {
    $tbl = 'tbl_agents';
    $arr = array(
      'password' => $this->input->post('password'),
      'name' => $this->input->post('name'),
      'email' => $this->input->post('email'),
      'mobile' => $this->input->post('mobile'),
    );

    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Admin/Agents/');
  }
  public function deleteAgents()
  {
    $tbl = 'tbl_agents';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Admin/Agents');
  }

  public function Brochure()
  {
    $tbl = 'tbl_brochure';
    //$data['Brochure']=$this->mm->getAllData($tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('admin/header');
    $this->load->view('admin/Brochure', $data);
    $this->load->view('admin/footer');
  }
  public function addBrochure()
  {
    //print_r($_FILES['files']);die();
    $tbl = 'tbl_brochure';
    if (!empty($_FILES['upload_Files']['name'])) {
      $filesCount = count($_FILES['upload_Files']['name']);
      for ($i = 0; $i < $filesCount; $i++) {
        $_FILES['upload_File']['name'] = $_FILES['upload_Files']['name'][$i];
        $_FILES['upload_File']['type'] = $_FILES['upload_Files']['type'][$i];
        $_FILES['upload_File']['tmp_name'] = $_FILES['upload_Files']['tmp_name'][$i];
        $_FILES['upload_File']['error'] = $_FILES['upload_Files']['error'][$i];
        $_FILES['upload_File']['size'] = $_FILES['upload_Files']['size'][$i];
        $uploadPath = './assets/uploadFiles/brochure/';
        $config['upload_path'] = $uploadPath;
        $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx|mp4|csv|xlsm|xlsb|xltx|xltm|xlsx';
        $this->load->library('upload', $config);
        $this->upload->initialize($config);
        if ($this->upload->do_upload('upload_File')) {
          $fileData = $this->upload->data();
          $uploadData[$i]['imgname'] = $fileData['file_name'];
          $uploadData[$i]['file_type'] = $_FILES['upload_File']['type'];
          $uploadData[$i]['imgpath'] = base_url('assets/uploadFiles/brochure/') . $fileData['file_name'];
          $uploadData[$i]['uid'] = $this->input->post('uid');
          $uploadData[$i]['title'] = $this->input->post('title');
          $uploadData[$i]['created_at'] = date("Y-m-d H:i:s");
        }
      }
      if (!empty($uploadData)) {
        //Insert file information into the database
        $insert = $this->mm->insert2($uploadData, $tbl);

        $statusMsg = $insert ? 'Files uploaded successfully.' : 'Some problem occurred, please try again.';
        $this->session->set_flashdata('smsg', $statusMsg);
      }
      redirect(base_url() . 'Admin/Brochure/' . $this->input->post('uid'));
    }
  }
  public function updateBrochure()
  {
    //print_r($_FILES);print_r($_POST);die();
    $tbl = 'tbl_brochure';
    $un = trim(str_replace(' ', '-', $this->input->post('title')), '-');
    $arr = array(
      'uid' => $this->input->post('uid'),
      'title' => $this->input->post('title'),
    );
    if ($_FILES["upload_File"]["name"] != '') {
      $fname = $un . "_" . date("Ymd_His");
      $ext = $file_ext = pathinfo($_FILES["upload_File"]["name"], PATHINFO_EXTENSION);
      $config1['upload_path'] = './assets/uploadFiles/brochure/';
      $config1['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx|mp4|csv|xlsm|xlsb|xltx|xltm|xlsx';
      $config1['file_name'] = $fname . '.' . $ext;
      // $c2['image_library'] = 'gd2';
      // $c2['create_thumb'] = TRUE;
      // $c2['maintain_ratio'] = FALSE;
      // $c2['width']         = 200;
      // $c2['height']       = 200;
      $this->load->library('upload', $config1);
      $this->upload->do_upload('upload_File');
      $data1 = array('upload_data' => $this->upload->data());
      $arr['imgpath'] = base_url('assets/uploadFiles/brochure/') . $data1['upload_data']['file_name'];
      $arr['imgname'] = $data1['upload_data']['file_name'];
      $arr['file_type'] = $_FILES["upload_File"]["type"];
      // $this->load->library('image_lib', $c2);
      // $this->image_lib->resize();
    }
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Admin/Brochure/' . $this->input->post('uid'));
  }
  public function DeleteBrochure()
  {
    $tbl = 'tbl_brochure';
    $id = $this->uri->segment('3');
    $img = $this->uri->segment('4');
    $res = $this->mm->deleteBrochure($id, $img, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Admin/Brochure/' . $this->uri->segment(5));
  }

  public function Universities()
  {
    $tbl = 'universities';
    $data['Universities'] = $this->mm->getAllData($tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }

    $this->load->view('admin/header');
    $this->load->view('admin/universities', $data);
    $this->load->view('admin/footer');
  }
  public function addUniversities()
  {
    // This function expects the input to be UTF-8 encoded.
    $uname = $this->slugify($this->input->post('name'));
    $tbl = 'universities';
    $arr = array(
      'name' => trim(preg_replace('/\s+/', ' ', $this->input->post('name'))),
      'uname' => $uname,
      'country' => $this->input->post('country'),
      'intake' => $this->input->post('intake'),
      'type1' => $this->input->post('type1'),
      'amount1' => $this->input->post('amount1'),
      'type2' => $this->input->post('type2'),
      'amount2' => $this->input->post('amount2'),
      'location' => $this->input->post('location'),
      'founded' => $this->input->post('founded'),
      'rank' => $this->input->post('rank'),
      'inst_type' => $this->input->post('inst_type'),
      'email' => $this->input->post('email'),
      'cc' => $this->input->post('cc'),
      'about' => $this->input->post('about'),
      'post_graduation_work_permit' => $this->input->post('post_graduation_work_permit'),
      'internship_participation' => $this->input->post('internship_participation'),
      'work_while_studying' => $this->input->post('work_while_studying'),
      'offer_later' => $this->input->post('offer_later'),
      'accommodations' => $this->input->post('accommodations'),
      'status' => '1',
      'created_at' => date('Y-m-d H:i:s'),
    );
    if ($_FILES["files"]["name"] != '') {
      $fname = "IMG_" . date("Ymd_His");
      $ext = $file_ext = pathinfo($_FILES["files"]["name"], PATHINFO_EXTENSION);
      $config1['upload_path'] = './assets/uploadFiles/study/';
      $config1['allowed_types'] = 'gif|jpg|png|jpeg';
      $config1['file_name'] = $fname . '.' . $ext;
      $this->load->library('upload', $config1);
      $this->upload->do_upload('files');
      $data1 = array('upload_data' => $this->upload->data());
      $arr['imgpath'] = $data1['upload_data']['file_name'];
    }
    // if($_FILES["files2"]["name"]!=''){
    //      $fname = "IMG_".date("Ymd_His");
    //      $ext=$file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
    //     $config1['upload_path'] = './assets/uploadFiles/study/';
    //     $config1['allowed_types'] = 'gif|jpg|png|jpeg';
    //     $config1['file_name'] = $fname.'.'.$ext;
    //     $c2['image_library'] = 'gd2';
    //     $c2['create_thumb'] = TRUE;
    //     $c2['maintain_ratio'] = FALSE;
    //     $c2['width']         = 200;
    //     $c2['height']       = 200;
    //     $this->load->library('upload', $config1);
    //     $this->upload->do_upload('files2');
    //     $data1 = array('upload_data' => $this->upload->data());
    //     $arr['bannerpath']=$data1['upload_data']['file_name'];
    //     $this->load->library('image_lib', $c2);
    //     $this->image_lib->resize();
    // }

    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Admin/Universities');
  }
  public function updateUniversities()
  {
    $uname = $this->slugify($this->input->post('name'));
    $tbl = 'universities';
    $arr = array(
      'name' => trim(preg_replace('/\s+/', ' ', $this->input->post('name'))),
      'uname' => $uname,
      'country' => $this->input->post('country'),
      'intake' => $this->input->post('intake'),
      'type1' => $this->input->post('type1'),
      'amount1' => $this->input->post('amount1'),
      'type2' => $this->input->post('type2'),
      'amount2' => $this->input->post('amount2'),
      'location' => $this->input->post('location'),
      'founded' => $this->input->post('founded'),
      'rank' => $this->input->post('rank'),
      'inst_type' => $this->input->post('inst_type'),
      'email' => $this->input->post('email'),
      'cc' => $this->input->post('cc'),
      'about' => $this->input->post('about'),
      'post_graduation_work_permit' => $this->input->post('post_graduation_work_permit'),
      'internship_participation' => $this->input->post('internship_participation'),
      'work_while_studying' => $this->input->post('work_while_studying'),
      'offer_later' => $this->input->post('offer_later'),
      'accommodations' => $this->input->post('accommodations'),
    );
    if ($_FILES["files"]["name"] != '') {
      $fname = "IMG_" . date("Ymd_His");
      $ext = $file_ext = pathinfo($_FILES["files"]["name"], PATHINFO_EXTENSION);
      $config1['upload_path'] = './assets/uploadFiles/study/';
      $config1['allowed_types'] = 'gif|jpg|png|jpeg';
      $config1['file_name'] = $fname . '.' . $ext;
      $this->load->library('upload', $config1);
      $this->upload->do_upload('files');
      $data1 = array('upload_data' => $this->upload->data());
      $arr['imgpath'] = $data1['upload_data']['file_name'];
    }
    // if($_FILES["files2"]["name"]!=''){
    //      $fname = "IMG_".date("Ymd_His");
    //      $ext=$file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
    //     $config1['upload_path'] = './assets/uploadFiles/study/';
    //     $config1['allowed_types'] = 'gif|jpg|png|jpeg';
    //     $config1['file_name'] = $fname.'.'.$ext;
    //     $c2['image_library'] = 'gd2';
    //     $c2['create_thumb'] = TRUE;
    //     $c2['maintain_ratio'] = FALSE;
    //     $c2['width']         = 200;
    //     $c2['height']       = 200;
    //     $this->load->library('upload', $config1);
    //     $this->upload->do_upload('files2');
    //     $data1 = array('upload_data' => $this->upload->data());
    //     $arr['bannerpath']=$data1['upload_data']['file_name'];
    //     $this->load->library('image_lib', $c2);
    //     $this->image_lib->resize();
    // }
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Admin/Universities');
  }
  public function deleteUniversities()
  {
    $id = $this->uri->segment('3');
    $img = $this->uri->segment('4');
    $res = $this->mm->deleteUniversities($id, $img);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Admin/Universities');
  }
  public function Test()
  {
    //error_reporting(E_ALL);
    //print_r($_POST);die();
    // if($this->input->post('btn_delete1')){
    //     echo $this->input->post('btn_delete1');
    // }else{
    //     echo "no";
    // }
    $formSubmit = $this->input->post('btn_delete1');
    if ($formSubmit == 'delete') {
      //print_r($_POST['selected_id']);die();
      $ids = $_POST['selected_id'];
      // $all_id = array();
      //     foreach($_POST['selected_id'] as $row){
      //          $all_id[] = $row;
      //      }
      //      $all_idimp = implode(",",$all_id);
      // $ids = explode(",", $all_idimp);
      // echo '<br>';
      //print_r($ids);
      $tbl = 'leads';
      $res = $this->mm->deleteBulk($ids, $tbl);
      if ($res == true) {
        $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
      } else {
        $this->session->set_flashdata('emsg', 'Record not deleted. Error...');
      }
      redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
    }
    if ($formSubmit == 'view') {
      $col = 'id';
      $ids = $_POST['selected_id'];
      $tbl = 'leads';
      $data['alllead'] = $this->mm->getWhereIn($col, $ids, $tbl);
      //print_r($data['alllead']);die();
      $this->load->view('admin/header');
      $this->load->view('admin/bulkemail', $data);
      $this->load->view('admin/footer');
    }
    if ($formSubmit == 'asign') {
      $col = 'id';
      $ids = $_POST['selected_id'];
      $tbl = 'leads';
      $data['alllead'] = $this->mm->getWhereIn($col, $ids, $tbl);
      //print_r($data['alllead']);die();
      $this->load->view('admin/header');
      $this->load->view('admin/asign', $data);
      $this->load->view('admin/footer');
    }
    if ($formSubmit == 'moveto') {
      $col = 'id';
      $ids = $_POST['selected_id'];
      $tbl = 'leads';
      $data['alllead'] = $this->mm->getWhereIn($col, $ids, $tbl);
      //print_r($data['alllead']);die();
      $this->load->view('admin/header');
      $this->load->view('admin/moveto', $data);
      $this->load->view('admin/footer');
    }
    if ($formSubmit == 'markcall') {
      $ids = $_POST['selected_id'];
      foreach ($ids as $rowid) {
        $rowid = $rowid;
        $tbl = 'leads';
        $arr = array(
          'called' => '1',
        );
        $this->mm->updateData($arr, $rowid, $tbl);
      }
      $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
      redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
    }
    if ($formSubmit == 'marknotcall') {
      $ids = $_POST['selected_id'];
      foreach ($ids as $rowid) {
        $rowid = $rowid;
        $tbl = 'leads';
        $arr = array(
          'called' => '0',
        );
        $this->mm->updateData($arr, $rowid, $tbl);
      }
      $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
      redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
    }
    if ($formSubmit == 'wapp') {
      $ids = $_POST['selected_id'];
      foreach ($ids as $rowid) {
        $rowid = $rowid;
        $tbl = 'leads';
        $arr = array(
          'wapp' => '1',
        );
        $this->mm->updateData($arr, $rowid, $tbl);
      }
      $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
      redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
    }
    if ($formSubmit == 'uwapp') {
      $ids = $_POST['selected_id'];
      foreach ($ids as $rowid) {
        $rowid = $rowid;
        $tbl = 'leads';
        $arr = array(
          'wapp' => '0',
        );
        $this->mm->updateData($arr, $rowid, $tbl);
      }
      $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
      redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
    }
  }

  public function SendBulkEmail()
  {
    //print_r($_POST);die();

    $id = explode(',', $this->input->post('ids'));
    array_pop($id);
    //print_r($id);die();
    foreach ($id as $rowid) {
      $rowid = $rowid;
      $ts = 'leads';
      $stud = $this->mm->getDataById($rowid, $ts);
      //print_r($stud);
      $tbl = 'tbl_chats';
      $arr = array(
        'enq_id' => $rowid,
        'msg' => $this->input->post('p'),
        'sender' => 'admin',
        'senddate' => date('Y-m-d H:i:s'),
      );
      $this->mm->addData($arr, $tbl);

      if ($stud->lead_type == 'new') {
        $arr2 = array(
          'lead_type' => 'ongoing',
        );
        $this->mm->updateData($arr2, $stud->id, 'leads');
      }
      $arr3 = array(
        'program' => $this->input->post('sg'),
        'egreeting' => $this->input->post('egreeting'),
        'greetname' => $stud->name,
        'email' => $stud->email,
        'p' => $this->input->post('p'),
        'postsignature' => $this->input->post('postsignature'),
        'senderemail' => $this->input->post('senderemail'),
        'pmobile' => $stud->mobile,
      );
      if (!empty($stud->email)) {

        $dataMail = $arr3;

        $this->config->load('email', TRUE);
        $config = $this->config->item('email');

        $this->email->initialize($config);
        $this->email->from($this->input->post('senderemail'), "Aman Ahlawat");
        $this->email->to($stud->email);
        $this->email->subject('Aman Ahlawat');
        $message = $this->load->view('mailTemplate/replyemail', $dataMail, true);
        $this->email->message($message);
        $this->email->send();
      }
    }

    $this->session->set_flashdata('smsg', 'Email sent Succesfully.');
    redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
  }

  public function AsignLead()
  {
    //print_r($_POST);die();
    $id = explode(',', $this->input->post('ids'));
    array_pop($id);
    //print_r($id);die();
    foreach ($id as $rowid) {
      $rowid = $rowid;
      $web = array(
        'clr_id' => $this->input->post('clr_id'),
        'std_id' => $rowid,
      );
      $checkAsignedLead = $this->mm->getCount($web, 'asigned_leads');
      if ($checkAsignedLead == 0) {
        $tbl = 'asigned_leads';
        $arr = array(
          'std_id' => $rowid,
          'clr_id' => $this->input->post('clr_id'),
          'status' => '1',
          'created_at' => date('Y-m-d H:i:s'),
        );
        $this->mm->addData($arr, $tbl);
      }
    }

    $this->session->set_flashdata('smsg', 'Leads asigned Succesfully.');
    redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
  }

  public function MoveLeads()
  {
    //print_r($_POST);die();
    $id = explode(',', $this->input->post('ids'));
    array_pop($id);
    //print_r($id);die();
    foreach ($id as $rowid) {
      $rowid = $rowid;
      $tbl = 'leads';
      $arr = array(
        'lead_type' => $this->input->post('lead_type'),
      );
      $this->mm->updateData($arr, $rowid, $tbl);
    }
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
  }
  public function setNumber()
  {
    if ($this->input->post('limit_per_page')) {
      $_SESSION['limit_per_page'] = $this->input->post('limit_per_page');
    } else {
      $_SESSION['limit_per_page'] = '100';
    }
  }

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
  public function setPageNumberCl()
  {
    if ($this->input->post('uri3')) {
      $_SESSION['cl_leadtype'] = $this->input->post('uri3');
      $_SESSION['page_number'] = '1';
    } else {
      $_SESSION['cl_leadtype'] = 'new';
      $_SESSION['page_number'] = '1';
    }
  }

  public function updateMobile()
  {
    if ($this->input->post('mobile')) {
      $arr = array('mobile' => $this->input->post('mobile'));
      echo $this->mm->updateData($arr, $this->input->post('id'), 'leads');
    }
  }
  public function updateCourse()
  {
    if ($this->input->post('course')) {
      $arr = array('intrested_course' => $this->input->post('course'));
      echo $this->mm->updateData($arr, $this->input->post('id'), 'leads');
    }
  }

  public function updateEmail()
  {
    if ($this->input->post('email')) {
      $arr = array('email' => $this->input->post('email'));
      echo $this->mm->updateData($arr, $this->input->post('id'), 'leads');
    }
  }
  public function updateName()
  {
    if ($this->input->post('name')) {
      $arr = array('name' => $this->input->post('name'));
      echo $this->mm->updateData($arr, $this->input->post('id'), 'leads');
    }
  }
  public function updateField()
  {
    if ($this->input->post('val')) {
      $arr = array($this->input->post('col') => $this->input->post('val'));
      echo $this->mm->updateData($arr, $this->input->post('id'), $this->input->post('tbl'));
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
        'country' => $this->input->post('ucountry'),
      );
      echo $this->mm->updateData($arr, $this->input->post('id'), 'leads');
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
        'intrested_course' => $this->input->post('course'),
      );
      echo $this->mm->updateData($arr, $this->input->post('id'), 'leads');
    }
  }
  public function ContactInfoLeads()
  {
    $this->load->view('admin/header');
    $this->load->view('admin/continfoleads');
    $this->load->view('admin/footer');
  }
  public function getInfoLeads()
  {
    $this->load->view('admin/header');
    $this->load->view('admin/get-info');
    $this->load->view('admin/footer');
  }
  public function migrationInfoLeads()
  {
    $this->load->view('admin/header');
    $this->load->view('admin/migration-info');
    $this->load->view('admin/footer');
  }

  public function counsellorProfile()
  {
    $this->load->view('admin/header');
    $this->load->view('admin/cprofile');
    $this->load->view('admin/footer');
  }

  public function DeleteAjax()
  {
    if ($this->input->post('id')) {
      echo $this->mm->deleteData($this->input->post('id'), $this->input->post('tbl'));
    }
  }
  public function deleteRow()
  {
    if ($this->input->post('u_id')) {
      $whr = array('u_id' => $this->input->post('u_id'));
      echo $this->mm->deleteByWhere($whr, $this->input->post('tbl'));
    }
  }
  public function deleteFees()
  {
    $whr = array('u_id' => $this->input->post('u_id'), 'program' => $this->input->post('program'));
    echo $this->mm->deleteByWhere($whr, $this->input->post('tbl'));
  }

  public function setuB()
  {
    if ($this->input->post('id')) {
      $id = $this->input->post('id');
      $val = $this->input->post('val');
      if ($val == 1) {
        $val = 0;
      } elseif ($val == 0) {
        $val = 1;
      }
      $arr = array('ub' => $val);
      echo $this->mm->updateData($arr, $this->input->post('id'), 'users');
    }
  }
  public function Agent()
  {
    $data['agent'] = $this->mm->getAllData('tbl_agent');
    $this->load->view('admin/header');
    $this->load->view('admin/agent', $data);
    $this->load->view('admin/footer');
  }
  public function AgentProfile()
  {
    $data['agent'] = $this->mm->getAllData3('agentid', $this->uri->segment(3), 'tbl_agent');
    $this->load->view('admin/header');
    $this->load->view('admin/agentprofile', $data);
    $this->load->view('admin/footer');
  }
  public function allowLogin()
  {
    if ($this->input->post('id')) {
      $id = $this->input->post('id');
      $val = $this->input->post('val');
      if ($val == 1) {
        $val = 0;
      } elseif ($val == 0) {
        $val = 1;
      }
      $arr = array('is_valid' => $val);
      echo $this->mm->updateData($arr, $this->input->post('id'), 'tbl_agent');
    }
  }
  public function updateAgreement()
  {
    $tbl = 'tbl_agent';
    $arr = array(
      'agreement_date' => date('Y-m-d H:i:s'),
    );
    if ($_FILES["files"]["name"] != '') {
      $fname = "Agreement_" . $this->uri->segment(3) . "_" . date("Ymd_His");
      $ext = $file_ext = pathinfo($_FILES["files"]["name"], PATHINFO_EXTENSION);
      $config1['upload_path'] = './assets/uploadFiles/agent/';
      $config1['allowed_types'] = 'gif|jpg|png|jpeg|pdf|docx';
      $config1['file_name'] = $fname . '.' . $ext;
      $this->load->library('upload', $config1);
      if ($this->upload->do_upload('files')) {
        $data1 = array('upload_data' => $this->upload->data());
        $arr['agreement_path'] = base_url('assets/uploadFiles/agent/') . $data1['upload_data']['file_name'];
        $arr['agreement_name'] = $data1['upload_data']['file_name'];
      } else {
        $this->session->set_flashdata('emsg', 'Corrupt file.');
        redirect(base_url() . 'Admin/AgentProfile/' . $this->uri->segment(3));
      }
    }
    $where = array('agentid' => $this->uri->segment(3));
    $this->mm->updateDataWhere($where, $arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Admin/AgentProfile/' . $this->uri->segment(3));
  }
  public function updateCertificate()
  {
    $tbl = 'tbl_agent';
    $arr = array(
      'certificate_date' => date('Y-m-d H:i:s'),
    );
    if ($_FILES["files"]["name"] != '') {
      $fname = "Certificate_" . $this->uri->segment(3) . "_" . date("Ymd_His");
      $ext = $file_ext = pathinfo($_FILES["files"]["name"], PATHINFO_EXTENSION);
      $config1['upload_path'] = './assets/uploadFiles/agent/';
      $config1['allowed_types'] = 'gif|jpg|png|jpeg|pdf|docx';
      $config1['file_name'] = $fname . '.' . $ext;
      $this->load->library('upload', $config1);
      if ($this->upload->do_upload('files')) {
        $data1 = array('upload_data' => $this->upload->data());
        $arr['certificate_path'] = base_url('assets/uploadFiles/agent/') . $data1['upload_data']['file_name'];
        $arr['certificate_name'] = $data1['upload_data']['file_name'];
      } else {
        $this->session->set_flashdata('emsg', 'Corrupt file.');
        redirect(base_url() . 'Admin/AgentProfile/' . $this->uri->segment(3));
      }
    }
    $where = array('agentid' => $this->uri->segment(3));
    $this->mm->updateDataWhere($where, $arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Admin/AgentProfile/' . $this->uri->segment(3));
  }
  public function BulkAction()
  {
    $formSubmit = $this->input->post('btn_delete1');
    if ($formSubmit == 'delete') {
      //print_r($_POST['selected_id']);die();
      $ids = $_POST['selected_id'];
      // $all_id = array();
      //     foreach($_POST['selected_id'] as $row){
      //          $all_id[] = $row;
      //      }
      //      $all_idimp = implode(",",$all_id);
      // $ids = explode(",", $all_idimp);
      // echo '<br>';
      //print_r($ids);
      $tbl = 'leads';
      $res = $this->mm->deleteBulk($ids, $tbl);
      if ($res == true) {
        $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
      } else {
        $this->session->set_flashdata('emsg', 'Record not deleted. Error...');
      }
      redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
    }
    if ($formSubmit == 'asignbrochure') {
      $col = 'id';
      $ids = $_POST['selected_id'];
      $data['allbrochure'] = $this->mm->getWhereIn($col, $ids, 'universities');
      $data['utype'] = 'agent';
      //print_r($data['alllead']);die();
      $this->load->view('admin/header');
      $this->load->view('admin/asignbrochure', $data);
      $this->load->view('admin/footer');
    }
    if ($formSubmit == 'asignbrochuretoc') {
      $col = 'id';
      $ids = $_POST['selected_id'];
      $data['allbrochure'] = $this->mm->getWhereIn($col, $ids, 'universities');
      $data['utype'] = 'alluser';
      $this->load->view('admin/header');
      $this->load->view('admin/asignbrochure', $data);
      $this->load->view('admin/footer');
    }
  }
  public function AsignBrochure()
  {
    if ($this->input->post('ids')) {
      $id = $this->input->post('ids');
      for ($count = 0; $count < count($id); $count++) {
        $web = array(
          'usertype' => 'counsellor',
          'userid' => $this->input->post('clr_id'),
          'unid' => $id[$count],
        );
        $checkAsignedBr = $this->mm->getCount($web, 'tbl_asignbrochure');
        if ($checkAsignedBr == 0) {
          $tbl = 'tbl_asignbrochure';
          $arr = array(
            'usertype' => 'counsellor',
            'userid' => $this->input->post('clr_id'),
            'unid' => $id[$count],
            'status' => '1',
            'created_at' => date('Y-m-d H:i:s'),
          );
          $this->mm->addData($arr, $tbl);
        }
      }
    }
  }
  public function AsignBrochuretoAgent()
  {
    if ($this->input->post('ids')) {
      $id = $this->input->post('ids');
      for ($count = 0; $count < count($id); $count++) {
        $web = array(
          'usertype' => 'agent',
          'userid' => $this->input->post('clr_id'),
          'unid' => $id[$count],
        );
        $checkAsignedBr = $this->mm->getCount($web, 'tbl_asignbrochure');
        if ($checkAsignedBr == 0) {
          $tbl = 'tbl_asignbrochure';
          $arr = array(
            'usertype' => 'agent',
            'userid' => $this->input->post('clr_id'),
            'unid' => $id[$count],
            'status' => '1',
            'created_at' => date('Y-m-d H:i:s'),
          );
          $this->mm->addData($arr, $tbl);
        }
      }
    }
  }
  public function AsignBrochuretoFrnch()
  {
    if ($this->input->post('ids')) {
      $id = $this->input->post('ids');
      for ($count = 0; $count < count($id); $count++) {
        $web = array(
          'usertype' => 'franchise',
          'userid' => $this->input->post('clr_id'),
          'unid' => $id[$count],
        );
        $checkAsignedBr = $this->mm->getCount($web, 'tbl_asignbrochure');
        if ($checkAsignedBr == 0) {
          $tbl = 'tbl_asignbrochure';
          $arr = array(
            'usertype' => 'franchise',
            'userid' => $this->input->post('clr_id'),
            'unid' => $id[$count],
            'status' => '1',
            'created_at' => date('Y-m-d H:i:s'),
          );
          $this->mm->addData($arr, $tbl);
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
      $arr = array($col => $val);
      echo $this->mm->updateData($arr, $id, $tbl);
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
        $arr = array($col => $val);
        $done = $this->mm->updateData($arr, $id[$count], $tbl);
        // if ($done) {
        //     if ($col == 'lead_type') {
        //         //$this->mm->updateData($arr, $id[$count], $tbl);
        //         $this->mm->updateDataWhere(['std_id' => $id[$count]], $arr, $tbl);
        //     } else {
        //         exit;
        //     }
        // }
      }
    }
  }
  public function ajaxBulkDelete()
  {
    if ($this->input->post('ids')) {
      $id = $this->input->post('ids');
      $tbl = $this->input->post('tbl');
      for ($count = 0; $count < count($id); $count++) {
        echo $this->mm->deleteData($id[$count], $tbl);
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
          'clr_id' => $clr_id,
        );
        echo $this->mm->deleteByWhere($where, $tbl);
      }
    }
  }
  public function DeleteAjaxAsignLead()
  {
    if ($this->input->post('id')) {
      $id = $this->input->post('id');
      $tbl = $this->input->post('tbl');
      $clr_id = $this->input->post('clr_id');
      $where = array(
        'std_id' => $id,
        'clr_id' => $clr_id,
      );
      echo $this->mm->deleteByWhere($where, $tbl);
    }
  }

  public function ajaxAsignLeads2()
  {
    if ($this->input->post('ids')) {
      $id = $this->input->post('ids');
      for ($count = 0; $count < count($id); $count++) {
        $web = array(
          'clr_id' => $this->input->post('clr_id'),
          'std_id' => $id[$count],
        );
        $checkAsignedLead = $this->mm->getCount($web, 'asigned_leads');
        if ($checkAsignedLead == 0) {
          $tbl = 'asigned_leads';
          $arr = array(
            'std_id' => $id[$count],
            'clr_id' => $this->input->post('clr_id'),
            'status' => '1',
            'created_at' => date('Y-m-d H:i:s'),
          );
          $this->mm->addData($arr, 'asigned_leads');
        }
      }
    }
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
          'std_id' => $id[$count],
        );
        $checkAsignedLead = $this->mm->getCount($web, 'asigned_leads');
        if ($checkAsignedLead == 0) {
          $tbl = 'asigned_leads';
          $arr = array(
            'std_id' => $id[$count],
            'clr_id' => $this->input->post('clr_id'),
            'status' => '1',
            'created_at' => date('Y-m-d H:i:s'),
          );
          $this->mm->addData($arr, 'asigned_leads');
        }
      }
    }
  }
  public function ajaxUnAsignLeads()
  {
    if ($this->input->post('ids')) {
      //$email_to = $this->input->post('email_to');
      //$role = $this->input->post('role');
      $id = $this->input->post('ids');
      for ($count = 0; $count < count($id); $count++) {
        $web = array(
          'clr_id' => $this->input->post('clr_id'),
          'std_id' => $id[$count],
        );
        $checkAsignedLead = $this->mm->getCount($web, 'asigned_leads');
        if ($checkAsignedLead >= 0) {
          $tbl = 'asigned_leads';
          $where = array(
            'std_id' => $id[$count],
            'clr_id' => $this->input->post('clr_id'),
          );
          $this->mm->deleteByWhere($where, $tbl);
        }
      }
    }
  }
  public function ajaxAsignUni()
  {
    if ($this->input->post('ids')) {
      $id = $this->input->post('ids');
      for ($count = 0; $count < count($id); $count++) {
        $web = array(
          'lp_id' => $this->input->post('clr_id'),
          'uni_id' => $id[$count],
        );
        $checkAsignedLead = $this->mm->getCount($web, 'tbl_asignuni');
        if ($checkAsignedLead == 0) {
          $tbl = 'tbl_asignuni';
          $arr = array(
            'uni_id' => $id[$count],
            'lp_id' => $this->input->post('clr_id'),
            'status' => '1',
            'created_at' => date('Y-m-d H:i:s'),
          );
          $this->mm->addData($arr, 'tbl_asignuni');
        }
      }
    }
  }

  public function duplicate()
  {
    // $samedid = $this->mm->getAllData7(array('mobile 1=' => '',), 'leads');
    // $room_id = array();
    // foreach ($samedid as $row) {
    //     $dex = $this->mm->getCount(array('mobile' => $row->mobile,), 'leads');
    //     if ($dex > 1) {
    //         $room_id[] = $row->id;
    //     }
    // }
    // printArray($room_id);
    // $room = implode(",", $room_id);
    // $ids = explode(",", $room);
    // $array = $this->mm->test($ids);
    // printArray($array);
    // die();
    $this->load->view('admin/header');
    $this->load->view('admin/duplicate');
    $this->load->view('admin/footer');
  }
  public function AgentStudent()
  {
    $this->load->view('admin/header');
    $this->load->view('admin/agentstudentleads');
    $this->load->view('admin/footer');
  }
  public function Trash()
  {
    $limit_per_page = isset($_SESSION['limit_per_page']) ? $_SESSION['limit_per_page'] : '10';
    $page_number = isset($_SESSION['page_number']) ? $_SESSION['page_number'] : '1';
    $data['limit_per_page'] = $limit_per_page;

    $wd['trash'] = 1;
    $tbl = 'leads';

    $page = is_numeric($page_number) ? ($page_number - 1) : 0;
    $data['count'] = $this->mm->getCount($wd, $tbl);
    $data['rows'] = $this->mm->getAllData9PerPage($limit_per_page, $page * $limit_per_page, $wd, $tbl);

    $data['pn'] = $page_number;
    $data['start'] = ((($data['pn'] - 1) * $limit_per_page) + 1);
    $tp = intval(($data['count'] / $data['limit_per_page']));
    if ($data['pn'] > $tp) {
      $data['end'] = $data['count'];
    } else {
      $data['end'] = $data['start'] + ($limit_per_page - 1);
    }
    $data['i'] = $data['start'];
    $data['tp'] = ceil($data['count'] / $data['limit_per_page']);

    $this->load->view('admin/header', $data);
    $this->load->view('admin/trash');
    $this->load->view('admin/footer');
  }
  public function setPageTab()
  {
    if ($this->input->post('val')) {
      $_SESSION['c_page_tab'] = $this->input->post('val');
    }
  }

  public function Employees()
  {
    $tbl = 'users';
    $data['employees'] = $this->mm->getAllData7(array('role' => 'employee'), $tbl);
    if ($this->uri->segment(2) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(3), $tbl);
    }
    $this->load->view('admin/header');
    $this->load->view('admin/employees', $data);
    $this->load->view('admin/footer');
  }
  public function addEmployees()
  {
    //print_r($_POST);die();
    $tbl = 'users';
    $loginid = '';
    $password = $this->generatePass(8);
    while ($loginid == '') {
      $loginid = $this->generateId2('EMP', 'users');
    }
    $arr = array(
      'loginid' => $loginid,
      'password' => $password,
      'name' => $this->input->post('name'),
      'email' => $this->input->post('email'),
      'mobile' => $this->input->post('mobile'),
      'status' => '1',
      'created_at' => date('Y-m-d H:i:s'),
    );
    $this->mm->addData($arr, $tbl);
    if ($this->input->post('sendemail')) {
      if (!empty($this->input->post('email'))) {

        $dataMail = $arr;

        $this->config->load('email', TRUE);
        $config = $this->config->item('email');

        $this->email->initialize($config);
        $this->email->from("noreply", "Create Id");
        $this->email->to($this->input->post('email'));
        $this->email->subject('Login details');
        $message = $this->load->view('mailTemplate/empmail', $dataMail, true);
        $this->email->message($message);
        $this->email->send();
      }
    }
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url('employees'));
  }
  public function updateEmployees()
  {
    $tbl = 'users';
    $arr = array(
      'name' => $this->input->post('name'),
      'email' => $this->input->post('email'),
      'mobile' => $this->input->post('mobile'),
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url('employees'));
  }
  public function Employee()
  {
    $this->load->view('admin/header');
    $this->load->view('admin/empprofile');
    $this->load->view('admin/footer');
  }
  public function updEmpTab()
  {
    if ($this->input->post('val')) {
      $_SESSION['emp_page_tab'] = $this->input->post('val');
    }
  }
  public function updApptrackStdTab()
  {
    if ($this->input->post('val')) {
      $_SESSION['apptrs_page_tab'] = $this->input->post('val');
    }
  }

  public function AppTrackStudent()
  {
    $tbl = 'tbl_apptrackstudent';
    $data['employees'] = $this->mm->getAllData($tbl);
    if ($this->uri->segment(2) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(3), $tbl);
    }
    $this->load->view('admin/header');
    $this->load->view('admin/apptrackstudent', $data);
    $this->load->view('admin/footer');
  }
  public function addAppTrackStudent()
  {
    //print_r($_POST);die();
    $tbl = 'tbl_apptrackstudent';
    $tbl2 = 'tbl_apptrackstudentdoc';
    $loginid = '';
    $password = $this->generatePass(8);
    while ($loginid == '') {
      $loginid = $this->generateId2('ST', 'tbl_apptrackstudent');
    }
    $arr = array(
      'loginid' => $loginid,
      'password' => $password,
      'name' => $this->input->post('name'),
      'email' => $this->input->post('email'),
      'mobile' => $this->input->post('mobile'),
      'course' => $this->input->post('course'),
      'country' => $this->input->post('country'),
      'status' => '1',
      'created_at' => date('Y-m-d H:i:s'),
    );
    $this->mm->addData($arr, $tbl);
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
        $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx|mp4|xlsm|xlsb|xltx|xltm|csv';
        $this->load->library('upload', $config);
        $this->upload->initialize($config);
        if ($this->upload->do_upload('upload_File')) {
          $fileData = $this->upload->data();
          $uploadData[$i]['imgname'] = $fileData['file_name'];
          $uploadData[$i]['file_type'] = $_FILES['upload_File']['type'];
          $uploadData[$i]['imgpath'] = base_url('assets/uploadFiles/document/') . $fileData['file_name'];
          $uploadData[$i]['stdid'] = $loginid;
          $uploadData[$i]['title'] = '';
          $uploadData[$i]['created_at'] = date("Y-m-d H:i:s");
        }
      }
      if (!empty($uploadData)) {
        //Insert file information into the database
        $insert = $this->mm->insert2($uploadData, $tbl2);

        $statusMsg = $insert ? 'Files uploaded successfully.' : 'Some problem occurred, please try again.';
        $this->session->set_flashdata('smsg', $statusMsg);
      }
    }
    if ($this->input->post('sendemail')) {
      if (!empty($this->input->post('email'))) {
        $dataMail = $arr;
        $this->config->load('email', TRUE);
        $config = $this->config->item('email');
        $this->email->initialize($config);
        $this->email->from("noreply", "Create Id");
        $this->email->to($this->input->post('email'));
        $this->email->subject('Login details');
        $message = $this->load->view('mailTemplate/empmail', $dataMail, true);
        $this->email->message($message);
        $this->email->send();
      }
    }
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url('application-track'));
  }
  public function addAppTrackDoc()
  {
    $tbl2 = 'tbl_apptrackstudentdoc';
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
        $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx|mp4|xlsm|xlsb|xltx|xltm|csv';
        $this->load->library('upload', $config);
        $this->upload->initialize($config);
        if ($this->upload->do_upload('upload_File')) {
          $fileData = $this->upload->data();
          $uploadData[$i]['imgname'] = $fileData['file_name'];
          $uploadData[$i]['file_type'] = $_FILES['upload_File']['type'];
          $uploadData[$i]['imgpath'] = base_url('assets/uploadFiles/document/') . $fileData['file_name'];
          $uploadData[$i]['stdid'] = $this->input->post('stdid');
          $uploadData[$i]['title'] = $this->input->post('title');
          $uploadData[$i]['created_at'] = date("Y-m-d H:i:s");
        }
      }
      if (!empty($uploadData)) {
        //Insert file information into the database
        $insert = $this->mm->insert2($uploadData, $tbl2);

        $statusMsg = $insert ? 'Files uploaded successfully.' : 'Some problem occurred, please try again.';
        $this->session->set_flashdata('smsg', $statusMsg);
      }
    }
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url('application-track-profile/' . $this->input->post('stdid')));
  }

  public function updateAppTrackStudent()
  {
    $tbl = 'tbl_apptrackstudent';
    $arr = array(
      'name' => $this->input->post('name'),
      'email' => $this->input->post('email'),
      'mobile' => $this->input->post('mobile'),
      'course' => $this->input->post('course'),
      'country' => $this->input->post('country'),
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url('application-track'));
  }
  public function AppTrackStudentProfile()
  {
    $this->load->view('admin/header');
    $this->load->view('admin/apptrackprofile');
    $this->load->view('admin/footer');
  }
  public function sendToUniversity()
  {
    // echo "<pre>";
    // print_r($_POST);
    // echo "</pre>";
    // echo "<pre>";
    // print_r($_FILES);
    // echo "</pre>";
    //die();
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
        $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx|mp4|xlsm|xlsb|xltx|xltm|csv';
        $this->load->library('upload', $config);
        $this->upload->initialize($config);
        if ($this->upload->do_upload('upload_File')) {
          $fileData = $this->upload->data();
          $uploadData[$i]['imgname'] = $fileData['file_name'];
          $uploadData[$i]['file_type'] = $_FILES['upload_File']['type'];
          $uploadData[$i]['imgpath'] = base_url('assets/uploadFiles/document/') . $fileData['file_name'];
          $uploadData[$i]['stdid'] = $this->uri->segment(3);
          $uploadData[$i]['title'] = '';
          $uploadData[$i]['created_at'] = date("Y-m-d H:i:s");
        }
      }
      if (!empty($uploadData)) {
        //Insert file information into the database
        $insert = $this->mm->insert2($uploadData, 'tbl_apptrackstudentdoc');

        $statusMsg = $insert ? 'Files uploaded successfully.' : 'Some problem occurred, please try again.';
        $this->session->set_flashdata('smsg', $statusMsg);
      }
    } else {
      $uploadData = '';
    }
    //$tbl = 'tbl_chats';
    $sndr = explode('|', $this->input->post('senderemail'));
    $sender_name = $sndr[0];
    $sender_email = $sndr[1];
    // $arr=array(
    //     'enq_id'=> $this->uri->segment(2),
    //     'msg'=> $this->input->post('p'),
    //     'sender'=> 'admin',
    //   'senddate'=>date('Y-m-d H:i:s')
    // );
    // $this->mm->addData($arr,$tbl);
    //print_r($_POST);die;
    $arr3 = array(
      'to' => $this->input->post('to'),
      'p' => $this->input->post('p'),
      'postsignature' => $this->input->post('postsignature'),
      'senderemail' => $sender_email,
    );
    if (!empty($this->input->post('to'))) {
      $atf = explode(',', $this->input->post('pattachfile'));

      $dataMail = $arr3;
      $this->config->load('email', TRUE);
      $config = $this->config->item('email');
      $this->email->initialize($config);
      $this->email->from($sender_email, $sender_name);
      $this->email->to($this->input->post('to'));
      $this->email->subject($this->input->post('subject'));
      $message = $this->load->view('mailTemplate/sendtouni', $dataMail, true);
      $this->email->message($message);
      foreach ($atf as $atf) {
        $this->email->attach($atf);
      }
      if ($uploadData != '') {
        foreach ($uploadData as $uploadData) {
          echo $uploadData['imgpath'];
          echo "<br>";
        }
      }
      $this->email->send();
    }
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url('application-track-profile/' . $this->uri->segment(3)));
  }
  public function chats()
  {
    $this->load->view('admin/header');
    $this->load->view('common/chats');
    $this->load->view('admin/footer');
  }
  public function onOffAjax()
  {
    if ($this->input->post('id')) {
      $id = $this->input->post('id');
      $col = $this->input->post('col');
      $val = $this->input->post('val');
      $arr = array($col => $val);
      echo $this->mm->updateData($arr, $this->input->post('id'), $this->input->post('tbl'));
    }
  }
  public function exp()
  {
    $leads = $this->mm->getAllData('leads');
    $i = 0;
    $today = date("Y-m-d");
    foreach ($leads as $row) {
      $whr = array('std_id' => $row->id);
      //$al = $this->mm->getAllData7($whr,$tbllead);
      $al = $this->mm->getAllData10($whr, 'tbl_followup');
      if ($al != false) {
        if ($al->followup_date == $today) {
          $i = $i + 1;
        }
      }
    }
    echo $i;
  }
  public function exp2()
  {
    $leads = $this->mm->getAllData('leads');
    foreach ($leads as $row) {
      $whr = array('std_id' => $row->id);
      //$al = $this->mm->getAllData7($whr,$tbllead);
      $al = $this->mm->getAllData10($whr, 'tbl_reminder');
      if ($al != false) {
        $this->mm->updateDataWhere(array('id' => $al->std_id), array('reminder_date' => date("Y-m-d", strtotime($al->followup))), 'leads');
      }
    }
  }
  public function exp3()
  {
    $leads = $this->mm->getAllData('leads');
    foreach ($leads as $row) {
      $whr = array('std_id' => $row->id);
      //$al = $this->mm->getAllData7($whr,$tbllead);
      $al = $this->mm->getAllData10($whr, 'lead_followups');
      if ($al != false) {
        $this->mm->updateDataWhere(array('id' => $al->std_id), array('comment_date' => date("Y-m-d")), 'leads');
      }
    }
  }
  public function user()
  {
    $this->load->view('admin/header');
    $this->load->view('common/userprofile');
    $this->load->view('admin/footer');
  }
  public function LandingPage()
  {
    $tbl = 'tbl_landingpage';
    $data['rows'] = $this->mm->getAllData7(array('id !=' => '0'), $tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('admin/header');
    $this->load->view('admin/landing', $data);
    $this->load->view('admin/footer');
  }
  public function LandingPageUniversity()
  {
    $tbl = 'tbl_asignuni';
    $data['rows'] = $this->mm->getAllData7(array('lp_id' => $this->uri->segment(3)), $tbl);

    $this->load->view('admin/header');
    $this->load->view('admin/landingpageuniversity', $data);
    $this->load->view('admin/footer');
  }
  public function addLandingPage()
  {
    $tbl = 'tbl_landingpage';
    $arr = array(
      'name' => $this->input->post('name'),
      'course' => $this->input->post('course'),
      'heading1' => $this->input->post('heading1'),
      'heading2' => $this->input->post('heading2'),
      'heading3' => $this->input->post('heading3'),
      'content' => $this->input->post('content'),
      'slug' => $this->slugify($this->input->post('name')),
      'status' => '1',
      'created_at' => date('Y-m-d H:i:s'),
    );
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url('Admin/LandingPage'));
  }
  public function updLandingPage()
  {
    $tbl = 'tbl_landingpage';
    $arr = array(
      'name' => $this->input->post('name'),
      'course' => $this->input->post('course'),
      'heading1' => $this->input->post('heading1'),
      'heading2' => $this->input->post('heading2'),
      'heading3' => $this->input->post('heading3'),
      'content' => $this->input->post('content'),
      'slug' => $this->slugify($this->input->post('name')),
      'updated_on' => date('Y-m-d H:i:s'),
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url('Admin/LandingPage'));
  }
  public function Announcements()
  {
    $tbl = 'tbl_announcements';
    $whr = array('id !=' => 0);
    $data['rows'] = $this->mm->getDataByOW('id', 'DESC', $whr, $tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('admin/header');
    $this->load->view('admin/announcements', $data);
    $this->load->view('admin/footer');
  }
  public function addAnnouncements()
  {
    //print_r($_POST);die();
    $tbl = 'tbl_announcements';
    $roles = $this->input->post('role');
    foreach ($roles as $role) {
      $arr = array(
        'role' => $role,
        'message' => $this->input->post('message'),
        'status' => '1',
        'created_at' => date('Y-m-d H:i:s'),
      );
      $this->mm->addData($arr, $tbl);
    }
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url('Admin/Announcements/'));
  }
  public function updAnnouncements()
  {
    $tbl = 'tbl_announcements';
    $arr = array(
      //'role' => $this->input->post('role'),
      'message' => $this->input->post('message'),
      'updated_on' => date('Y-m-d H:i:s'),
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url('Admin/Announcements/'));
  }

  public function franchise()
  {
    $tbl = 'users';
    if (isset($_GET['status']) && $_GET['status'] != '') {
      $sts = $_GET['status'] == 'active' ? '1' : '0';
    } else {
      $sts = '1';
    }
    $whr['role'] = 'franchise';
    $whr['status'] = $sts;
    $data['branches'] = $this->mm->getAllData('branches');
    $data['franchise'] = $this->mm->getAllData7($whr, $tbl);
    $data['sts'] = $sts;
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('admin/header');
    $this->load->view('admin/franchise', $data);
    $this->load->view('admin/footer');
  }
  public function addfranchise()
  {
    //print_r($_POST);die();
    $tbl = 'users';
    $loginid = '';
    $password = $this->generatePass(8);
    while ($loginid == '') {
      $loginid = $this->generateId2('FRCHS', 'users');
    }
    $arr = [
      'role' => 'franchise',
      'loginid' => $loginid,
      'password' => $password,
      'branch_id' => $this->input->post('branch_id'),
      'name' => $this->input->post('name'),
      'email' => $this->input->post('email'),
      'mobile' => $this->input->post('mobile'),
      'status' => '1',
      'created_at' => date('Y-m-d H:i:s'),
    ];
    $this->mm->addData($arr, $tbl);
    $last_id = $this->db->insert_id();
    $depts = $this->input->post('department_id');
    if ($depts != null) {
      for ($i = 0; $i < count($depts); $i++) {
        $chk = $this->mm->getCount(['user_id' => $last_id, 'department_id' => $depts[$i]], 'asign_departments');
        if ($chk == 0) {
          $this->mm->addData(['user_id' => $last_id, 'department_id' => $depts[$i]], 'asign_departments');
        }
      }
    }
    $ofcIds = $this->input->post('office_branch_id');
    if ($ofcIds != null) {
      for ($i = 0; $i < count($ofcIds); $i++) {
        $chk = $this->mm->getCount(['user_id' => $last_id, 'office_branch_id' => $ofcIds[$i]], 'asign_branches');
        if ($chk == 0) {
          $this->mm->addData(['user_id' => $last_id, 'office_branch_id' => $ofcIds[$i]], 'asign_branches');
        }
      }
    }
    if (!empty($this->input->post('email'))) {

      $dataMail = $arr;
      $this->config->load('email', TRUE);
      $config = $this->config->item('email');
      $this->email->initialize($config);
      $this->email->from("noreply", "Create Id");
      $this->email->to($this->input->post('email'));
      $this->email->subject('Login details');
      $message = $this->load->view('mailTemplate/sendlogindetail', $dataMail, true);
      $this->email->message($message);
      $this->email->send();
    }
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url('Admin/franchise/'));
  }
  public function updatefranchise()
  {
    $tbl = 'users';
    $arr = [
      'password' => $this->input->post('password'),
      'branch_id' => $this->input->post('branch_id'),
      'name' => $this->input->post('name'),
      'email' => $this->input->post('email'),
      'mobile' => $this->input->post('mobile'),
    ];
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $last_id = $this->input->post('id');
    $depts = $this->input->post('department_id');
    if ($depts != null) {
      for ($i = 0; $i < count($depts); $i++) {
        $chk = $this->mm->getCount(['user_id' => $last_id, 'department_id' => $depts[$i]], 'asign_departments');
        if ($chk == 0) {
          $this->mm->addData(['user_id' => $last_id, 'department_id' => $depts[$i]], 'asign_departments');
        }
      }
    }
    $ofcIds = $this->input->post('office_branch_id');
    if ($ofcIds != null) {
      for ($i = 0; $i < count($ofcIds); $i++) {
        $chk = $this->mm->getCount(['user_id' => $last_id, 'office_branch_id' => $ofcIds[$i]], 'asign_branches');
        if ($chk == 0) {
          $this->mm->addData(['user_id' => $last_id, 'office_branch_id' => $ofcIds[$i]], 'asign_branches');
        }
      }
    }
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url('Admin/franchise/'));
  }
  public function franchiseProfile()
  {
    $this->load->view('admin/header');
    $this->load->view('admin/franchiseProfile');
    $this->load->view('admin/footer');
  }
  public function setLimitPerPage()
  {
    if ($this->input->post('lpp')) {
      $_SESSION[$this->input->post('name')] = $this->input->post('lpp');
    } else {
      $_SESSION[$this->input->post('name')] = '100';
    }
    $_SESSION[$this->input->post('pnn')] = '1';
  }
  public function setPageNumberForAll()
  {
    if ($this->input->post('val')) {
      $_SESSION[$this->input->post('name')] = $this->input->post('val');
    } else {
      $_SESSION[$this->input->post('name')] = '1';
    }
  }
  public function deleteInvoice()
  {
    if ($this->input->post('invoice_no')) {
      $invoice_no = $this->input->post('invoice_no');
      $std_id = $this->input->post('std_id');
      $whr = array('invoice_no' => $invoice_no);
      $invdet = $this->mm->getAllData7($whr, 'tbl_feespayment');
      $amount = 0;
      foreach ($invdet as $value) {
        $amount = $amount + $value->amount;
      }
      $whr2 = array('id' => $std_id);
      $std = $this->mm->getAllData10($whr2, 'leads');
      $total_deposit_fees = $std->total_deposit_fees;
      $balance_fees = $std->balance_fees;
      $new_tdf = $total_deposit_fees - $amount;
      $new_bf = $balance_fees + $amount;
      $arr = array(
        'total_deposit_fees' => $new_tdf,
        'balance_fees' => $new_bf,
      );
      $this->mm->updateDataWhere($whr2, $arr, 'leads');
      $this->mm->deleteByWhere($whr, 'tbl_feespayment');
    }
  }
  public function University()
  {
    //$tbl = 'tbl_' . $this->uri->segment(3);
    $this->load->view('admin/header');
    $this->load->view('admin/universityrankinge');
    $this->load->view('admin/footer');
  }
  public function AddUniRank()
  {
    // printArray($_POST);
    // die();
    $tbl = $this->input->post('tbl');
    $u_id = $this->input->post('u_id');
    $retpath = $this->input->post('retpath');
    $name = $this->input->post('name');
    $rank = $this->input->post('rank');
    $remark = $this->input->post('remark');
    for ($i = 0; $i < count($name); $i++) {
      $arr = array(
        'u_id' => $u_id,
        'name' => $name[$i],
        'rank' => $rank[$i],
        'created_at' => date('Y-m-d H:i:s'),
      );
      if ($tbl == 'tbl_cost') {
        $arr['remark'] = $remark[$i];
      }
      $this->mm->addData($arr, $tbl);
    }
    $this->session->set_flashdata('smsg', 'Record Inserted.');
    redirect(base_url($retpath));
  }
  public function AsignLeadSetting()
  {
    $this->load->view('admin/header');
    $this->load->view('admin/assignleadsetting');
    $this->load->view('admin/footer');
  }
  public function leadstatus()
  {
    $data['departments'] = $this->mm->getAllData('lead_departments');
    $tbl = 'lead_statuses';
    $whr = array('id !=' => 0);
    $data['leadstatus'] = $this->mm->getDataByOW('priority', 'ASC', $whr, $tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('admin/header', $data);
    $this->load->view('admin/leadstatus');
    $this->load->view('admin/footer');
  }
  public function addleadstatus()
  {
    $slug = slugify($this->input->post('title'));
    $tbl = 'lead_statuses';
    $arr = array(
      'title' => trim(preg_replace('/\s+/', ' ', $this->input->post('title'))),
      'slug' => $slug,
      'department_id' => $this->input->post('department_id'),
      'move_to' => $this->input->post('move_to')
    );
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url('Admin/leadstatus/'));
  }
  public function updateleadstatus()
  {
    $slug = slugify($this->input->post('title'));
    $tbl = 'lead_statuses';
    $arr = array(
      'title' => trim(preg_replace('/\s+/', ' ', $this->input->post('title'))),
      'slug' => $slug,
      'department_id' => $this->input->post('department_id'),
      'move_to' => $this->input->post('move_to'),
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url('Admin/leadstatus/'));
  }
  public function leadsubstatus()
  {
    $tbl = 'lead_sub_statuses';
    $data['leadsubstatus'] = $this->mm->getLeadSubStatus();
    //printArray($data['leadsubstatus']);
    //die;
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('admin/header');
    $this->load->view('admin/leadsubstatus', $data);
    $this->load->view('admin/footer');
  }
  public function addleadsubstatus()
  {
    $slug = slugify($this->input->post('sub_status'));
    $tbl = 'lead_sub_statuses';
    $arr = [
      'sub_status' => trim(preg_replace('/\s+/', ' ', $this->input->post('sub_status'))),
      'sub_status_slug' => $slug,
      'status_id' => $this->input->post('status_id'),
      'department_id' => $this->input->post('department_id'),
      'status_lead_type_id' => $this->input->post('status_lead_type_id'),
    ];
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url('Admin/leadsubstatus/'));
  }
  public function updateleadsubstatus()
  {
    $slug = slugify($this->input->post('sub_status'));
    $tbl = 'lead_sub_statuses';
    $arr = [
      'sub_status' => trim(preg_replace('/\s+/', ' ', $this->input->post('sub_status'))),
      'sub_status_slug' => $slug,
      'status_id' => $this->input->post('status_id'),
      'department_id' => $this->input->post('department_id'),
      'status_lead_type_id' => $this->input->post('status_lead_type_id'),
    ];
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url('Admin/leadsubstatus/'));
  }
  public function LeaveRequest()
  {
    $tbl = 'employee_leaves';
    $where = ['emp_id !=' => 0];
    $data['rows'] = $this->mm->getDataByOW('id', 'DESC', $where, $tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('admin/header');
    $this->load->view('admin/leave', $data);
    $this->load->view('admin/footer');
  }
  public function AsignTask()
  {
    $tbl = 'to_do_lists';
    $whr = ['id !=' => 0];
    if (isset($_GET['asign_to']) && $_GET['asign_to'] != '') {
      $whr['empid'] = $_GET['asign_to'];
    }
    if (isset($_GET['asign_by']) && $_GET['asign_by'] != '') {
      $whr['asign_by'] = $_GET['asign_by'];
    }
    if (isset($_GET['due_date']) && $_GET['due_date'] != '') {
      $whr['task_date'] = $_GET['due_date'];
    }
    if (isset($_GET['priority']) && $_GET['priority'] != '') {
      $whr['priority'] = $_GET['priority'];
    }
    if (isset($_GET['status']) && $_GET['status'] != '') {
      $whr['status'] = $_GET['status'];
    }
    $data['rows'] = $this->mm->getDataByOW('id', 'DESC', $whr, $tbl);


    $data['logger'] = $this->mm->getUserDetails3(['id' => $this->session->userdata('userid')], 'users');
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('admin/header', $data);
    $this->load->view('common/asign-task');
    $this->load->view('admin/footer');
  }
  public function Task()
  {
    $this->load->view('admin/header');
    $this->load->view('admin/todolist');
    $this->load->view('admin/footer');
  }
  public function program_fees()
  {
    $tbl = 'tbl_program_fees';
    $whrr = ['id !=' => '0'];
    $data['alluni'] = $this->mm->getDataByOWG('u_id', 'ASC', $whrr, ['u_id', 'program'], $tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), 'tbl_program_fees');
    }
    $this->load->view('admin/header', $data);
    $this->load->view('admin/program-fees');
    $this->load->view('admin/footer');
  }
  public function AddProgramfees()
  {
    // printArray($_POST);
    // die();
    $tbl = 'tbl_program_fees';
    $u_id = $this->input->post('u_id');
    $retpath = $this->input->post('retpath');
    $name = $this->input->post('fees_name');
    $rank = $this->input->post('amount');
    for ($i = 0; $i < count($name); $i++) {
      $arr = array(
        'u_id' => $u_id,
        'fees_name' => $name[$i],
        'amount' => $rank[$i],
        'program' => $this->input->post('program'),
      );
      $this->mm->addData($arr, $tbl);
    }
    $this->session->set_flashdata('smsg', 'Record Inserted.');
    redirect(base_url($retpath));
  }
  public function updateProgramfees()
  {
    // printArray($_POST);
    // die();
    $tbl = 'tbl_program_fees';
    $u_id = $this->input->post('u_id');
    $retpath = $this->input->post('retpath');
    $name = $this->input->post('fees_name');
    $rank = $this->input->post('amount');
    $arr = array(
      'u_id' => $u_id,
      'fees_name' => $name,
      'amount' => $rank,
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated.');
    redirect(base_url($retpath));
  }
  public function applications()
  {
    $this->load->view('admin/header');
    $this->load->view('common/applications');
    $this->load->view('admin/footer');
  }

  public function TrackComment()
  {
    $data['ud'] = $this->mm->getDataById($this->session->userdata('userid'), 'users');
    $this->load->view('admin/header', $data);
    $this->load->view('track/admin-track-followup');
    //$this->load->view('track/comment');
    $this->load->view('admin/footer');
  }

  public function add_leads()
  {
    $data['sources'] = $this->mm->get_unique_sources();
    $this->load->view('admin/header');
    $this->load->view('admin/add_leads', $data);
    $this->load->view('admin/footer');
  }
  public function DeleteAllAsignLead()
  {
    echo $this->mm->deleteByWhere(['clr_id' => $this->input->post('clr_id')], 'asigned_leads');
  }
  public function cAsignLeadCount()
  {
    echo $this->mm->getCount(['clr_id' => $this->input->post('clr_id')], 'asigned_leads');
  }
  public function AsignAllLead()
  {
    $from = $this->input->post('from');
    $to = $this->input->post('to');
    $leads = $this->mm->getAllData7(['clr_id' => $from], 'asigned_leads');
    $tr = 0;
    $ir = 0;
    foreach ($leads as $row) {
      $tr++;
      $chk = $this->mm->getCount(['clr_id' => $to, 'std_id' => $row->std_id], 'asigned_leads');
      if ($chk == 0) {
        $arr = [
          'std_id' => $row->std_id,
          'clr_id' => $to,
          'lead_type' => $row->lead_type,
          'status' => $row->status,
        ];
        $this->mm->addData($arr, 'asigned_leads');
        $ir++;
      }
    }
    echo $ir;
  }
  public function emp()
  {
    $id = $this->uri->segment(3);
    $tbl = 'users';
    $data['emp'] = $this->mm->getDataById($id, $tbl);
    $this->load->view('admin/header', $data);
    $this->load->view('admin/userprofile/profile');
    $this->load->view('admin/footer');
  }
  public function addDocument()
  {
    $insert = 0;
    $tbl2 = 'user_documents';
    if (!empty($_FILES['upload_Files']['name'])) {
      $filesCount = count($_FILES['upload_Files']['name']);
      for ($i = 0; $i < $filesCount; $i++) {
        $_FILES['upload_File']['name'] = $_FILES['upload_Files']['name'][$i];
        $_FILES['upload_File']['type'] = $_FILES['upload_Files']['type'][$i];
        $_FILES['upload_File']['tmp_name'] = $_FILES['upload_Files']['tmp_name'][$i];
        $_FILES['upload_File']['error'] = $_FILES['upload_Files']['error'][$i];
        $_FILES['upload_File']['size'] = $_FILES['upload_Files']['size'][$i];
        $uploadPath = './uploads/empdocument/';
        $config['upload_path'] = $uploadPath;
        $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx|mp4|xlsm|xlsb|xltx|xltm|csv|xlsx';
        $this->load->library('upload', $config);
        $this->upload->initialize($config);
        if ($this->upload->do_upload('upload_File')) {
          $fileData = $this->upload->data();
          $uploadData[$i]['file_name'] = $fileData['file_name'];
          $uploadData[$i]['file_path'] = 'uploads/empdocument/' . $fileData['file_name'];
          $uploadData[$i]['user_id'] = $this->input->post('user_id');
          $uploadData[$i]['document_name'] = $this->input->post('document_name');
        }
      }
      if (!empty($uploadData)) {
        //Insert file information into the database
        $insert = $this->mm->insert2($uploadData, $tbl2);

        $statusMsg = $insert ? 'Files uploaded.' : 'Some problem occurred, please try again.';
        $this->session->set_flashdata('smsg', $statusMsg);
      }
    }
    redirect(base_url($this->input->post('retpath')));
  }
  public function asign_lead_by_date()
  {
    $data['leadTypes'] = $this->mm->getLtFromLeads();
    $data['departments'] = $this->mm->getAllData('lead_departments');
    // printArray($data['leadTypes']);
    // die;
    $this->load->view('admin/header', $data);
    $this->load->view('admin/asign-lead-by-date');
    $this->load->view('admin/footer');
  }
  public function AsignAllLeadByDate()
  {
    $start_date = $this->input->post('start_date');
    $end_date = $this->input->post('end_date');
    $lead_type = $this->input->post('lead_type');
    $to = $this->input->post('to');

    if ($lead_type != null) {
      $wd['lead_type'] = $lead_type;
    }
    if ($start_date != null) {
      $wd['created_at >='] = $start_date;
    }
    if ($end_date != null) {
      $wd['created_at <'] = date('Y-m-d', strtotime($end_date . '+1 day'));
    }

    $leads = $this->mm->getAllData7($wd, 'leads');
    if ($leads) {
      $tr = 0;
      $ir = 0;
      foreach ($leads as $row) {
        $tr++;
        $chk = $this->mm->getCount(['clr_id' => $to, 'std_id' => $row->id], 'asigned_leads');
        if ($chk == 0) {
          $arr = [
            'std_id' => $row->id,
            'clr_id' => $to,
            'lead_type' => $row->lead_type,
            'status' => $row->status,
          ];
          $this->mm->addData($arr, 'asigned_leads');
          $ir++;
        }
      }
      echo $msg = "$ir out of $tr leads asigned.";
    } else {
      echo $msg = "Failed ! 0 lead found.";
    }
  }
  public function UnAsignAllLeadByDate()
  {
    $start_date = $this->input->post('start_date');
    $end_date = $this->input->post('end_date');
    $lead_type = $this->input->post('lead_type');
    $to = $this->input->post('to');

    if ($lead_type != null) {
      $wd['lead_type'] = $lead_type;
    }
    if ($start_date != null) {
      $wd['created_at >='] = $start_date;
    }
    if ($end_date != null) {
      $wd['created_at <'] = date('Y-m-d', strtotime($end_date . '+1 day'));
    }

    $leads = $this->mm->getAllData7($wd, 'leads');
    if ($leads) {
      $tr = 0;
      $ir = 0;
      foreach ($leads as $row) {
        $tr++;
        $chk = $this->mm->getCount(['clr_id' => $to, 'std_id' => $row->id], 'asigned_leads');
        if ($chk > 0) {
          $where = [
            'std_id' => $row->id,
            'clr_id' => $to,
          ];
          $this->mm->deleteByWhere($where, 'asigned_leads');
          $ir++;
        }
      }
      echo $msg = "$ir out of $tr leads deleted succesfully.";
    } else {
      echo $msg = "Failed ! 0 lead found.";
    }
  }

  public function Departments()
  {
    $tbl = 'lead_departments';
    $data['rows'] = $this->mm->getAllDataByWO('position', 'ASC', ['id !=' => 0],  $tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('admin/header', $data);
    $this->load->view('admin/lead-departments');
    $this->load->view('admin/footer');
  }
  public function addDepartment()
  {
    $tbl = 'lead_departments';
    $chk = $this->mm->getCount(['name' => $this->input->post('name')], $tbl);
    $arr = [
      'name' => $this->input->post('name'),
      'slug' => slugify($this->input->post('name')),
      'position' => $this->input->post('position'),
    ];
    if ($chk == 0) {
      $this->mm->addData($arr, $tbl);
      $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    } else {
      $this->session->set_flashdata('emsg', 'Already exist.');
    }
    redirect(base_url('Admin/Departments/'));
  }
  public function updateDepartment()
  {
    $tbl = 'lead_departments';
    $chk = $this->mm->getCount(['name' => $this->input->post('name'), 'id !=' => $this->input->post('id')], $tbl);
    $arr = [
      'name' => $this->input->post('name'),
      'slug' => slugify($this->input->post('name')),
      'position' => $this->input->post('position'),
    ];
    if ($chk == 0) {
      $this->mm->updateData($arr, $this->input->post('id'), $tbl);
      $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    } else {
      $this->session->set_flashdata('emsg', 'Already exist.');
    }
    redirect(base_url('Admin/Departments/'));
  }
  public function lead_followup_status()
  {
    $tbl = 'lead_followup_statuses';
    $data['rows'] = $this->mm->getDataByOW('id', 'ASC', ['id !=' => 0], $tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('admin/header', $data);
    $this->load->view('admin/lead-followup-status');
    $this->load->view('admin/footer');
  }
  public function addLFS()
  {
    $tbl = 'lead_followup_statuses';
    $arr = [
      'status' => $this->input->post('status'),
      'shortnote' => $this->input->post('shortnote')
    ];
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url('Admin/lead_followup_status/'));
  }
  public function updLFS()
  {
    $tbl = 'lead_followup_statuses';
    $arr = [
      'status' => $this->input->post('status'),
      'shortnote' => $this->input->post('shortnote')
    ];
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url('Admin/lead_followup_status/'));
  }


  public function student()
  {
    $data['student'] = $this->mm->getAllData3('id', $this->uri->segment(3), 'leads');
    $data['userrole'] = 'admin';
    $this->load->view('admin/header');
    $this->load->view('common/studentprofile', $data);
    $this->load->view('admin/footer');
  }

  public function leadStatics()
  {
    $data['sources'] = $this->mm->get_unique_sources();
    $data['websites'] = $this->mm->get_unique_websites();
    $data['userController'] = 'admin';
    $this->load->view('admin/header');
    $this->load->view('common/lead-details', $data); // Passing data to the view
    $this->load->view('admin/footer');
  }
  public function leadStaticsDetails($website)
  {
    $website = urldecode($website);
    $data['website'] = $this->mm->getUserDetails3(['website' => $website], 'websites');
    $data['sources'] = $this->mm->get_unique_sources_web($website);

    // Load the views with data
    $this->load->view('admin/header');
    $this->load->view('common/website-leads-dashboard', $data); // Passing data to the view
    $this->load->view('admin/footer');
  }
  public function Branches()
  {
    $tbl = 'branches';
    $data['rows'] = $this->mm->getAllData($tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('admin/header', $data);
    $this->load->view('admin/branches');
    $this->load->view('admin/footer');
  }
  public function addBranch()
  {
    $tbl = 'branches';
    $chk = $this->mm->getCount(['branch_name' => $this->input->post('branch_name')], $tbl);
    $arr = [
      'branch_name' => $this->input->post('branch_name'),
      'address' => $this->input->post('address'),
    ];
    if ($chk == 0) {
      $this->mm->addData($arr, $tbl);
      $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    } else {
      $this->session->set_flashdata('emsg', 'Already exist.');
    }
    redirect(base_url('Admin/Branches/'));
  }
  public function updateBranch()
  {
    $tbl = 'branches';
    $chk = $this->mm->getCount(['branch_name' => $this->input->post('branch_name'), 'id !=' => $this->input->post('id')], $tbl);
    $arr = [
      'branch_name' => $this->input->post('branch_name'),
      'address' => $this->input->post('address'),
    ];
    if ($chk == 0) {
      $this->mm->updateData($arr, $this->input->post('id'), $tbl);
      $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    } else {
      $this->session->set_flashdata('emsg', 'Already exist.');
    }
    redirect(base_url('Admin/Branches/'));
  }
  public function setStatusFresh()
  {
    $start_date = $this->input->post('start_date');
    $end_date = $this->input->post('end_date');
    $lead_type = $this->input->post('lead_type');
    $to = $this->input->post('to');

    if ($lead_type != null) {
      $wd['lead_type'] = $lead_type;
    }
    if ($start_date != null) {
      $wd['created_at >='] = $start_date;
    }
    if ($end_date != null) {
      $wd['created_at <'] = date('Y-m-d', strtotime($end_date . '+1 day'));
    }

    $arr = [
      'lead_status' => 'Fresh',
      'lead_sub_status' => null,
      'lead_status_id' => null,
      'lead_sub_status_id' => null,
    ];
    $tr = $this->mm->getCount($wd, 'leads');
    $leads = $this->mm->getAllData7($wd, 'leads');
    if ($leads) {
      $tr = 0;
      $ir = 0;
      foreach ($leads as $row) {
        $tr++;
        $wd2 = [
          'std_id' => $row->id,
        ];
        $arr2 = [
          'lead_status_id' => null,
          'lead_sub_status_id' => null,
          'lead_follow_up_status_id' => null,
        ];
        $this->mm->updateLeadStatus($wd2, $arr2, 'asigned_leads');
        $ir++;
      }
      echo $msg = "$ir out of $tr leads asigned.";
    } else {
      echo $msg = "Failed ! 0 lead found.";
    }
    $afr = $this->mm->updateLeadStatus($wd, $arr, 'leads');
    echo $msg = "$afr out of $tr leads updated.";
  }
  public function setStatusFresh2()
  {
    $start_date = $this->input->post('start_date');
    $end_date = $this->input->post('end_date');
    $department_id = $this->input->post('department_id');
    $to = $this->input->post('to');

    if ($department_id != null) {
      $wd['department_id'] = $department_id;
    }
    if ($start_date != null) {
      $wd['created_at >='] = $start_date;
    }
    if ($end_date != null) {
      $wd['created_at <'] = date('Y-m-d', strtotime($end_date . '+1 day'));
    }

    $arr = [
      'lead_status' => 'Fresh',
      'lead_sub_status' => null,
      'lead_status_id' => null,
      'lead_sub_status_id' => null,
    ];
    $tr = $this->mm->getCount($wd, 'leads');
    $leads = $this->mm->getAllData7($wd, 'leads');
    if ($leads) {
      $tr = 0;
      $ir = 0;
      foreach ($leads as $row) {
        $tr++;
        $wd2 = [
          'std_id' => $row->id,
        ];
        $arr2 = [
          'lead_status_id' => null,
          'lead_sub_status_id' => null,
          'lead_follow_up_status_id' => null,
        ];
        $this->mm->updateLeadStatus($wd2, $arr2, 'asigned_leads');
        $ir++;
      }
      echo $msg = "$ir out of $tr leads asigned.";
    } else {
      echo $msg = "Failed ! 0 lead found.";
    }
    $afr = $this->mm->updateLeadStatus($wd, $arr, 'leads');
    echo $msg = "$afr out of $tr leads updated.";
  }
  public function ChangePassword()
  {
    $id = $this->session->userdata('userid');
    $data['profile'] = $this->mm->getUserDetails($id);
    $data['error'] = $this->session->flashdata('val_err');
    $this->load->view('admin/header');
    $this->load->view('admin/change-password', $data);
    $this->load->view('admin/footer');
  }
  public function updatePassword()
  {
    $id = $this->input->post('id');
    $where = ['id' => $id];
    $field = $this->mm->getRowByWhere($where, 'users');

    // Validate input
    $this->form_validation->set_rules('new_password', 'Password', 'required|min_length[8]');
    $this->form_validation->set_rules('confirm_new_password', 'Confirm Password', 'required|min_length[8]|matches[new_password]');

    if ($field && password_verify($this->input->post('password'), $field->password)) {
      // Check if form validation passes
      if ($this->form_validation->run() == TRUE) {
        $array = [
          'password' => password_hash($this->input->post('new_password'), PASSWORD_BCRYPT), // Hash the new password
          'password_copy' => $this->input->post('new_password')
        ];
        // Update the password in the database
        $this->mm->updateData($array, $id, 'users');
        $this->session->set_flashdata('smsg', 'Password changed successfully.');
      } else {
        // Handle validation errors
        $errors = $this->form_validation->error_array();
        $this->session->set_flashdata('val_err', $errors);
      }
    } else {
      // Password does not match
      $this->session->set_flashdata('password', 'Current password is incorrect.');
    }

    // Redirect to the change password page
    redirect(base_url('Admin/ChangePassword'));
  }
}
