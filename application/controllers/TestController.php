<?php
defined('BASEPATH') or exit('No direct script access allowed');

class TestController extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('MasterModel', 'mm');
    $this->load->helper('text');
    date_default_timezone_set("Asia/kolkata");
  }
  public function index()
  {
    echo "Hello";
  }
  public function updateApplicationStdName()
  {
    $app = $this->mm->getAllData('tbl_shortlist');
    // printArray($app);
    // die;
    foreach ($app as $row) {
      $std = $this->mm->getDataById($row->stdid, 'tbl_users');
      if ($std == false) {
        $std_name = 'restore';
        $arr2 = ['id' => $row->stdid, 'name' => $std_name];
        $this->mm->addData($arr2, 'tbl_users');
        $where = ['id' => $row->id];
        $arr = ['std_name' => $std_name];
        $this->mm->updateDataWhere($where, $arr, 'tbl_shortlist');
      } else {
        $std_name = $std->name;
        $where = ['id' => $row->id];
        $arr = ['std_name' => $std_name];
        $this->mm->updateDataWhere($where, $arr, 'tbl_shortlist');
      }
    }
  }
  public function updateApplicationProgram()
  {
    $app = $this->mm->getAllData7(['program' => ''], 'tbl_shortlist');
    // printArray($app);
    // die;
    foreach ($app as $row) {
      $prog = $this->mm->getDataById($row->prog_id, 'tbl_ucourses');
      $uni = $this->mm->getDataById($prog->u_id, 'tbl_universities');
      $program = $prog->course_name;
      $university = $uni->name;
      $where = ['id' => $row->id];
      $arr = ['program' => $program, 'university' => $university];
      $this->mm->updateDataWhere($where, $arr, 'tbl_shortlist');
    }
  }
  public function checkDltStd()
  {
    $app = $this->mm->getDataByGroup3('id', 'ASC', 'tbl_studentdocument', 'std_id');
    // printArray($app);
    // die;
    foreach ($app as $row) {
      $std = $this->mm->getDataById($row->std_id, 'tbl_users');
      if ($std == false) {
        $std_name = 'restore';
        //echo "<br>";
        $arr2 = ['id' => $row->std_id, 'name' => $std_name];
        $this->mm->addData($arr2, 'tbl_users');
      }
    }
  }
  public function sendMail()
  {
    $config['useragent'] = 'CodeIgniter';
    $config['protocol'] = 'mail';
    $config['smtp_host'] = 'ssl://smtp.googlemail.com';
    $config['smtp_user'] = '4hm3df4r42@gmail.com';
    $config['smtp_pass'] = '4hm3df4r42n4214f4r42urw4f4r42';
    $config['smtp_port'] = 587;
    $config['smtp_timeout'] = 5;
    $config['wordwrap'] = true;
    $config['wrapchars'] = 76;
    $config['mailtype'] = 'html';
    $config['charset'] = 'utf-8';
    $config['validate'] = false;
    $config['priority'] = 3;
    $config['crlf'] = "\r\n";
    $config['newline'] = "\r\n";
    $config['bcc_batch_mode'] = false;
    $config['bcc_batch_size'] = 200;

    $data = ['name' => 'Ahmed Faraz', 'message' => 'Hello , how are you ?'];
    $this->email->initialize($config);
    $this->email->from('4hm3df4r42@gmail.com', 'Mohd Faraz');
    $this->email->to('farazahmad280@gmail.com');
    //$this->email->cc($cc);
    $this->email->subject('Student information');
    //$message = $this->load->view('mailTemplate/test', $data, TRUE);
    $message = 'Hello there.';

    $this->email->message($message);

    $sended = $this->email->send();
    if ($sended) {
      echo "Sended";
    } else {
      //echo $this->email->error();
      echo "Failed";
      echo $this->email->print_debugger();
      printArray($this->email->print_debugger());
    }
  }
  public function ddl()
  {
    // echo "Hello World!";
    // die;
    $app = $this->mm->getDataByGroup3('id', 'ASC', 'tbl_followup', 'std_id');
    // printArray($app);
    // die;
    $c = 0;
    foreach ($app as $row) {
      $std = $this->mm->getDataById($row->std_id, 'tbl_users');
      if ($std == false) {
        $this->mm->deleteByWhere(['std_id' => $row->std_id], 'tbl_followup');
        $c++;
      }
    }
    echo $c;
  }
  public function ddc()
  {
    // echo "Hello World!";
    // die;
    $app = $this->mm->getDataByGroup3('id', 'ASC', 'tbl_followup', 'userid');
    // printArray($app);
    // die;
    $c = 0;
    foreach ($app as $row) {
      $std = $this->mm->getDataById($row->userid, 'users');
      if ($std == false) {
        $this->mm->deleteByWhere(['userid' => $row->userid], 'tbl_followup');
        $c++;
      }
    }
    echo $c;
  }
  public function unasign()
  {
    $app = $this->mm->getAllData7(['status' => '0'], 'users');
    // printArray($app);
    // die;
    $c = 0;
    foreach ($app as $row) {
      $this->mm->deleteByWhere(['clr_id' => $row->id], 'asigned_leads');
      $c++;
    }
    echo $c;
  }
  public function asignAllLead()
  {

    $limit = 1000;
    //echo "<br>";
    if (isset($_SESSION['start'])) {
      $start = $_SESSION['start'];
    } else {
      $start = 0;
    }
    // echo $start;
    // echo "<br>";
    if (isset($_SESSION['page'])) {
      $page = $_SESSION['page'];
    } else {
      $page = 1;
    }
    // echo $page;
    // echo "<br>";
    $wc['created_on >'] = date('2021-01-01');

    $wc['created_on <'] = date('2022-11-18');

    $leads = $this->mm->getLeads($wc, $limit, $start);
    //$id = ['28320', '28319', '28318'];
    // printArray($leads);
    // die;
    $c = 0;
    foreach ($leads as $lead) {

      $clrs = ['62'];
      foreach ($clrs as $clr) {
        $web = array(
          'clr_id' => $clr,
          'std_id' => $lead->id,
        );
        //printArray($web);
        $checkAsignedLead = $this->mm->getCount($web, 'asigned_leads');
        if ($checkAsignedLead == 0) {
          $arr = array(
            'std_id' => $lead->id,
            'clr_id' => $clr,
            'status' => '1',
            'created_on' => $lead->created_on,
          );
          //printArray($arr);
          $this->mm->addData($arr, 'asigned_leads');
          $c++;
        }
      }
    }
    $_SESSION['start'] = $limit * $page;
    $_SESSION['page'] = $page + 1;
    echo $c . " Lead asigned " . $start . " to " . $_SESSION['start'];
  }

  public function removeExtraLeads()
  {
    $rows = $this->mm->getDataByOWG('id', 'ASC', ['id !=' => 0], 'clr_id', 'asigned_leads');
    foreach ($rows as $row) {
      $chk = $this->mm->getCount(['id' => $row->clr_id], 'users');
      if ($chk == 0) {
        $this->mm->deleteByWhere(['clr_id' => $row->clr_id], 'asigned_leads');
      }
    }
    echo count($rows);
  }
  public function removeExtraComment()
  {
    $rows = $this->mm->getDataByOWG('id', 'ASC', ['id !=' => 0], 'userid', 'lead_followups');
    foreach ($rows as $row) {
      $chk = $this->mm->getCount(['id' => $row->userid], 'users');
      if ($chk == 0) {
        $this->mm->deleteByWhere(['userid' => $row->userid], 'lead_followups');
      }
    }
    echo count($rows);
  }
  public function removeExtraFollowup()
  {
    $rows = $this->mm->getDataByOWG('id', 'ASC', ['id !=' => 0], 'userid', 'tbl_followup');
    foreach ($rows as $row) {
      $chk = $this->mm->getCount(['id' => $row->userid], 'users');
      if ($chk == 0) {
        $this->mm->deleteByWhere(['userid' => $row->userid], 'tbl_followup');
      }
    }
    echo count($rows);
  }
  public function asignLeadToT()
  {
    $clr_id = '69';

    $where = '(created_on >= "2021-01-01 00:00:00" and created_on < "2021-02-01 00:00:00")';
    $leads = $this->mm->getLead($where);
    $tr = 0;
    $ir = 0;
    foreach ($leads as $row) {
      $tr++;
      $chk = $this->mm->getCount(['clr_id' => $clr_id, 'std_id' => $row->id], 'tbl_asignlead');
      if ($chk == 0) {
        $arr = [
          'std_id' => $row->id,
          'clr_id' => $clr_id,
          'lead_type' => $row->lead_type,
          'status' => $row->status,
        ];
        $this->mm->addData($arr, 'tbl_asignlead');
        $ir++;
      }
    }
    echo $ir . '<br>';

    $where = '(created_on >= "2021-04-01 00:00:00" and created_on < "2021-05-01 00:00:00")';
    $leads = $this->mm->getLead($where);
    $tr = 0;
    $ir = 0;
    foreach ($leads as $row) {
      $tr++;
      $chk = $this->mm->getCount(['clr_id' => $clr_id, 'std_id' => $row->id], 'tbl_asignlead');
      if ($chk == 0) {
        $arr = [
          'std_id' => $row->id,
          'clr_id' => $clr_id,
          'lead_type' => $row->lead_type,
          'status' => $row->status,
        ];
        $this->mm->addData($arr, 'tbl_asignlead');
        $ir++;
      }
    }
    echo $ir . '<br>';

    $where = '(created_on >= "2021-07-01 00:00:00" and created_on < "2021-08-01 00:00:00")';
    $leads = $this->mm->getLead($where);
    $tr = 0;
    $ir = 0;
    foreach ($leads as $row) {
      $tr++;
      $chk = $this->mm->getCount(['clr_id' => $clr_id, 'std_id' => $row->id], 'tbl_asignlead');
      if ($chk == 0) {
        $arr = [
          'std_id' => $row->id,
          'clr_id' => $clr_id,
          'lead_type' => $row->lead_type,
          'status' => $row->status,
        ];
        $this->mm->addData($arr, 'tbl_asignlead');
        $ir++;
      }
    }
    echo $ir . '<br>';

    $where = '(created_on >= "2021-10-01 00:00:00" and created_on < "2021-11-01 00:00:00")';
    $leads = $this->mm->getLead($where);
    $tr = 0;
    $ir = 0;
    foreach ($leads as $row) {
      $tr++;
      $chk = $this->mm->getCount(['clr_id' => $clr_id, 'std_id' => $row->id], 'tbl_asignlead');
      if ($chk == 0) {
        $arr = [
          'std_id' => $row->id,
          'clr_id' => $clr_id,
          'lead_type' => $row->lead_type,
          'status' => $row->status,
        ];
        $this->mm->addData($arr, 'tbl_asignlead');
        $ir++;
      }
    }
    echo $ir . '<br>';

    $where = '(created_on >= "2022-01-01 00:00:00" and created_on < "2022-02-01 00:00:00")';
    $leads = $this->mm->getLead($where);
    $tr = 0;
    $ir = 0;
    foreach ($leads as $row) {
      $tr++;
      $chk = $this->mm->getCount(['clr_id' => $clr_id, 'std_id' => $row->id], 'tbl_asignlead');
      if ($chk == 0) {
        $arr = [
          'std_id' => $row->id,
          'clr_id' => $clr_id,
          'lead_type' => $row->lead_type,
          'status' => $row->status,
        ];
        $this->mm->addData($arr, 'tbl_asignlead');
        $ir++;
      }
    }
    echo $ir . '<br>';

    $where = '(created_on >= "2022-04-01 00:00:00" and created_on < "2022-05-01 00:00:00")';
    $leads = $this->mm->getLead($where);
    $tr = 0;
    $ir = 0;
    foreach ($leads as $row) {
      $tr++;
      $chk = $this->mm->getCount(['clr_id' => $clr_id, 'std_id' => $row->id], 'tbl_asignlead');
      if ($chk == 0) {
        $arr = [
          'std_id' => $row->id,
          'clr_id' => $clr_id,
          'lead_type' => $row->lead_type,
          'status' => $row->status,
        ];
        $this->mm->addData($arr, 'tbl_asignlead');
        $ir++;
      }
    }
    echo $ir . '<br>';

    $where = '(created_on >= "2022-07-01 00:00:00" and created_on < "2022-08-01 00:00:00")';
    $leads = $this->mm->getLead($where);
    $tr = 0;
    $ir = 0;
    foreach ($leads as $row) {
      $tr++;
      $chk = $this->mm->getCount(['clr_id' => $clr_id, 'std_id' => $row->id], 'tbl_asignlead');
      if ($chk == 0) {
        $arr = [
          'std_id' => $row->id,
          'clr_id' => $clr_id,
          'lead_type' => $row->lead_type,
          'status' => $row->status,
        ];
        $this->mm->addData($arr, 'tbl_asignlead');
        $ir++;
      }
    }
    echo $ir . '<br>';

    $where = '(created_on >= "2022-10-01 00:00:00" and created_on < "2022-11-01 00:00:00")';
    $leads = $this->mm->getLead($where);
    $tr = 0;
    $ir = 0;
    foreach ($leads as $row) {
      $tr++;
      $chk = $this->mm->getCount(['clr_id' => $clr_id, 'std_id' => $row->id], 'tbl_asignlead');
      if ($chk == 0) {
        $arr = [
          'std_id' => $row->id,
          'clr_id' => $clr_id,
          'lead_type' => $row->lead_type,
          'status' => $row->status,
        ];
        $this->mm->addData($arr, 'tbl_asignlead');
        $ir++;
      }
    }
    echo $ir . '<br>';
  }
}
