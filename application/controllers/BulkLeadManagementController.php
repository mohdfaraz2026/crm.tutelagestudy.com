<?php
defined('BASEPATH') or exit('No direct script access allowed');

class BulkLeadManagementController extends CI_Controller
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
  public function index()
  {
    $data['departments'] = $this->mm->getAllDataByO('position', 'asc', 'lead_departments');
    $data['statuses'] = $this->mm->getAllDataByO('id', 'asc', 'lead_statuses');

    $data['sources'] = $this->mm->getByWOG(['event !=' => ''], 'event', 'ASC', 'leads', 'event');
    $data['states'] = $this->mm->getByWOG(['state !=' => ''], 'state', 'ASC', 'leads', 'state');
    $data['cities'] = $this->mm->getByWOG(['city !=' => ''], 'city', 'ASC', 'leads', 'city');
    $data['programs'] = $this->mm->getByWOG(['intrested_course !=' => ''], 'intrested_course', 'ASC', 'leads', 'intrested_course');
    $this->load->view('admin/header', $data);
    $this->load->view('admin/bulk-lead-management');
    $this->load->view('admin/footer');
  }
  public function getLeadType()
  {
    $department_id = $this->input->post('department_id');
    $data = $this->mm->getByWO(['department_id' => $department_id], 'position', 'ASC', 'lead_department_leadtypes');
    $output = '<option value="">Select</option><option value="default">Default</option>';
    foreach ($data as $row) {
      $output .= '<option value="' . $row->id . '">' . $row->name . '</option>';
    }
    echo $output;
  }
  public function getLeadStatus()
  {
    $department_id = $this->input->post('department_id');
    $data = $this->mm->getByWO(['department_id' => $department_id], 'priority', 'ASC', 'lead_statuses');
    $output = '<option value="">Select</option>';
    foreach ($data as $row) {
      $output .= '<option value="' . $row->id . '">' . $row->title . '</option>';
    }
    echo $output;
  }
  public function getLeadSubStatus()
  {
    $status_id = $this->input->post('status_id');
    $data = $this->mm->getByWO(['status_id' => $status_id], 'id', 'ASC', 'lead_sub_statuses');
    $output = '<option value="">Select</option><option value="Null">Null</option>';
    foreach ($data as $row) {
      $output .= '<option value="' . $row->id . '">' . $row->sub_status . '</option>';
    }
    echo $output;
  }
  public function AsignAllLeadByDate()
  {
    $start_date = $this->input->post('start_date');
    $end_date = $this->input->post('end_date');
    $department_id = $this->input->post('department_id');
    $status_lead_type_id = $this->input->post('status_lead_type_id');
    $event = $this->input->post('event');
    $state = $this->input->post('state');
    $intrested_course = $this->input->post('intrested_course');
    $to = $this->input->post('to');
    $old_lead_status = $this->input->post('old_lead_status');
    $old_lead_sub_status = $this->input->post('old_lead_sub_status');

    if ($department_id != null) {
      $wd['department_id'] = $department_id;
    }
    if ($status_lead_type_id != null) {
      $wd['status_lead_type_id'] = $status_lead_type_id == 'default' ? null : $status_lead_type_id;
    }
    if ($event != null) {
      $wd['event'] = $event;
    }
    if ($state != null) {
      $wd['state'] = $state;
    }
    if ($intrested_course != null) {
      $wd['intrested_course'] = $intrested_course;
    }
    if ($start_date != null) {
      $wd['created_at >='] = $start_date;
    }
    if ($end_date != null) {
      $wd['created_at <'] = date('Y-m-d', strtotime($end_date . '+1 day'));
    }
    if ($old_lead_status != null) {
      $wd['lead_status_id'] = $old_lead_status == 'Null' ? null : $old_lead_status;
    }
    if ($old_lead_sub_status != null) {
      $wd['lead_sub_status_id'] = $old_lead_sub_status == 'Null' ? null : $old_lead_sub_status;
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
            'status' => $row->status ?? 1,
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
    $department_id = $this->input->post('department_id');
    $status_lead_type_id = $this->input->post('status_lead_type_id');
    $event = $this->input->post('event');
    $state = $this->input->post('state');
    $intrested_course = $this->input->post('intrested_course');
    $to = $this->input->post('to');
    $old_lead_status = $this->input->post('old_lead_status');
    $old_lead_sub_status = $this->input->post('old_lead_sub_status');

    if ($department_id != null) {
      $wd['department_id'] = $department_id;
    }
    if ($status_lead_type_id != null) {
      $wd['status_lead_type_id'] = $status_lead_type_id == 'default' ? null : $status_lead_type_id;
    }
    if ($event != null) {
      $wd['event'] = $event;
    }
    if ($state != null) {
      $wd['state'] = $state;
    }
    if ($intrested_course != null) {
      $wd['intrested_course'] = $intrested_course;
    }
    if ($start_date != null) {
      $wd['created_at >='] = $start_date;
    }
    if ($end_date != null) {
      $wd['created_at <'] = date('Y-m-d', strtotime($end_date . '+1 day'));
    }
    if ($old_lead_status != null) {
      $wd['lead_status_id'] = $old_lead_status == 'Null' ? null : $old_lead_status;
    }
    if ($old_lead_sub_status != null) {
      $wd['lead_sub_status_id'] = $old_lead_sub_status == 'Null' ? null : $old_lead_sub_status;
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
  public function setStatusFresh()
  {
    $start_date = $this->input->post('start_date');
    $end_date = $this->input->post('end_date');
    $department_id = $this->input->post('department_id');
    $status_lead_type_id = $this->input->post('status_lead_type_id');
    $event = $this->input->post('event');
    $state = $this->input->post('state');
    $intrested_course = $this->input->post('intrested_course');
    $to = $this->input->post('to');
    $old_lead_status = $this->input->post('old_lead_status');
    $old_lead_sub_status = $this->input->post('old_lead_sub_status');

    if ($department_id != null) {
      $wd['department_id'] = $department_id;
    }
    if ($status_lead_type_id != null) {
      $wd['status_lead_type_id'] = $status_lead_type_id == 'default' ? null : $status_lead_type_id;
    }
    if ($event != null) {
      $wd['event'] = $event;
    }
    if ($state != null) {
      $wd['state'] = $state;
    }
    if ($intrested_course != null) {
      $wd['intrested_course'] = $intrested_course;
    }
    if ($start_date != null) {
      $wd['created_at >='] = $start_date;
    }
    if ($end_date != null) {
      $wd['created_at <'] = date('Y-m-d', strtotime($end_date . '+1 day'));
    }
    if ($old_lead_status != null) {
      $wd['lead_status_id'] = $old_lead_status == 'Null' ? null : $old_lead_status;
    }
    if ($old_lead_sub_status != null) {
      $wd['lead_sub_status_id'] = $old_lead_sub_status == 'Null' ? null : $old_lead_sub_status;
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
      $msg = "$ir out of $tr leads asigned.";
    } else {
      echo $msg = "Failed ! 0 lead found.";
    }
    $afr = $this->mm->updateLeadStatus($wd, $arr, 'leads');
    echo $msg = "$afr out of $tr leads updated.";
  }
  public function deleteLeads()
  {
    $start_date = $this->input->post('start_date');
    $end_date = $this->input->post('end_date');
    $department_id = $this->input->post('department_id');
    $status_lead_type_id = $this->input->post('status_lead_type_id');
    $event = $this->input->post('event');
    $state = $this->input->post('state');
    $intrested_course = $this->input->post('intrested_course');
    $to = $this->input->post('to');
    $old_lead_status = $this->input->post('old_lead_status');
    $old_lead_sub_status = $this->input->post('old_lead_sub_status');

    if ($department_id != null) {
      $wd['department_id'] = $department_id;
    }
    if ($status_lead_type_id != null) {
      $wd['status_lead_type_id'] = $status_lead_type_id == 'default' ? null : $status_lead_type_id;
    }
    if ($event != null) {
      $wd['event'] = $event;
    }
    if ($state != null) {
      $wd['state'] = $state;
    }
    if ($intrested_course != null) {
      $wd['intrested_course'] = $intrested_course;
    }
    if ($start_date != null) {
      $wd['created_at >='] = $start_date;
    }
    if ($end_date != null) {
      $wd['created_at <'] = date('Y-m-d', strtotime($end_date . '+1 day'));
    }
    if ($old_lead_status != null) {
      $wd['lead_status_id'] = $old_lead_status == 'Null' ? null : $old_lead_status;
    }
    if ($old_lead_sub_status != null) {
      $wd['lead_sub_status_id'] = $old_lead_sub_status == 'Null' ? null : $old_lead_sub_status;
    }

    $arr = [
      'trash' => 1,
    ];
    $tr = $this->mm->getCount($wd, 'leads');
    $afr = $this->mm->updateLeadStatus($wd, $arr, 'leads');
    echo $msg = "$afr out of $tr leads deleted.";
  }
  public function moveLeads()
  {
    $start_date = $this->input->post('start_date');
    $end_date = $this->input->post('end_date');
    $department_id = $this->input->post('department_id');
    $status_lead_type_id = $this->input->post('status_lead_type_id');
    $event = $this->input->post('event');
    $state = $this->input->post('state');
    $intrested_course = $this->input->post('intrested_course');
    $m_department_id = $this->input->post('m_department_id');
    $m_status_lead_type_id = $this->input->post('m_status_lead_type_id');
    $old_lead_status = $this->input->post('old_lead_status');
    $old_lead_sub_status = $this->input->post('old_lead_sub_status');

    if ($department_id != null) {
      $wd['department_id'] = $department_id;
    }
    if ($status_lead_type_id != null) {
      $wd['status_lead_type_id'] = $status_lead_type_id == 'default' ? null : $status_lead_type_id;
    }
    if ($event != null) {
      $wd['event'] = $event;
    }
    if ($state != null) {
      $wd['state'] = $state;
    }
    if ($intrested_course != null) {
      $wd['intrested_course'] = $intrested_course;
    }
    if ($start_date != null) {
      $wd['created_at >='] = $start_date;
    }
    if ($end_date != null) {
      $wd['created_at <'] = date('Y-m-d', strtotime($end_date . '+1 day'));
    }
    if ($old_lead_status != null) {
      $wd['lead_status_id'] = $old_lead_status == 'Null' ? null : $old_lead_status;
    }
    if ($old_lead_sub_status != null) {
      $wd['lead_sub_status_id'] = $old_lead_sub_status == 'Null' ? null : $old_lead_sub_status;
    }

    $arr = [
      'department_id' => $m_department_id,
      'status_lead_type_id' => $m_status_lead_type_id,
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
          'department_id' => $m_department_id,
        ];
        $this->mm->updateLeadStatus($wd2, $arr2, 'asigned_leads');
        $ir++;
      }
      $msg = "$ir out of $tr leads asigned.";
    } else {
      echo $msg = "Failed ! 0 lead found.";
    }
    $afr = $this->mm->updateLeadStatus($wd, $arr, 'leads');
    echo $msg = "$afr out of $tr leads moved.";
  }
  public function updateStatus()
  {
    $start_date = $this->input->post('start_date');
    $end_date = $this->input->post('end_date');
    $department_id = $this->input->post('department_id');
    $status_lead_type_id = $this->input->post('status_lead_type_id');
    $event = $this->input->post('event');
    $state = $this->input->post('state');
    $intrested_course = $this->input->post('intrested_course');

    $lead_status_id = $this->input->post('lead_status_id');
    $leadStatus = $this->mm->getDataById($lead_status_id, 'lead_statuses');
    $lead_sub_status_id = $this->input->post('lead_sub_status_id');
    $leadSubStatus = $this->mm->getDataById($lead_sub_status_id, 'lead_sub_statuses');

    $old_lead_status = $this->input->post('old_lead_status');
    $old_lead_sub_status = $this->input->post('old_lead_sub_status');

    if ($department_id != null) {
      $wd['department_id'] = $department_id;
    }
    if ($status_lead_type_id != null) {
      $wd['status_lead_type_id'] = $status_lead_type_id == 'default' ? null : $status_lead_type_id;
    }
    if ($event != null) {
      $wd['event'] = $event;
    }
    if ($state != null) {
      $wd['state'] = $state;
    }
    if ($intrested_course != null) {
      $wd['intrested_course'] = $intrested_course;
    }
    if ($start_date != null) {
      $wd['created_at >='] = $start_date;
    }
    if ($end_date != null) {
      $wd['created_at <'] = date('Y-m-d', strtotime($end_date . '+1 day'));
    }
    if ($old_lead_status != null) {
      $wd['lead_status_id'] = $old_lead_status == 'Null' ? null : $old_lead_status;
    }
    if ($old_lead_sub_status != null) {
      $wd['lead_sub_status_id'] = $old_lead_sub_status == 'Null' ? null : $old_lead_sub_status;
    }

    $arr = [
      'lead_status' => $leadStatus->title,
      'lead_sub_status' => $leadSubStatus->sub_status,
      'lead_status_id' => $leadStatus->id,
      'lead_sub_status_id' => $leadSubStatus->id,
      'department_id' => $leadSubStatus->department_id,
      'status_lead_type_id' => $leadSubStatus->status_lead_type_id,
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
          'department_id' => $leadSubStatus->department_id,
          'status_lead_type_id' => $leadSubStatus->status_lead_type_id,
        ];
        $this->mm->updateLeadStatus($wd2, $arr2, 'asigned_leads');
        $ir++;
      }
      $msg = "$ir out of $tr leads asigned.";
    } else {
      echo $msg = "Failed ! 0 lead found.";
    }
    $afr = $this->mm->updateLeadStatus($wd, $arr, 'leads');
    echo $msg = "$afr out of $tr leads updated.";
  }
}
