<?php
defined('BASEPATH') or exit('No direct script access allowed');

class CommonLeadFollowupController extends CI_Controller
{

  function __construct()
  {
    parent::__construct();
    $this->load->model('MasterModel', 'mm');
    $this->load->library('pagination');
    $this->load->helper('text');
    $this->load->helper('url');
    $this->load->library('session');
    $this->load->library('csvimport');
    error_reporting(0);
    date_default_timezone_set("Asia/kolkata");
  }

  public function getLeadStatusesByDepartments()
  {
    $id = $_REQUEST['id'];
    $user = $this->mm->getDataById($this->session->userdata('userid'), 'users');
    $userRole = $user->role;
    if ($userRole == 'counsellor') {
      $lastFollowup = $this->mm->get_student_last_followup_by_branch($user->branch_id, $id);
    } else {
      $lastFollowup = $this->mm->get_student_last_followup($id);
    }
    $leadStatuses = $this->mm->getDataByOW('priority', 'ASC', ['department_id' => $_REQUEST['department_id']], 'lead_statuses');
    //echo json_encode($leadStatuses);
    $output = '<option value="">Select</option>';
    foreach ($leadStatuses as $row) {
      $sel = $lastFollowup->lead_status_id == $row->id ? 'Selected' : '';
      $output .= '<option value="' . $row->id . '"' . $sel . '>' . $row->title . '</option>';
    }

    echo $output;
  }
  public function getLeadSubStatus()
  {
    $student_id = $_REQUEST['student_id'];
    $user = $this->mm->getDataById($this->session->userdata('userid'), 'users');
    $userRole = $user->role;
    if ($userRole == 'counsellor') {
      $lastFollowup = $this->mm->get_student_last_followup_by_branch($user->branch_id, $student_id);
    } else {
      $lastFollowup = $this->mm->get_student_last_followup($student_id);
    }
    $leadSubStatuses = $this->mm->getAllData7(['status_id' => $_REQUEST['lead_status_id']], 'lead_sub_statuses');

    $output = '<option value="">Select</option>';
    foreach ($leadSubStatuses as $row) {
      $sel = $lastFollowup->lead_sub_status_id == $row->id ? 'Selected' : '';
      $output .= '<option value="' . $row->id . '"' . $sel . '>' . $row->sub_status . '</option>';
    }

    echo $output;
  }
  public function addLeadFollowup()
  {
    $user = $this->mm->getDataById($this->session->userdata('userid'), 'users');
    // print_r($_POST);die();
    /** UPDATE LEAD STATUS **/
    $sc = 0;
    if ($this->input->post('lead_status') != '') {

      $leadStatusId = $this->input->post('lead_status');
      $leadStatus = $this->mm->getDataById($leadStatusId, 'lead_statuses');

      $leadSubStatusId = $this->input->post('lead_sub_status');
      $leadSubStatus = $this->mm->getDataById($leadSubStatusId, 'lead_sub_statuses');

      $arrr['lead_status_id'] = $leadStatus->id;
      $arrr['lead_sub_status_id'] = $leadSubStatus->id;
      $arrr['lead_follow_up_status_id'] = $this->input->post('lead_follow_status');
      $arrr['call_answered_status'] = $this->input->post('call_answered_status');
      if ($leadSubStatus->move_to != null) {
        $lt = $this->mm->getDataById($leadSubStatus->move_to, 'lead_types');
        $arrr['lead_type'] = $lt->slug;
      }
      if ($leadSubStatus->department_id != null) {
        $arrr['department_id'] = $leadSubStatus->department_id;
      }
      if ($user->role != 'admin') {
        $this->mm->updateDataWhere(['std_id' => $this->input->post('id'), 'clr_id' => $this->session->userdata('userid')], $arrr, 'asigned_leads');
      }

      $arrr['lead_status'] = $leadStatus->title;
      $arrr['lead_sub_status'] = $leadSubStatus->sub_status;
      $arrr['lead_follow_status'] = $this->input->post('lead_follow_status');
      if ($this->input->post('followup_date') != null) {
        $arrr['followup_date'] = $this->input->post('followup_date');
      }
      if ($this->input->post('comment') != '') {
        $arrr['comment_date'] = date('Y-m-d');
      }

      if ($leadSubStatus->status_lead_type_id != null) {
        $arrr['status_lead_type_id'] = $leadSubStatus->status_lead_type_id;
      }
      unset($arrr['lead_follow_up_status_id']);
      $this->mm->updateDataWhere(['id' => $this->input->post('id')], $arrr, 'leads');

      //$msg = 'success';
      $sc = 1;
    }
    /** ADD COMMENT **/
    if ($this->input->post('comment') != '') {
      $comment_arr = array(
        'lead_status_id' => $leadStatusId,
        'lead_sub_status_id' => $leadSubStatus->id,
        'userid' => $this->session->userdata('userid'),
        'std_id' => $this->input->post('id'),
        'comment' => $this->input->post('comment'),
        'type' => $this->input->post('type'),
        'f_status' => $this->input->post('status'),
        'followup_date' => $this->input->post('followup_date'),
        'description' => $this->input->post('description'),
        'call_answered_status' => $this->input->post('call_answered_status'),
        'status' => '1',
        'created_at' => date('Y-m-d H:i:s')
      );
      $this->mm->addData($comment_arr, 'lead_followups');
      $sc = 1;
    }

    echo $sc > 0 ? 'success' : 'failed';
  }
}
