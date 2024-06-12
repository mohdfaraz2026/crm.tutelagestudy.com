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
  public function updateDepartmentId()
  {
    $leadtypes = $this->mm->getAllData('lead_types');
    // printArray($leadtypes);
    // die;
    $result = 0;
    foreach ($leadtypes as $row) {
      $where = ['lead_type' => $row->slug];
      $arr = ['department_id' => $row->department_id];
      $this->mm->updateDataWhere($where, $arr, 'leads');
      $result++;
    }
    echo $result;
  }
  public function updateDepartmentIdOnSubStatus()
  {
    $leadtypes = $this->mm->getAllData('lead_types');
    // printArray($leadtypes);
    // die;
    $result = 0;
    foreach ($leadtypes as $row) {
      $where = ['move_to' => $row->id];
      $arr = ['department_id' => $row->department_id];
      $this->mm->updateDataWhere($where, $arr, 'lead_sub_statuses');
      $result++;
    }
    echo $result;
  }
  public function updateLeadStatus()
  {
    $ls = $this->mm->getAllData('lead_statuses');
    // printArray($ls);
    // die;
    $result = 0;
    foreach ($ls as $row) {
      $where = ['lead_status' => $row->title];
      $arr = ['lead_status_id' => $row->id];
      $this->mm->updateDataWhere($where, $arr, 'leads');
      $result++;
    }
    echo $result;
  }
  public function updateLeadSubStatus()
  {
    $ls = $this->mm->getAllData('lead_sub_statuses');
    // printArray($ls);
    // die;
    $result = 0;
    foreach ($ls as $row) {
      $where = ['lead_status_id' => $row->status_id, 'lead_sub_status' => $row->sub_status];
      $arr = ['lead_sub_status_id' => $row->id];
      $this->mm->updateDataWhere($where, $arr, 'leads');
      $result++;
    }
    echo $result;
  }
  public function updateLead()
  {
    $ls = $this->mm->getAllData('leads');
    // printArray($ls);
    // die;
    $result = 0;
    foreach ($ls as $row) {
      $where = ['std_id' => $row->id];
      $arr = [
        'lead_status_id' => $row->lead_status_id,
        'lead_sub_status_id' => $row->lead_sub_status_id,
        'lead_follow_up_status_id' => $row->lead_follow_status,
        'call_answered_status' => $row->call_answered_status,
        'department_id' => $row->department_id,
      ];
      $this->mm->updateDataWhere($where, $arr, 'asigned_leads');
      $result++;
    }
    echo $result;
  }
  public function getBlankLead()
  {
    $lead = $this->mm->getAllData7(['lead_type' => ''], 'leads');
    echo count($lead);
    die;
  }
  public function updateAsignleads()
  {
    $user = $this->mm->getAllCF();

    $rows = $this->mm->getAllData7(['lead_sub_status_id !=' => null], 'asigned_leads');

    $result = 0;
    foreach ($rows as $row) {
      $leadSubStatus = $this->mm->getDataById($row->lead_sub_status_id, 'lead_sub_statuses');
      $department_id = $leadSubStatus->department_id ?? 2;
      $status_lead_type_id = $leadSubStatus->status_lead_type_id ?? null;
      $where = ['id' => $row->id];
      $arr = [
        'department_id' => $department_id,
        // 'status_lead_type_id' => $status_lead_type_id,
      ];
      $this->mm->updateDataWhere($where, $arr, 'asigned_leads');
      $result++;
    }
    echo $result;
  }
}
