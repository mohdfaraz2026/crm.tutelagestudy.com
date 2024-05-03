 <?php
  defined('BASEPATH') or exit('No direct script access allowed');

  class AdminStudentLeads extends CI_Controller
  {
    function __construct()
    {
      parent::__construct();
      $this->load->model('MasterModel', 'mm');
      $this->load->helper('text');
      $this->load->helper('url');
      $this->load->library('session');
      $this->load->library('csvimport');
      error_reporting(0);
      date_default_timezone_set("Asia/kolkata");
      if (!isset($_SESSION['adminLoggedIn'])) {
        redirect(base_url('AdminLogin/login'));
      } else {
        $this->cuid = $this->session->userdata('userid');
      }
    }

    public function leads()
    {
      $tbl = 'leads';
      $data['c_department_id'] = $this->uri->segment(3);
      $data['department'] = $this->mm->getDataById($data['c_department_id'], 'lead_departments');
      $data['limit_per_page'] = isset($_SESSION['limit_per_page']) ? $_SESSION['limit_per_page'] : '10';
      $data['lead_oc'] = isset($_SESSION['lead_oc']) ? $_SESSION['lead_oc'] : 'id';
      $data['lead_ov'] = isset($_SESSION['lead_ov']) ? $_SESSION['lead_ov'] : 'DESC';
      $data['page_number'] = isset($_GET['pn']) ? $_GET['pn'] : '1';

      $whrlt = ['department_id' => $data['c_department_id']];
      $data['leadtype'] = $this->mm->getDataByOW('order_weight', 'ASC', $whrlt, 'lead_types');
      //printArray($data['leadtype']);
      $data['clt'] = $this->uri->segment(4);
      //die;
      $clr_id = null;
      $oc = $data['lead_oc'];
      $ov = $data['lead_ov'];
      $page = is_numeric($data['page_number']) ? ($data['page_number'] - 1) : 0;
      $start_from = $page * $data['limit_per_page'];
      if (isset($_GET['search'])) {
        $key = $_GET['search'];
        //$wd = '((name like "%' . $key . '%" or email like "%' . $key . '%" or mobile like "%' . $key . '%") and lead_type != "trash")';
        $data['rows'] = $this->mm->getLeadsBySearch($oc, $ov, $data['limit_per_page'], $start_from, $data['c_department_id'], $key);
        $data['count'] = $this->mm->CountLeadsBySearch($data['c_department_id'], $key);
      } else {
        if (isset($_SESSION['ls'])) {
          if (isset($_SESSION['ls']['start_date'])) {
            $wd['created_at >='] = $_SESSION['ls']['start_date'];
          }
          if (isset($_SESSION['ls']['end_date'])) {
            $wd['created_at <'] = date('Y-m-d', strtotime($_SESSION['ls']['end_date'] . '+1 day'));
          }
          if (isset($_SESSION['ls']['intr_result'])) {
            $wd['intr_result >='] = $_SESSION['ls']['intr_result'];
          }

          if (isset($_SESSION['ls']['asigned'])) {
            $clr_id = $_SESSION['ls']['asigned'];
          }

          $sarr4 = $_SESSION['ls'];
          unset($sarr4['start_date']);
          unset($sarr4['end_date']);
          unset($sarr4['asigned']);
          unset($sarr4['intr_result']);
          if (!empty($sarr4)) {
            foreach ($sarr4 as $key => $value) {
              $wd[$key] = $value;
            }
          }
        }
        $wd['lead_type'] = $data['clt'];
        $data['rows'] = $this->mm->getLeadsByCondition($oc, $ov, $data['limit_per_page'], $start_from, $wd, $clr_id);
        $data['count'] = $this->mm->CountLeadsByCondition($wd, $clr_id);
      }

      $pn = $data['page_number'];
      $data['start'] = ((($pn - 1) * $data['limit_per_page']) + 1);
      $tp = intval(($data['count'] / $data['limit_per_page']));
      if ($pn > $tp) {
        $data['end'] = $data['count'];
      } else {
        $data['end'] = $data['start'] + ($data['limit_per_page'] - 1);
      }
      $data['i'] = $data['start'];
      $data['tp'] = ceil($data['count'] / $data['limit_per_page']);
      $data['ppage'] = $data['page_number'] - 1;
      $data['npage'] = $data['page_number'] + 1;
      $data['b1'] = $data['page_number'] - 2;
      $data['b2'] = $data['page_number'] - 1;
      $data['b3'] = $data['page_number'];
      $data['b4'] = $data['page_number'] + 1;
      $data['b5'] = $data['page_number'] + 2;

      $this->load->view('admin/header', $data);
      $this->load->view('admin/student-leads');
      $this->load->view('admin/footer');
    }
    public function getLeadTypeCount()
    {
      $c_department_id = $_POST['c_department_id'];
      $clt = $_POST['clt'];

      $whrlt = ['department_id' => $c_department_id];
      $leadtype = $this->mm->getDataByOW('order_weight', 'ASC', $whrlt, 'lead_types');
      $output = '';
      foreach ($leadtype as $row) {
        $tbl2d = 'leads';
        if (isset($_SESSION['ls']['start_date'])) {
          $wc['created_at >='] = $_SESSION['ls']['start_date'];
        }
        if (isset($_SESSION['ls']['end_date'])) {
          $wc['created_at <'] = date('Y-m-d', strtotime($_SESSION['ls']['end_date'] . '+1 day'));
        }
        if (isset($_SESSION['ls']['intr_result'])) {
          $wc['intr_result >='] = $_SESSION['ls']['intr_result'];
        }
        if (isset($_SESSION['ls']['asigned'])) {
          $whr = ['clr_id' => $_SESSION['ls']['asigned']];
          $tbllead = 'asigned_leads';
          $al = $this->mm->getAllData7($whr, $tbllead);
          $room_id = array();
          foreach ($al as $row1) {
            $room_id[] = $row1->std_id;
          }
          $room = implode(",", $room_id);
          $ids = explode(",", $room);
        }
        $sarr2 = $_SESSION['ls'];
        unset($sarr2['start_date']);
        unset($sarr2['end_date']);
        unset($sarr2['asigned']);
        unset($sarr2['intr_result']);
        if (!empty($sarr2)) {
          foreach ($sarr2 as $key => $value) {
            $wc[$key] = $value;
          }
        }
        //$wc['event !='] = '';
        $wc['lead_type'] = $row->slug;
        if (isset($_SESSION['ls']['asigned'])) {
          $numoflead = $this->mm->getCount3($ids, $wc, $tbl2d);
        } else {
          $numoflead = $this->mm->getCount($wc, $tbl2d);
        }
        if ($clt == $row->slug) {
          $cls = 'btn-success';
        } else if ($numoflead == 0) {
          $cls = 'btn-outline-nazia';
        } else {
          $cls = 'btn-outline-warning';
        }

        $output .= '<a href="' . base_url('admin/leads/' . $c_department_id . '/' . $row->slug) . '" data-toggle="tooltip" class="btn btn-sm ' . $cls . ' "> ' . ucwords($row->title) . ' (' . $numoflead . ')' . ' </a>';
      }
      //echo json_encode($leadtype);
      echo $output;
    }



    public function removeextralead()
    {
      $rows = $this->mm->getDataByOWG('id', 'ASC', ['id !=' => 0], 'std_id', 'asigned_leads');
      foreach ($rows as $row) {
        $chk = $this->mm->getCount(['id' => $row->std_id], 'leads');
        if ($chk == 0) {
          $this->mm->deleteByWhere(['std_id' => $row->std_id], 'asigned_leads');
        }
      }

      echo count($rows);
    }
  }
