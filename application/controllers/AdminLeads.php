<?php
defined('BASEPATH') or exit('No direct script access allowed');

class AdminLeads extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->load->model('MasterModel', 'mm');
    $this->load->model('AdminLeadModel', 'alm');
    $this->load->helper('text');
    $this->load->helper('url');
    $this->load->library('session');
    $this->load->library('csvimport');
    date_default_timezone_set("Asia/kolkata");
    if (!isset($_SESSION['adminLoggedIn'])) {
      redirect(base_url('AdminLogin/login'));
    } else {
      $this->cuid = $this->session->userdata('userid');
    }
  }
  public function Departments()
  {
    $data['departments'] = $this->mm->getByWO(['status' => 1], 'position', 'ASC', 'lead_departments');
    $this->load->view('admin/header', $data);
    $this->load->view('admin/staff-departments');
    $this->load->view('admin/footer');
  }

  public function leads()
  {
    $clt = $this->uri->segment(4) ?? null;
    $data['lead_types'] = $this->mm->getByWO(['department_id' => $this->uri->segment(3)], 'position', 'ASC', 'lead_department_leadtypes');
    $data['departments'] = $this->mm->getByWO(['status' => 1], 'position', 'ASC', 'lead_departments');
    $tbl = 'leads';
    $data['c_department_id'] = $this->uri->segment(3);
    $data['department'] = $this->mm->getDataById($data['c_department_id'], 'lead_departments');

    $data['c_status_lead_type_id'] = $clt;
    $data['c_lead_type'] = $this->mm->getDataById($data['c_status_lead_type_id'], 'lead_department_leadtypes');

    $data['limit_per_page'] = isset($_SESSION['limit_per_page']) ? $_SESSION['limit_per_page'] : '10';
    if (isset($_SESSION['ls']['followup_date'])) {
      $data['lead_oc'] = 'followup_date';
      $data['lead_ov'] = 'DESC';
    } else {
      $data['lead_oc'] = isset($_SESSION['lead_oc']) ? $_SESSION['lead_oc'] : 'id';
      $data['lead_ov'] = isset($_SESSION['lead_ov']) ? $_SESSION['lead_ov'] : 'DESC';
    }
    $data['page_number'] = isset($_GET['pn']) ? $_GET['pn'] : '1';

    $whrlt = ['department_id' => $data['c_department_id']];
    $data['leadtype'] = $this->mm->getDataByOW('order_weight', 'ASC', $whrlt, 'lead_types');
    //printArray($data['leadtype']);
    $data['clt'] = $clt;
    //die;
    $clr_id = null;
    $mode = 'Include';
    $oc = $data['lead_oc'];
    $ov = $data['lead_ov'];
    $page = is_numeric($data['page_number']) ? ($data['page_number'] - 1) : 0;
    $start_from = $page * $data['limit_per_page'];
    $wd = null;
    if (isset($_GET['search'])) {
      $key = $_GET['search'];
      //$wd = '((name like "%' . $key . '%" or email like "%' . $key . '%" or mobile like "%' . $key . '%") and lead_type != "trash")';
      $data['rows'] = $this->alm->getLeadsBySearch($oc, $ov, $data['limit_per_page'], $start_from, $data['c_department_id'], $key);
      $data['count'] = $this->alm->CountLeadsBySearch($data['c_department_id'], $key);
    } else {
      if (isset($_SESSION['ls'])) {
        // if (isset($_SESSION['ls']['followup_date'])) {
        //   $wd2['followup_date <='] = $_SESSION['ls']['followup_date'];
        // }
        if (isset($_SESSION['ls']['start_date'])) {
          $wd2['created_at >='] = $_SESSION['ls']['start_date'];
        }
        if (isset($_SESSION['ls']['end_date'])) {
          $wd2['created_at <'] = date('Y-m-d', strtotime($_SESSION['ls']['end_date'] . '+1 day'));
        }
        if (isset($_SESSION['ls']['followup_date_from'])) {
          $wd2['followup_date >='] = $_SESSION['ls']['followup_date_from'];
        }
        if (isset($_SESSION['ls']['followup_date_to'])) {
          $wd2['followup_date <'] = date('Y-m-d', strtotime($_SESSION['ls']['followup_date_to'] . '+1 day'));
        }
        if (isset($_SESSION['ls']['intr_result'])) {
          $wd2['intr_result >='] = $_SESSION['ls']['intr_result'];
        }
        if (isset($_SESSION['ls']['lead_status_id'])) {
          $wd2['lead_status_id'] = $_SESSION['ls']['lead_status_id'] == 'Fresh' ? NULL : $_SESSION['ls']['lead_status_id'];
        }

        if (isset($_SESSION['ls']['asigned'])) {
          $clr_id = $_SESSION['ls']['asigned'];
        }
        if (isset($_SESSION['ls']['mode'])) {
          $mode = $_SESSION['ls']['mode'];
        }

        $sarr4 = $_SESSION['ls'];
        unset($sarr4['start_date']);
        unset($sarr4['end_date']);
        unset($sarr4['followup_date_from']);
        unset($sarr4['followup_date_to']);
        unset($sarr4['asigned']);
        unset($sarr4['intr_result']);
        unset($sarr4['mode']);
        // unset($sarr4['followup_date']);
        unset($sarr4['lead_status_id']);
        if (!empty($sarr4)) {
          foreach ($sarr4 as $key => $value) {
            $wd[$key] = $value;
          }
        }
      }
      $wd2['department_id'] = $data['c_department_id'];
      $wd2['status_lead_type_id'] = $data['c_status_lead_type_id'];
      $data['rows'] = $this->alm->getLeadsByCondition($oc, $ov, $data['limit_per_page'], $start_from, $wd2, $mode, $clr_id, $wd);
      $data['count'] = $this->alm->CountLeadsByCondition($wd2, $mode, $clr_id, $wd);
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
    $this->load->view('admin/admin-leads');
    $this->load->view('admin/footer');
  }
  public function getLeadTypeCount()
  {
    $c_department_id = $_POST['c_department_id'];
    $clt = $_POST['clt'];
    $clr_id = null;
    $mode = 'Include';
    $whrlt = ['department_id' => $c_department_id];
    $leadtype = $this->mm->getDataByOW('position', 'ASC', $whrlt, 'lead_department_leadtypes');

    if ($clt == null) {
      $clsd = 'btn-success';
    } else {
      $clsd = 'btn-outline-warning';
    }
    $wd = null;
    $output = '<a href="' . base_url('ad/leads/' . $c_department_id) . '" data-toggle="tooltip" class="btn btn-sm ' . $clsd . ' "> Default </a>';
    if ($leadtype != false) {
      foreach ($leadtype as $row) {
        if (isset($_SESSION['ls'])) {
          // if (isset($_SESSION['ls']['followup_date'])) {
          //   $wd2['followup_date <='] = $_SESSION['ls']['followup_date'];
          // }
          if (isset($_SESSION['ls']['followup_date_from'])) {
            $wd2['followup_date >='] = $_SESSION['ls']['followup_date_from'];
          }
          if (isset($_SESSION['ls']['followup_date_to'])) {
            $wd2['followup_date <'] = date('Y-m-d', strtotime($_SESSION['ls']['followup_date_to'] . '+1 day'));
          }
          if (isset($_SESSION['ls']['start_date'])) {
            $wd2['created_at >='] = $_SESSION['ls']['start_date'];
          }
          if (isset($_SESSION['ls']['end_date'])) {
            $wd2['created_at <'] = date('Y-m-d', strtotime($_SESSION['ls']['end_date'] . '+1 day'));
          }
          if (isset($_SESSION['ls']['intr_result'])) {
            $wd2['intr_result >='] = $_SESSION['ls']['intr_result'];
          }

          if (isset($_SESSION['ls']['asigned'])) {
            $clr_id = $_SESSION['ls']['asigned'];
          }
          if (isset($_SESSION['ls']['mode'])) {
            $mode = $_SESSION['ls']['mode'];
          }

          $sarr4 = $_SESSION['ls'];
          unset($sarr4['followup_date_from']);
          unset($sarr4['followup_date_to']);
          unset($sarr4['start_date']);
          unset($sarr4['end_date']);
          unset($sarr4['asigned']);
          unset($sarr4['intr_result']);
          unset($sarr4['mode']);
          // unset($sarr4['followup_date']);
          if (!empty($sarr4)) {
            foreach ($sarr4 as $key => $value) {
              $wd[$key] = $value;
            }
          }
        }
        $wd2['department_id'] = $c_department_id;
        $wd2['status_lead_type_id'] = $row->id;
        $numoflead = $this->alm->CountLeadsByCondition($wd2, $mode, $clr_id, $wd);
        if ($clt == $row->id) {
          $cls = 'btn-success';
        } else if ($numoflead == 0) {
          $cls = 'btn-outline-nazia';
        } else {
          $cls = 'btn-outline-warning';
        }

        $output .= '<a href="' . base_url('ad/leads/' . $c_department_id . '/' . $row->id) . '" data-toggle="tooltip" class="btn btn-sm ' . $cls . ' "> ' . ucwords($row->name) . ' (' . $numoflead . ')' . ' </a>';
      }
    }
    //echo json_encode($leadtype);
    echo $output;
  }
  public function exportSelectedData()
  {
    // printArray($_POST);
    // die;
    $ids = $this->input->post('ids');
    $ids = explode(',', $ids);
    $filename = 'leads_' . date('Ymd_His') . '.csv';
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: application/csv; ");
    // get data
    $usersData = $this->mm->exportSelectedLeads($ids);
    // file creation
    $file = fopen('php://output', 'w');
    $header = array("name", "father", "mother", "email", "mobile", "city", "state", "country", "intrested_course", "source");
    fputcsv($file, $header);
    foreach ($usersData as $key => $line) {
      fputcsv($file, $line);
    }
    fclose($file);
    exit;
  }
  public function export()
  {
    // printArray($_POST);
    // die;

    $filename = 'leads_' . date('Ymd_His') . '.csv';
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: application/csv; ");
    // get data
    $where['trash'] = 0;
    if (isset($_GET['department_id'])) {
      $where['department_id'] = $_GET['department_id'];
    }
    if (isset($_GET['status_lead_type_id'])) {
      $where['status_lead_type_id'] = $_GET['status_lead_type_id'] == 'null' ? NULL : $_GET['status_lead_type_id'];
    }
    $usersData = $this->mm->exportLeads($where);
    // file creation
    $file = fopen('php://output', 'w');
    $header = array("name", "father", "mother", "email", "mobile", "city", "state", "country", "intrested_course", "source");
    fputcsv($file, $header);
    foreach ($usersData as $key => $line) {
      fputcsv($file, $line);
    }
    fclose($file);
    exit;
  }
}
