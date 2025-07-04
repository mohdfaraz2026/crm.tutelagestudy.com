<?php
defined('BASEPATH') or exit('No direct script access allowed');

class AdminLeadExport extends CI_Controller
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
  public function exportAll()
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
  public function exportFilteredLeads()
  {
    // printArray($_POST);
    // die;

    $filename = 'leads_' . date('Ymd_His') . '.csv';
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: application/csv; ");
    // get data
    $where['trash'] = 0;
    $clr_id = null;
    $wd = null;
    $mode = 'Include';
    if (isset($_SESSION['ls'])) {
      // if (isset($_SESSION['ls']['followup_date'])) {
      //   $wd2['followup_date <='] = $_SESSION['ls']['followup_date'];
      // }
      if (isset($_SESSION['ls']['start_date'])) {
        $where['created_at >='] = $_SESSION['ls']['start_date'];
      }
      if (isset($_SESSION['ls']['end_date'])) {
        $where['created_at <'] = date('Y-m-d', strtotime($_SESSION['ls']['end_date'] . '+1 day'));
      }
      if (isset($_SESSION['ls']['followup_date_from'])) {
        $where['followup_date >='] = $_SESSION['ls']['followup_date_from'];
      }
      if (isset($_SESSION['ls']['followup_date_to'])) {
        $where['followup_date <'] = date('Y-m-d', strtotime($_SESSION['ls']['followup_date_to'] . '+1 day'));
      }
      if (isset($_SESSION['ls']['intr_result'])) {
        $where['intr_result >='] = $_SESSION['ls']['intr_result'];
      }
      if (isset($_SESSION['ls']['lead_status_id'])) {
        $where['lead_status_id'] = $_SESSION['ls']['lead_status_id'] == 'Fresh' ? NULL : $_SESSION['ls']['lead_status_id'];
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
    if (isset($_GET['department_id'])) {
      $where['department_id'] = $_GET['department_id'];
    }
    if (isset($_GET['status_lead_type_id'])) {
      $where['status_lead_type_id'] = $_GET['status_lead_type_id'] == 'null' ? NULL : $_GET['status_lead_type_id'];
    }
    $usersData = $this->alm->exportLeadByFilter('created_at', 'desc', $where, $mode, $clr_id, $wd);
    // file creation
    $file = fopen('php://output', 'w');
    $header = array("name", "father", "mother", "email", "mobile", "city", "state", "country", "intrested_course", "source");
    fputcsv($file, $header);
    foreach ($usersData as $key => $line) {
      $row = [
        $line['name'] ?? '',
        $line['father'] ?? '',
        $line['mother'] ?? '',
        $line['email'] ?? '',
        $line['mobile'] ?? '',
        $line['city'] ?? '',
        $line['state'] ?? '',
        $line['country'] ?? '',
        $line['intrested_course'] ?? '',
        $line['source'] ?? '',
      ];
      fputcsv($file, $row);
    }
    fclose($file);
    exit;
  }
}
