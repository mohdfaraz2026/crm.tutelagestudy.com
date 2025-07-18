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
    $lastStatus = $this->mm->getDataById($lastFollowup->lead_status_id, 'lead_statuses');
    if ($lastStatus->department_id != $_REQUEST['department_id']) {
      $output = '<option value="">Select</option><option value="' . $lastStatus->id . '" selected>' . $lastStatus->title . '</option>';
    } else {
      $output = '<option value="">Select</option>';
    }
    //$leadStatuses = $this->mm->getDataByOW('priority', 'ASC', ['id !=' => 0], 'lead_statuses');

    $leadStatuses = $this->mm->getDataByOW('priority', 'ASC', ['department_id' => $_REQUEST['department_id']], 'lead_statuses');

    //$leadStatuses = $this->mm->getDataByOW('priority', 'ASC', ['department_id' => $_REQUEST['department_id'], 'priority >=' => $lastStatus->priority], 'lead_statuses');

    //echo json_encode($leadStatuses);
    //$output = '<option value="">Select</option>';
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
      if ($leadSubStatus->status_lead_type_id != null) {
        $arrr['status_lead_type_id'] = $leadSubStatus->status_lead_type_id;
      }
      if ($user->role != 'admin' && $user->role != 'sub-admin') {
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
        'department_id' => $leadSubStatus->department_id,
        'status_lead_type_id' => $leadSubStatus->status_lead_type_id,
        'status' => '1',
        'created_at' => date('Y-m-d H:i:s')
      );
      $this->mm->addData($comment_arr, 'lead_followups');
      $sc = 1;
    }

    echo $sc > 0 ? 'success' : 'failed';
  }
  public function getLastCallAnsweredStatus()
  {
    if ($this->input->post('std_id')) {
      $std_id = $this->input->post('std_id');
      $wcmnt = ['id' => $std_id];
      $lc = $this->mm->getAllData10($wcmnt, 'leads');
      echo $lc->call_answered_status;
    }
  }
  public function getLeadFollowupStatuses()
  {
    $id = $_REQUEST['id'];
    $lead = $this->mm->getUserDetails3(['id' => $id], 'leads');
    $ls = $lead->lead_follow_status;

    $lfs = $this->mm->getDataByOW('id', 'ASC', ['id !=' => 0], 'lead_followup_statuses');
    $output = '<option value="">Select</option>';
    foreach ($lfs as $row) {
      $sel = $ls == $row->id ? 'Selected' : '';
      $output .= '<option value="' . $row->id . '" ' . $sel . '>' . $row->status . '</option>';
    }
    echo $output;
  }
  public function getUpdatedStatus()
  {
    if ($this->input->post('std_id')) {
      $std_id = $this->input->post('std_id');
      $wcmnt = array('id' => $std_id);
      $lc = $this->mm->getAllData10($wcmnt, 'leads');
      echo $lc->lead_status . ' | ' . $lc->lead_sub_status;
    }
  }
  public function getUpdatedLeadFollowupStatus()
  {
    if ($this->input->post('std_id')) {
      $std_id = $this->input->post('std_id');
      $wcmnt = ['id' => $std_id];
      $lc = $this->mm->getAllData10($wcmnt, 'leads');
      $lfs = $this->mm->getDataById($lc->lead_follow_status, 'lead_followup_statuses');
      echo '<b class="badge badge-warning">' . $lfs->status . '</b>';
    }
  }
  public function getUpdatedFollowupDate()
  {
    if ($this->input->post('std_id')) {
      $std_id = $this->input->post('std_id');
      $wcmnt = ['std_id' => $std_id, 'userid' => $this->session->userdata('userid')];
      $lr = $this->mm->getAllData10($wcmnt, 'lead_followups');

      if ($lr != false) {
        $fupdate = getFormattedDate($lr->followup_date, 'd M , Y');

        $output = '<small style="color:#000" data-toggle="tooltip" title="Next Follow UP Date : ' . $fupdate . '">Next Follow-up - ' . $fupdate . '</small>';
        if ($lr->type != '' || $lr->f_status != '') {
          $output .= '<br>
					<small style="color:#5e09e6" data-toggle="tooltip" title="Type : ' . $lr->type . '">' . $lr->type . '</small>&nbsp;|&nbsp;<small style="color:#04b361" data-toggle="tooltip" title="Status : ' . $lr->f_status . '">' . $lr->f_status . '</small><br>';
        }
        $output .= '<p>' . $lr->description . '</p>';
        echo $output;
      }
    }
  }
  public function getUpdatedComment()
  {
    if ($this->input->post('std_id')) {
      $std_id = $this->input->post('std_id');
      $wcmnt = ['std_id' => $std_id, 'userid' => $this->session->userdata('userid')];
      $lc = $this->mm->getAllData10($wcmnt, 'lead_followups');
      if ($lc != false) {
        $cron = getFormattedDate($lc->created_at, 'd M , Y - h:i A');
        $usrid = $lc->userid;
        $cnsl = $this->mm->getDataById($usrid, 'users');

        $output = '<medium class="fleft">
					<b class="text-danger">' . $cnsl->name . '</b>
				</medium>
				<small class="fright">' . $cron . '</small>
				<br>
				<p>' . $lc->comment . '&nbsp; <small><a onclick="viewAllCommentsList(' . $std_id . ')" href="javascript:void()" data-toggle="modal" data-target="#commentListModel" class="badge badge-danger" title="Comments">View All</a></small></p>';

        echo $output;
      }
    }
  }
  public function getLastComment()
  {
    $std_id = $_REQUEST['std_id'];
    $user = $this->mm->getDataById($this->session->userdata('userid'), 'users');
    $userRole = $user->role;
    if ($userRole == 'counsellor') {
      $lastFollowup = $this->mm->get_student_last_followup_by_branch($user->branch_id, $std_id);
    } else {
      $lastFollowup = $this->mm->get_student_last_followup($std_id);
    }
    echo $lastFollowup->comment;
  }

  public function getLeadSubStatusByStatusForFilter()
  {
    if ($this->input->post('lead_status')) {
      $status_id = $this->input->post('lead_status');
      $leadss = $this->mm->getAllData7(['status_id' => $status_id], 'lead_sub_statuses');
      $output = '<option value="">Select</option>';
      foreach ($leadss as $row) {
        $output .= '<option value="' . $row->id . '">' . $row->sub_status . '</option>';
      }
      echo $output;
    }
  }
}
