<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Counsellor extends CI_Controller
{

  function __construct()
  {
    parent::__construct();
    $this->load->model('MasterModel', 'mm');
    $this->load->helper('url');
    $this->load->library('session');
    $this->load->library('csvimport');
    date_default_timezone_set("Asia/kolkata");
    if (!isset($_SESSION['counsellorLoggedIn'])) {
      redirect(base_url('CounsellorLogin/login'));
    }
  }
  public function slugify3($text)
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
  public function Profile()
  {
    $tbl = 'users';
    $id = $this->session->userdata('loginid');
    $data['profile'] = $this->mm->getUserDetails2($id);

    $this->load->view('counsellor/header');
    $this->load->view('counsellor/profile', $data);
    $this->load->view('counsellor/footer');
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
    redirect(base_url() . 'Counsellor/Profile');
  }

  public function ChangeStatus()
  {
    $id = $this->uri->segment('3');
    $sts = $this->uri->segment('4');
    $tbl = $this->uri->segment('5');
    $this->mm->ChangeStatus($id, $sts, $tbl);
    $this->session->set_flashdata('smsg', 'Status updated Sucessfully');
    redirect(base_url('Counsellor/' . $this->uri->segment('6') . '/' . $this->uri->segment('7')));
  }


  public function index()
  {
    $this->load->view('counsellor/header');
    $this->load->view('counsellor/index');
    $this->load->view('counsellor/footer');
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
      redirect(base_url() . 'Counsellor/Delete/tbl_subject/' . $this->uri->segment(4));
    }
    if ($tbl == 'tbl_subject') {
      redirect(base_url() . 'Counsellor/Delete/tbl_courses/' . $this->uri->segment(4));
    }
    redirect(base_url() . 'Counsellor/' . $this->uri->segment(4));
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
    redirect(base_url() . 'Counsellor/' . $id);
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
    redirect(base_url() . 'Counsellor/' . $id . '/' . $this->uri->segment('5') . '/' . $this->uri->segment('6'));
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
    redirect(base_url() . 'Counsellor/' . $this->uri->segment('5') . '/' . $id);
  }



  public function DeleteDocument()
  {
    $tbl = 'student_documents';
    $id = $this->uri->segment('3');
    $img = $this->uri->segment('5');
    $res = $this->mm->deleteDataImg2($id, $img, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Counsellor/Communication/' . $this->uri->segment(4));
  }

  public function StudentLeadsForm()
  {
    $tbl = 'leads';
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('counsellor/header');
    $this->load->view('counsellor/addstudentleads', $data);
    $this->load->view('counsellor/footer');
  }
  public function StudentLeads()
  {
    $consdet = $this->mm->getAllData3('id', $this->session->userdata('userid'), 'users');
    $leadcount = $this->mm->getCount(['clr_id' => $consdet->id], 'asigned_leads');
    if ($leadcount > 0) {
      $this->load->view('counsellor/header');
      $this->load->view('counsellor/studentleads');
      $this->load->view('counsellor/footer');
    } else {
      redirect(base_url('Counsellor/'));
    }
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

        $data['start_date'] = $_SESSION['start_date'] = $_POST['start_date'] . ' 00:00:00';
      } else {
        //unset($_SESSION['country']);
      }
      if ($_POST['end_date'] != '') {
        $data['end_date'] = $_SESSION['end_date'] = $_POST['end_date'] . ' 23:59:59';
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
    redirect(base_url() . 'Counsellor/StudentLeads/' . $this->uri->segment(3));
  }
  public function NotRelevant()
  {
    $this->load->view('counsellor/header');
    $this->load->view('counsellor/notrelevant');
    $this->load->view('counsellor/footer');
  }


  public function Communication()
  {
    $this->load->view('counsellor/header');
    $this->load->view('counsellor/communication');
    $this->load->view('counsellor/footer');
  }
  public function uploadDocument()
  {
    //print_r($_POST);print_r($_FILES);die();
    $tbl = 'student_documents';
    $arr = array(
      'std_id' => $this->uri->segment(3),
      'doc_name' => $this->input->post('doc_name'),
      'status' => '1',
      'created_at' => date('Y-m-d H:i:s')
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
        redirect(base_url() . 'Counsellor/Communication/' . $this->uri->segment(3));
      }
    }
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Counsellor/Communication/' . $this->uri->segment(3));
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
        redirect(base_url() . 'Counsellor/Communication/' . $this->uri->segment(3));
      }
    }
    $this->mm->updateData($arr, $this->uri->segment(3), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Counsellor/Communication/' . $this->uri->segment(3));
  }

  public function  SendReply()
  {
    $tbl = 'sent_mails';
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

      $dataMail = $arr3;
      $this->config->load('email', TRUE);
      $config = $this->config->item('email');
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
    redirect(base_url() . 'Counsellor/Communication/' . $this->uri->segment(3) . '/' . $this->uri->segment(4));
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
    $where = array('is_default' => '0',);
    $tbl4 = 'signatures';
    $data['signature'] = $this->mm->getAllData7($where, $tbl4);
    $tbl = 'mail_templates';
    $data['template'] = $this->mm->getAllData($tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('counsellor/header');
    $this->load->view('counsellor/emailtemplate', $data);
    $this->load->view('counsellor/footer');
  }
  public function addEmailTemplate()
  {

    if ($this->input->post('course_name') == 'empty') {
      $program = $this->input->post('cuscourse');
    } else {
      $program = $this->input->post('course_name');
    }
    if ($this->input->post('stype') == 'yes') {
      $col = 'is_default';
      $val = '1';
      $tbl = 'signatures';
      $sign = $this->mm->getAllData3($col, $val, $tbl);
      $signature = $sign->title;
    } else {
      $signature = $this->input->post('signature');
    }
    $arr = array(
      'program' => $program,
      'greeting' => $this->input->post('greeting'),
      'template' => $this->input->post('template'),
      'signature' => $signature,
      'created_at' => date('Y-m-d H:i:s')
    );
    $tbl = 'mail_templates';
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Counsellor/EmailTemplate/');
  }
  public function updateEmailTemplate()
  {

    if ($this->input->post('course_name') == 'empty') {
      $program = $this->input->post('cuscourse');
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
      'signature' => $signature
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Counsellor/EmailTemplate/');
  }
  public function deleteEmailTemplate()
  {
    $tbl = 'mail_templates';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Counsellor/EmailTemplate');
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
    redirect(base_url() . 'Counsellor/StudentLeads/' . $this->uri->segment(3));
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
    redirect(base_url() . 'Counsellor/Communication/' . $this->uri->segment(3));
  }
  public function MoveTo2()
  {
    //print_r($_POST);die();
    $tbl = 'leads';

    $arr = array(
      'lead_type' => $this->input->post('lead_type')
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Counsellor/StudentLeads/' . $this->uri->segment(3));
  }
  public function MarkAs()
  {
    $tbl = 'leads';

    $arr = array(
      'called' => $this->uri->segment(4)
    );
    $this->mm->updateData($arr, $this->uri->segment(3), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Counsellor/' . $this->uri->segment(5) . '/' . $this->uri->segment(6));
  }
  public function MarkAs2()
  {
    $tbl = 'leads';

    $arr = array(
      'wapp' => $this->uri->segment(4)
    );
    $this->mm->updateData($arr, $this->uri->segment(3), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Counsellor/' . $this->uri->segment(5) . '/' . $this->uri->segment(6));
  }

  public function EmailHeader()
  {
    $tbl = 'email_headers';
    $data['emailheader'] = $this->mm->getAllData($tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('counsellor/header');
    $this->load->view('counsellor/emailheader', $data);
    $this->load->view('counsellor/footer');
  }
  public function addEmailHeader()
  {
    $tbl = 'email_headers';
    $arr = array(
      'status' => '1',
      'created_at' => date('Y-m-d H:i:s')
    );
    if ($_FILES["files2"]["name"] != '') {
      $fname = "IMG_" . date("Ymd_His");
      $ext = $file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
      $config1['upload_path'] = './assets/uploadFiles/study/';
      $config1['allowed_types'] = 'gif|jpg|png|jpeg';
      $config1['file_name'] = $fname . '.' . $ext;
      $c2['image_library'] = 'gd2';
      $c2['create_thumb'] = TRUE;
      $c2['maintain_ratio'] = FALSE;
      $c2['width']         = 200;
      $c2['height']       = 200;
      $this->load->library('upload', $config1);
      $this->upload->do_upload('files2');
      $data1 = array('upload_data' => $this->upload->data());
      $arr['imgpath'] = base_url('assets/uploadFiles/study/') . $data1['upload_data']['file_name'];
      $arr['imgname'] = $data1['upload_data']['file_name'];
      $this->load->library('image_lib', $c2);
      $this->image_lib->resize();
    }
    // elseif($this->input->post('imgurl')!=''){
    // 	$arr['imgpath'] = $this->input->post('imgurl');
    // 	$arr['imgname'] = 'noname';
    // }
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Counsellor/EmailHeader/');
  }
  public function updateEmailHeader()
  {
    $tbl = 'email_headers';
    if ($_FILES["files2"]["name"] != '') {
      $fname = "IMG_" . date("Ymd_His");
      $ext = $file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
      $config1['upload_path'] = './assets/uploadFiles/study/';
      $config1['allowed_types'] = 'gif|jpg|png|jpeg';
      $config1['file_name'] = $fname . '.' . $ext;
      $c2['image_library'] = 'gd2';
      $c2['create_thumb'] = TRUE;
      $c2['maintain_ratio'] = FALSE;
      $c2['width']         = 200;
      $c2['height']       = 200;
      $this->load->library('upload', $config1);
      $this->upload->do_upload('files2');
      $data1 = array('upload_data' => $this->upload->data());
      $arr['imgpath'] = base_url('assets/uploadFiles/study/') . $data1['upload_data']['file_name'];
      $arr['imgname'] = $data1['upload_data']['file_name'];
      $this->load->library('image_lib', $c2);
      $this->image_lib->resize();
    }
    // elseif($this->input->post('imgurl')!=''){
    // 	$arr['imgpath'] = $this->input->post('imgurl');
    // 	$arr['imgname'] = 'noname';
    // }

    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Counsellor/EmailHeader/');
  }
  public function EmailSignature()
  {
    $tbl = 'signatures';
    $data['emailsignature'] = $this->mm->getAllData($tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('counsellor/header');
    //$this->load->view('counsellor/undercon',$data);
    $this->load->view('counsellor/emailsignature', $data);
    $this->load->view('counsellor/footer');
  }
  public function addEmailSignature()
  {
    $tbl = 'signatures';
    $arr = array(
      'title' => $this->input->post('title'),
      'signature' => $this->input->post('signature'),
      'created_at' => date('Y-m-d H:i:s')
    );
    // if($_FILES["files2"]["name"]!=''){
    //  	$fname = "IMG_".date("Ymd_His");
    //  	$ext=$file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
    // 	$config1['upload_path'] = './assets/uploadFiles/study/';
    // 	$config1['allowed_types'] = 'gif|jpg|png|jpeg';
    // 	$config1['file_name'] = $fname.'.'.$ext;
    // 	$c2['image_library'] = 'gd2';
    // 	$c2['create_thumb'] = TRUE;
    // 	$c2['maintain_ratio'] = FALSE;
    // 	$c2['width']         = 200;
    // 	$c2['height']       = 200;
    // 	$this->load->library('upload', $config1);
    // 	$this->upload->do_upload('files2');
    // 	$data1 = array('upload_data' => $this->upload->data());
    // 	$arr['imgpath'] = base_url('assets/uploadFiles/study/').$data1['upload_data']['file_name'];
    // 	$arr['imgname'] = $data1['upload_data']['file_name'];
    // 	$this->load->library('image_lib', $c2);
    // 	$this->image_lib->resize();
    // }
    // elseif($this->input->post('imgurl')!=''){
    // 	$arr['imgpath'] = $this->input->post('imgurl');
    // 	$arr['imgname'] = 'noname';
    // }
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Counsellor/EmailSignature/');
  }
  public function updateEmailSignature()
  {
    $tbl = 'signatures';
    $arr = array(
      'title' => $this->input->post('title'),
      'signature' => $this->input->post('signature')
    );
    // if($_FILES["files2"]["name"]!=''){
    //  	$fname = "IMG_".date("Ymd_His");
    //  	$ext=$file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
    // 	$config1['upload_path'] = './assets/uploadFiles/study/';
    // 	$config1['allowed_types'] = 'gif|jpg|png|jpeg';
    // 	$config1['file_name'] = $fname.'.'.$ext;
    // 	$c2['image_library'] = 'gd2';
    // 	$c2['create_thumb'] = TRUE;
    // 	$c2['maintain_ratio'] = FALSE;
    // 	$c2['width']         = 200;
    // 	$c2['height']       = 200;
    // 	$this->load->library('upload', $config1);
    // 	$this->upload->do_upload('files2');
    // 	$data1 = array('upload_data' => $this->upload->data());
    // 	$arr['imgpath'] = base_url('assets/uploadFiles/study/').$data1['upload_data']['file_name'];
    // 	$arr['imgname'] = $data1['upload_data']['file_name'];
    // 	$this->load->library('image_lib', $c2);
    // 	$this->image_lib->resize();
    // }
    // elseif($this->input->post('imgurl')!=''){
    // 	$arr['imgpath'] = $this->input->post('imgurl');
    // 	$arr['imgname'] = 'noname';
    // }

    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Counsellor/EmailSignature/');
  }
  public function deleteEmailSignature()
  {
    $tbl = 'signatures';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Counsellor/EmailSignature');
  }
  public function SenderEmail()
  {
    $tbl = 'tbl_senderemail';
    $data['senderemail'] = $this->mm->getAllData($tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('counsellor/header');
    //$this->load->view('counsellor/undercon',$data);
    $this->load->view('counsellor/senderemail', $data);
    $this->load->view('counsellor/footer');
  }
  public function addSenderEmail()
  {
    $tbl = 'tbl_senderemail';
    $arr = array(
      'email' => $this->input->post('email'),
      'created_at' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Counsellor/SenderEmail/');
  }
  public function updateSenderEmail()
  {
    $tbl = 'tbl_senderemail';
    $arr = array(
      'email' => $this->input->post('email')
    );

    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Counsellor/SenderEmail/');
  }
  public function deleteSenderEmail()
  {
    $tbl = 'tbl_senderemail';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Counsellor/SenderEmail');
  }
  public function SetDefaultEmail()
  {
    $tbl = 'tbl_senderemail';
    $arr = array(
      'is_default' => '0'
    );
    $this->mm->updateTable($arr, $tbl);
    $arr2 = array(
      'is_default' => '1'
    );
    $this->mm->updateData($arr2, $this->uri->segment(3), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Counsellor/SenderEmail/');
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
      'is_default' => '0'
    );
    $this->mm->updateTable($arr, $tbl);
    $arr2 = array(
      'is_default' => '1'
    );
    $this->mm->updateData($arr2, $this->uri->segment(3), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Counsellor/EmailSignature/');
  }
  public function Users()
  {
    $tbl = 'leads';
    $data['users'] = $this->mm->getAllData($tbl);

    $this->load->view('counsellor/header');
    $this->load->view('counsellor/undercon', $data);
    $this->load->view('counsellor/users', $data);
    $this->load->view('counsellor/footer');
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
      'created_at' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Reminder set Sucessfully.');
    redirect(base_url() . 'Counsellor/' . $this->uri->segment(3) . '/' . $this->uri->segment(4));
  }
  public function Reminder()
  {
    $this->load->view('counsellor/header');
    $this->load->view('counsellor/reminder');
    $this->load->view('counsellor/footer');
  }
  public function deleteReminder()
  {
    $tbl = 'tbl_reminder';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Counsellor/' . $this->uri->segment(4) . '/' . $this->uri->segment(5));
  }

  public function leadtype()
  {
    $tbl = 'lead_types';
    $where = array('userid' => $this->session->userdata('userid'));
    $data['leadtype'] = $this->mm->getAllData7($where, $tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('counsellor/header');
    $this->load->view('counsellor/leadtype', $data);
    $this->load->view('counsellor/footer');
  }
  public function addleadtype()
  {

    $slug = $this->slugify3($this->input->post('title'));
    $tbl = 'lead_types';
    $arr = array(
      'userid' => $this->session->userdata('userid'),
      'title' => trim(preg_replace('/\s+/', ' ', $this->input->post('title'))),
      'slug' => $slug,
      'status' => '1',
      'created_at' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Counsellor/leadtype/');
  }
  public function updateleadtype()
  {
    $oldlt = $this->mm->getDataById($this->input->post('id'), 'lead_types');
    $oldltype = $oldlt->slug;
    $slug = $this->slugify3($this->input->post('title'));
    $tbl = 'lead_types';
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
    redirect(base_url() . 'Counsellor/leadtype/');
  }
  public function deleteleadtype()
  {
    $tbl = 'lead_types';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Counsellor/leadtype');
  }
  public function Clear()
  {
    unset($_SESSION[$this->uri->segment(3)]);
    redirect(base_url() . 'Counsellor/StudentLeads/' . $this->uri->segment(4));
  }
  public function ClearAll()
  {
    unset($_SESSION['program']);
    unset($_SESSION['country']);
    unset($_SESSION['state']);
    unset($_SESSION['start_date']);
    unset($_SESSION['end_date']);
    unset($_SESSION['lead_date']);
    redirect(base_url() . 'Counsellor/StudentLeads/' . $this->uri->segment(3));
  }


  public function addCounsellor()
  {
    //print_r($_POST);die();
    $tbl = 'users';
    $arr = array(
      'loginid' => $this->input->post('loginid'),
      'password' => $this->input->post('password'),
      'name' => $this->input->post('name'),
      'email' => $this->input->post('email'),
      'mobile' => $this->input->post('mobile'),
      'status' => '1',
      'created_at' => date('Y-m-d H:i:s')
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
        $message = $this->load->view('counselloremplate/sendlogindetail', $dataMail, TRUE);
        $this->email->message($message);
        $this->email->send();
      }
    }
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Counsellor/counsellor/');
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
    redirect(base_url() . 'Counsellor/counsellor/');
  }
  public function deleteCounsellor()
  {
    $tbl = 'users';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Counsellor/counsellor');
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
        'created_at' => date('Y-m-d H:i:s')
      );

      $this->mm->addData($arr, $tbl);
    }

    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Counsellor/counsellor/');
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
    $where = array('loginid' => $loginid,);
    $tbl = 'tbl_agents';
    $loginidc = $this->mm->getCount($where, $tbl);
    if ($loginidc == 1) {
      redirect(base_url() . 'Counsellor/Agents/');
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
    $this->load->view('counsellor/header');
    $this->load->view('counsellor/agents', $data);
    $this->load->view('counsellor/footer');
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
      'created_at' => date('Y-m-d H:i:s')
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
        $message = $this->load->view('counselloremplate/sendlogindetail', $dataMail, TRUE);
        $this->email->message($message);
        $this->email->send();
      }
    }
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Counsellor/Agents/');
  }
  public function updateAgents()
  {
    $tbl = 'tbl_agents';
    $arr = array(
      'password' => $this->input->post('password'),
      'name' => $this->input->post('name'),
      'email' => $this->input->post('email'),
      'mobile' => $this->input->post('mobile')
    );

    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Counsellor/Agents/');
  }
  public function deleteAgents()
  {
    $tbl = 'tbl_agents';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Counsellor/Agents');
  }

  public function Brochure()
  {
    $tbl = 'brochures';
    $data['Brochure'] = $this->mm->getAllData($tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('counsellor/header');
    $this->load->view('counsellor/Brochure', $data);
    $this->load->view('counsellor/footer');
  }
  public function addBrochure()
  {
    //print_r($_POST);die();
    $tbl = 'brochures';
    $un = trim(str_replace(' ', '-', $this->input->post('name')), '-');
    $arr = array(
      'name' => $this->input->post('name'),
      'status' => '1',
      'created_at' => date('Y-m-d H:i:s')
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
    redirect(base_url() . 'Counsellor/Brochure/');
  }
  public function updateBrochure()
  {
    $tbl = 'brochures';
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
    redirect(base_url() . 'Counsellor/Brochure/');
  }
  public function DeleteBrochure()
  {
    $tbl = 'brochures';
    $id = $this->uri->segment('3');
    $img = $this->uri->segment('4');
    $res = $this->mm->deleteBrochure($id, $img, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Counsellor/Brochure/');
  }
  public function Universities()
  {
    $tbl = 'asign_brochures';
    $where = array('userid' => $this->session->userdata('loginid'));
    $data['alluni'] = $this->mm->getAllData7($where, $tbl);
    $this->load->view('counsellor/header');
    $this->load->view('counsellor/universities', $data);
    $this->load->view('counsellor/footer');
  }
  public function  addUniversities()
  {
    // This function expects the input to be UTF-8 encoded.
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
    $uname = slugify($this->input->post('name'));
    $tbl = 'universities';
    $arr = array(
      'name' => trim(preg_replace('/\s+/', ' ', $this->input->post('name'))),
      'uname' => $uname,
      'status' => '1',
      'created_at' => date('Y-m-d H:i:s')
    );

    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Counsellor/Universities');
  }
  public function updateUniversities()
  {
    $uname = $this->slugify3($this->input->post('name'));
    $tbl = 'universities';
    $arr = array(
      'name' => trim(preg_replace('/\s+/', ' ', $this->input->post('name'))),
      'uname' => $uname,
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . 'Counsellor/Universities');
  }
  public function deleteUniversities()
  {
    $id = $this->uri->segment('3');
    $img = $this->uri->segment('4');
    $res = $this->mm->deleteUniversities($id, $img);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Counsellor/Universities');
  }
  public function AddComment()
  {
    //print_r($_POST);die();
    $tbl = 'lead_followups';
    $arr = array(
      'userid' => $this->session->userdata('userid'),
      'std_id' => $this->input->post('id'),
      'followup' => $this->input->post('followup'),
      'comment' => $this->input->post('comment'),
      'status' => '0',
      'created_at' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Comment added Sucessfully.');
    redirect(base_url() . 'Counsellor/' . $this->uri->segment(3) . '/' . $this->uri->segment(4));
  }
  public function Comment()
  {
    $this->load->view('counsellor/header');
    $this->load->view('counsellor/comment');
    $this->load->view('counsellor/footer');
  }
  public function deleteComment()
  {
    $tbl = 'lead_followups';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Counsellor/' . $this->uri->segment(4));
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
      $tbl = 'leads';
      $res = $this->mm->deleteBulk($ids, $tbl);
      if ($res == true) {
        $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
      } else {
        $this->session->set_flashdata('emsg', 'Record not deleted. Error...');
      }
      redirect(base_url() . 'Counsellor/StudentLeads/' . $this->uri->segment(3));
    }
    if ($formSubmit == 'view') {
      $col = 'id';
      $ids = $_POST['selected_id'];
      $tbl = 'leads';
      $data['alllead'] = $this->mm->getWhereIn($col, $ids, $tbl);
      //print_r($data['alllead']);die();
      $this->load->view('counsellor/header');
      $this->load->view('counsellor/bulkemail', $data);
      $this->load->view('counsellor/footer');
    }
    if ($formSubmit == 'asign') {
      $col = 'id';
      $ids = $_POST['selected_id'];
      $tbl = 'leads';
      $data['alllead'] = $this->mm->getWhereIn($col, $ids, $tbl);
      //print_r($data['alllead']);die();
      $this->load->view('counsellor/header');
      $this->load->view('counsellor/asign', $data);
      $this->load->view('counsellor/footer');
    }
    if ($formSubmit == 'moveto') {
      $col = 'id';
      $ids = $_POST['selected_id'];
      $tbl = 'leads';
      $data['alllead'] = $this->mm->getWhereIn($col, $ids, $tbl);
      //print_r($data['alllead']);die();
      $this->load->view('counsellor/header');
      $this->load->view('counsellor/moveto', $data);
      $this->load->view('counsellor/footer');
    }
    if ($formSubmit == 'markcall') {
      $ids = $_POST['selected_id'];
      foreach ($ids as $rowid) {
        $rowid = $rowid;
        $tbl = 'leads';
        $arr = array(
          'called' => '1'
        );
        $this->mm->updateData($arr, $rowid, $tbl);
      }
      $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
      redirect(base_url() . 'Counsellor/StudentLeads/' . $this->uri->segment(3));
    }
    if ($formSubmit == 'marknotcall') {
      $ids = $_POST['selected_id'];
      foreach ($ids as $rowid) {
        $rowid = $rowid;
        $tbl = 'leads';
        $arr = array(
          'called' => '0'
        );
        $this->mm->updateData($arr, $rowid, $tbl);
      }
      $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
      redirect(base_url() . 'Counsellor/StudentLeads/' . $this->uri->segment(3));
    }
    if ($formSubmit == 'wapp') {
      $ids = $_POST['selected_id'];
      foreach ($ids as $rowid) {
        $rowid = $rowid;
        $tbl = 'leads';
        $arr = array(
          'wapp' => '1'
        );
        $this->mm->updateData($arr, $rowid, $tbl);
      }
      $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
      redirect(base_url() . 'Counsellor/StudentLeads/' . $this->uri->segment(3));
    }
    if ($formSubmit == 'uwapp') {
      $ids = $_POST['selected_id'];
      foreach ($ids as $rowid) {
        $rowid = $rowid;
        $tbl = 'leads';
        $arr = array(
          'wapp' => '0'
        );
        $this->mm->updateData($arr, $rowid, $tbl);
      }
      $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
      redirect(base_url() . 'Counsellor/StudentLeads/' . $this->uri->segment(3));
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
      $ts = 'leads';
      $stud = $this->mm->getDataById($rowid, $ts);
      //print_r($stud);
      $tbl = 'sent_mails';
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
        'pmobile' => $stud->mobile
      );
      if (!empty($stud->email)) {

        $dataMail = $arr3;
        $this->config->load('email', TRUE);
        $config = $this->config->item('email');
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
    redirect(base_url() . 'Counsellor/StudentLeads/' . $this->uri->segment(3));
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
        'created_at' => date('Y-m-d H:i:s')
      );
      $this->mm->addData($arr, $tbl);
    }

    $this->session->set_flashdata('smsg', 'Leads asigned Succesfully.');
    redirect(base_url() . 'Counsellor/StudentLeads/' . $this->uri->segment(3));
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
    redirect(base_url() . 'Counsellor/StudentLeads/' . $this->uri->segment(3));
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
      echo $this->mm->updateData($arr, $this->input->post('id'), 'leads');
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
          $where2 = array(
            'id' => $id[$count]
          );
          echo $this->mm->updateDataWhere($where2, $arr, 'leads');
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
        echo $this->mm->updateData($arr, $id, 'leads');
      }
    }
  }
  public function Task()
  {
    $this->load->view('counsellor/header');
    $this->load->view('counsellor/todolist');
    $this->load->view('counsellor/footer');
  }
  public function report()
  {
    $tbl = 'work_reports';
    if ($this->uri->segment(2) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(3), $tbl);
    }
    $this->load->view('counsellor/header');
    $this->load->view('counsellor/report', $data);
    $this->load->view('counsellor/footer');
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
      'created_at' => date('Y-m-d H:i:s')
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
    echo $insert;
    if ($insert == 0) {
      $arr = array(
        'empid' => $this->session->userdata('loginid'),
        'title' => $this->input->post('title'),
        'task' => $this->input->post('task'),
        'task_date' => $this->input->post('task_date'),
        'created_at' => date('Y-m-d H:i:s')
      );
      $this->mm->addData($arr, $tbl2);
      $this->session->set_flashdata('smsg', 'Report submitted.');
    }
    redirect(base_url('counsellor-report'));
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
    redirect(base_url('counsellor-report'));
  }
  public function chats()
  {
    if (!isset($_SESSION['chatUnlocked'])) {
      redirect(base_url('c/unlock-chat'));
    } else {
      $this->load->view('counsellor/header');
      $this->load->view('common/chats');
      $this->load->view('counsellor/footer');
    }
  }
  public function viewUnlockChat()
  {
    if (isset($_SESSION['chatUnlocked'])) {
      redirect(base_url('c/chat'));
    } else {
      $this->load->view('counsellor/header');
      $this->load->view('common/unlock-chat');
      $this->load->view('counsellor/footer');
    }
  }
  public function UnlockChat()
  {
    //print_r($_POST);die;
    $id = $this->session->userdata('userid');
    $password = md5($this->input->post('password'));
    $res = $this->mm->unlock($id, $password);
    if ($res > 0) {
      $newdata = ['chatUnlocked' => TRUE];
      $this->session->set_userdata($newdata);
      redirect(base_url('c/chat'));
    } else {
      $this->session->set_flashdata('error_msg', 'Incorrect Password.');
      redirect(base_url('c/unlock-chat'));
    }
  }
  public function lockChat()
  {
    unset($_SESSION['chatUnlocked']);
    redirect(base_url('c/unlock-chat'));
  }
  public function myleads()
  {
    $this->load->view('counsellor/header');
    $this->load->view('counsellor/leads');
    $this->load->view('counsellor/footer');
  }
  public function  addStudentLeadsFFF()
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
      'status' => '1',
      'userid' => $this->session->userdata('userid'),
      'created_at' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Counsellor/' . $this->uri->segment(3) . '/' . $this->uri->segment(4));
  }
  public function  updateStudentLeads()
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
      'lead_type' => $this->input->post('lead_type') == '' ? 'new' : $this->input->post('lead_type')
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully.');
    redirect(base_url() . 'Counsellor/myleads/' . $this->uri->segment(3));
  }
  public function DeleteStudentLeads()
  {
    $tbl = 'leads';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url() . 'Counsellor/StudentLeads/' . $this->uri->segment(4));
  }
  public function uploadCSV()
  {
    $this->mm->uploadData();
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url() . 'Counsellor/StudentLeadsForm');
  }
  public function importFFF()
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
        'lead_type'  => 'new',
        'created_at' => date('Y-m-d H:i:s'),
        'userid' => $this->session->userdata('userid')
      );
    }
    $this->session->set_flashdata('smsg', 'Data import Sucessfully');
    $this->mm->insert($data);
  }
  public function user()
  {
    $this->load->view('counsellor/header');
    $this->load->view('common/userprofile');
    $this->load->view('counsellor/footer');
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
        'lead_type'  => $row["lead_type"] ?? 'new',
        'created_at' => date('Y-m-d H:i:s'),
        'userid' => $this->session->userdata('userid'),
        'asign' => 1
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
    $ids = $this->mm->getAllData7(array('userid' => $this->session->userdata('userid'), 'asign' => 1), 'leads');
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
          'created_at' => date('Y-m-d H:i:s')
        );
        $this->mm->addData($arr, 'asigned_leads');
      }
      $this->mm->updateData(array('asign' => 0), $row->id, 'leads');
    }
  }
  public function  addStudentLeads()
  {
    //print_r($_POST);die;
    //die;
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
      'status' => '1',
      'userid' => $this->session->userdata('userid'),
      'created_at' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $last_id = $this->db->insert_id();
    if (!empty($this->input->post('comment'))) {
      $arr2 = array(
        'userid' => $this->session->userdata('userid'),
        'std_id' => $last_id,
        'comment' => $this->input->post('comment'),
        'created_at ' => date('Y-m-d H:i:s')
      );
      $this->mm->addData($arr2, 'lead_followups');
    }
    $arr3 = array(
      'clr_id' => $this->session->userdata('userid'),
      'std_id' => $last_id,
      'lead_type' => $this->input->post('lead_type') == '' ? 'new' : $this->input->post('lead_type'),
      'status' => 1,
      'created_at ' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr3, 'asigned_leads');
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url('counsellor/add-leads'));
  }
  public function Leave()
  {
    $tbl = 'employee_leaves';
    $where = ['emp_id' => $this->session->userdata('userid')];
    $data['rows'] = $this->mm->getDataByOW('id', 'DESC', $where, $tbl);
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('counsellor/header');
    $this->load->view('counsellor/leave', $data);
    $this->load->view('counsellor/footer');
  }
  public function addLeave()
  {
    $tbl2 = 'employee_leaves';
    $arr = array(
      'emp_id' => $this->session->userdata('userid'),
      'start_date' => $this->input->post('start_date'),
      'end_date' => $this->input->post('end_date'),
      'description' => $this->input->post('description'),
      'leave_type' => $this->input->post('leave_type'),
      'created_at' => date('Y-m-d H:i:s')
    );
    $emp = $this->mm->getDataById($this->session->userdata('userid'), 'users');
    $reult = $this->mm->addData($arr, $tbl2);
    if ($reult) {
      $data = [
        'name' => $emp->name,
        'email' => $emp->email,
        'mobile' => $emp->mobile,
        'start_date' => $this->input->post('start_date'),
        'end_date' => $this->input->post('end_date'),
        'description' => $this->input->post('description'),
        'leave_type' => $this->input->post('leave_type'),
      ];
      $dataMail = $data;
      $to = 'amanahlawat1918@gmail.com';
      $this->config->load('email', TRUE);
      $config = $this->config->item('email');
      $this->email->initialize($config);
      $this->email->from('info@tutelagestudy.com', 'Tutelage Study');
      $this->email->to($to);
      $this->email->cc('tutelagechennai@gmail.com');
      $this->email->subject('Leave Request');
      $message = $this->load->view('mailTemplate/leave_template', $dataMail, TRUE);
      $this->email->message($message);
      $this->email->send();
    }
    $this->session->set_flashdata('smsg', 'Leave applied successfully.');
    redirect(base_url('Counsellor/Leave'));
  }
  public function updateLeave()
  {
    $tbl = 'employee_leaves';
    $arr = array(
      'start_date' => $this->input->post('start_date'),
      'end_date' => $this->input->post('end_date'),
      'description' => $this->input->post('description'),
      'leave_type' => $this->input->post('leave_type'),
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url('Counsellor/Leave'));
  }
  public function mt()
  {
    $this->load->view('mailTemplate/leave_template');
  }
  public function AsignTask()
  {
    $tbl = 'to_do_lists';
    $whr = array('asign_by=' => $this->session->userdata('userid'));
    $data['rows'] = $this->mm->getDataByOW('id', 'DESC', $whr, $tbl);
    $data['logger'] = $this->mm->getUserDetails3(['id' => $this->session->userdata('userid')], 'users');
    if ($this->uri->segment(3) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
    }
    $this->load->view('counsellor/header', $data);
    $this->load->view('common/asign-task');
    $this->load->view('counsellor/footer');
  }
  public function addLeads()
  {
    $consdet = $this->mm->getAllData3('id', $this->session->userdata('userid'), 'users');
    $leadcount = $this->mm->getCount(['clr_id' => $consdet->id], 'asigned_leads');
    $data['sources'] = $this->mm->get_unique_sources();
    if ($leadcount > 0) {
      $this->load->view('counsellor/header');
      $this->load->view('counsellor/add-leads', $data);
      $this->load->view('counsellor/footer');
    } else {
      redirect(base_url('Counsellor/'));
    }
  }


  public function upload_document()
  {
    $tbl = 'user_documents';
    $data['rows'] = $this->mm->getAllData7(['user_id' => $this->session->userdata('userid')], $tbl);
    if ($this->uri->segment(2) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(3), $tbl);
    }
    $this->load->view('counsellor/header', $data);
    $this->load->view('counsellor/upload-document');
    $this->load->view('counsellor/footer');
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
          $uploadData[$i]['user_id'] = $this->session->userdata('userid');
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
    redirect(base_url('Counsellor/upload_document'));
  }
  public function student()
  {
    $data['student'] = $this->mm->getAllData3('id', $this->uri->segment(3), 'leads');
    $data['userrole'] = 'counsellor';
    $this->load->view('counsellor/header', $data);
    $this->load->view('common/studentprofile');
    $this->load->view('counsellor/footer');
  }
  public function ajaxAsignLeads()
  {
    if ($this->input->post('ids')) {
      $email_to = $this->input->post('email_to');
      $role = $this->input->post('role');
      $id = $this->input->post('ids');
      $ir = 0;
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
          $ir++;
        }
      }
    }
    echo $ir;
  }
  public function ajaxBulkDelete()
  {
    if ($this->input->post('ids')) {
      $id = $this->input->post('ids');
      for ($count = 0; $count < count($id); $count++) {
        $web = ['clr_id' => $this->input->post('clr_id'), 'std_id' => $id[$count]];
        $tbl = 'asigned_leads';
        $this->mm->deleteByWhere($web, $tbl);
      }
    }
  }
  public function ajaxUnAsignLeads()
  {
    if ($this->input->post('ids')) {
      //$email_to = $this->input->post('email_to');
      //$role = $this->input->post('role');
      $id = $this->input->post('ids');
      $td = 0;
      for ($count = 0; $count < count($id); $count++) {
        $web = array(
          'clr_id' => $this->input->post('clr_id'),
          'std_id' => $id[$count]
        );
        $checkAsignedLead = $this->mm->getCount($web, 'asigned_leads');
        if ($checkAsignedLead > 0) {
          $tbl = 'asigned_leads';
          $where = array(
            'std_id' => $id[$count],
            'clr_id' => $this->input->post('clr_id')
          );
          $this->mm->deleteByWhere($where, $tbl);
          $td++;
        }
      }
    }
    echo $td;
  }
  public function TrackComment()
  {
    $data['ud'] = $this->mm->getDataById($this->session->userdata('userid'), 'users');
    $this->load->view('counsellor/header', $data);
    $this->load->view('track/counsellor-comment');
    $this->load->view('counsellor/footer');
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
    if (isset($_SESSION['ls']['city'])) {
      $wd['city'] = $_SESSION['ls']['city'];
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
    if (isset($_SESSION['ls']['city'])) {
      $wd['city'] = $_SESSION['ls']['city'];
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
  public function leadStatics()
  {
    $data['sources'] = $this->mm->get_unique_sources();
    $data['websites'] = $this->mm->get_unique_websites();
    $data['userController'] = 'user';
    $this->load->view('counsellor/header');
    $this->load->view('common/lead-details', $data); // Passing data to the view
    $this->load->view('counsellor/footer');
  }
  public function leadStaticsDetails($website)
  {
    $website = urldecode($website);
    $data['website'] = $this->mm->getUserDetails3(['website' => $website], 'websites');
    $data['sources'] = $this->mm->get_unique_sources_web($website);

    // Load the views with data
    $this->load->view('counsellor/header');
    $this->load->view('common/website-leads-dashboard', $data); // Passing data to the view
    $this->load->view('counsellor/footer');
  }
}
