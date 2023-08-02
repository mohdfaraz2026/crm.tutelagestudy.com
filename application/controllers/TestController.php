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
  public function getBlankLead()
  {
    $lead = $this->mm->getAllData7(['lead_type' => ''], 'leads');
    echo count($lead);
    die;
  }
}
