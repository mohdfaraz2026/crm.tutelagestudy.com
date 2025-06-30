<?php
defined('BASEPATH') or exit('No direct script access allowed');

class StaffLeads extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->load->model('MasterModel', 'mm');
    $this->load->model('StaffModel', 'sm');
    $this->load->helper('text');
    $this->load->helper('url');
    $this->load->library('csvimport');
    $this->load->library('session');
    date_default_timezone_set("Asia/kolkata");
    if (!isset($_SESSION['counsellorLoggedIn'])) {
      redirect(base_url('CounsellorLogin/login'));
    }
  }

  public function Departments()
  {
    $data['departments'] = $this->mm->getUserDepartment($this->session->userdata('userid'));
    $this->load->view('counsellor/header', $data);
    $this->load->view('counsellor/staff-departments');
    $this->load->view('counsellor/footer');
  }
  public function leads()
  {
    $clt = $this->uri->segment(4) ?? null;
    $data['lead_types'] = $this->mm->getByWO(['department_id' => $this->uri->segment(3)], 'position', 'ASC', 'lead_department_leadtypes');
    $data['departments'] = $this->mm->getUserDepartment($this->session->userdata('userid'));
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
    $data['staff_id'] = $this->session->userdata('userid');
    $data['staff'] = $this->mm->getDataById($data['staff_id'], 'users');
    $clr_id = null;
    $oc = $data['lead_oc'];
    $ov = $data['lead_ov'];
    $page = is_numeric($data['page_number']) ? ($data['page_number'] - 1) : 0;
    $start_from = $page * $data['limit_per_page'];
    if (isset($_GET['search'])) {
      $key = $_GET['search'];
      //$wd = '((name like "%' . $key . '%" or email like "%' . $key . '%" or mobile like "%' . $key . '%") and lead_type != "trash")';
      $data['rows'] = $this->mm->getStaffLeadsBySearchNew($oc, $ov, $data['limit_per_page'], $start_from, $data['c_department_id'], $key, $data['staff_id']);
      $data['count'] = $this->mm->CountStaffLeadsBySearchNew($data['c_department_id'], $key, $data['staff_id']);
    } else {
      if (isset($_SESSION['ls'])) {
        if (isset($_SESSION['ls']['followup_date'])) {
          $wd['followup_date <='] = $_SESSION['ls']['followup_date'];
        }
        if (isset($_SESSION['ls']['start_date'])) {
          $wd['created_at >='] = $_SESSION['ls']['start_date'];
        }
        if (isset($_SESSION['ls']['end_date'])) {
          $wd['created_at <'] = date('Y-m-d', strtotime($_SESSION['ls']['end_date'] . '+1 day'));
        }
        if (isset($_SESSION['ls']['intr_result'])) {
          $wd['intr_result >='] = $_SESSION['ls']['intr_result'];
        }
        if (isset($_SESSION['ls']['lead_status'])) {
          $wd['lead_status_id'] = $_SESSION['ls']['lead_status'] == 'Fresh' ? null : $_SESSION['ls']['lead_status'];
        }
        if (isset($_SESSION['ls']['lead_sub_status'])) {
          $wd['lead_sub_status_id'] = $_SESSION['ls']['lead_sub_status'] == 'Fresh' ? null : $_SESSION['ls']['lead_sub_status'];
        }


        $sarr4 = $_SESSION['ls'];
        unset($sarr4['start_date']);
        unset($sarr4['end_date']);
        unset($sarr4['asigned']);
        unset($sarr4['intr_result']);
        unset($sarr4['lead_status']);
        unset($sarr4['lead_sub_status']);
        unset($sarr4['followup_date']);
        if (!empty($sarr4)) {
          foreach ($sarr4 as $key => $value) {
            $wd[$key] = $value;
          }
        }
      }
      $wd['department_id'] = $data['c_department_id'];
      $wd['status_lead_type_id'] = $data['c_status_lead_type_id'];
      $data['rows'] = $this->mm->getStaffLeadsByConditionNew($oc, $ov, $data['limit_per_page'], $start_from, $wd, $data['staff_id']);
      $data['count'] = $this->mm->CountStaffLeadsByConditionNew($wd, $data['staff_id']);
    }

    // printArray($data['rows']);
    // die;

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

    $data['baccess'] = $this->mm->getAsignBranchesByUser($this->session->userdata('userid'));

    $this->load->view('counsellor/header', $data);
    $this->load->view('counsellor/staff-leads');
    $this->load->view('counsellor/footer');
  }
  public function getLeadTypeCount()
  {
    $c_department_id = $_POST['c_department_id'];
    $clt = $_POST['clt'];
    $staff_id = $this->session->userdata('userid');

    $whrlt = ['department_id' => $c_department_id];
    $leadtype = $this->mm->getDataByOW('position', 'ASC', $whrlt, 'lead_department_leadtypes');
    if ($clt == null) {
      $clsd = 'btn-success';
    } else {
      $clsd = 'btn-outline-warning';
    }
    $output = '<a href="' . base_url('stafff/leads/' . $c_department_id) . '" data-toggle="tooltip" class="btn btn-sm ' . $clsd . ' "> Default </a>';
    foreach ($leadtype as $row) {
      // if (isset($_GET['search'])) {
      //   $key = $_GET['search'];
      //   $numoflead = $this->mm->CountStaffLeadsBySearch($c_department_id, $key, $staff_id);
      // } else {
      if (isset($_SESSION['ls'])) {
        if (isset($_SESSION['ls']['followup_date'])) {
          $wd['followup_date <='] = $_SESSION['ls']['followup_date'];
        }
        if (isset($_SESSION['ls']['start_date'])) {
          $wd['created_at >='] = $_SESSION['ls']['start_date'];
        }
        if (isset($_SESSION['ls']['end_date'])) {
          $wd['created_at <'] = date('Y-m-d', strtotime($_SESSION['ls']['end_date'] . '+1 day'));
        }
        if (isset($_SESSION['ls']['intr_result'])) {
          $wd['intr_result >='] = $_SESSION['ls']['intr_result'];
        }
        if (isset($_SESSION['ls']['lead_status'])) {
          $wd['lead_status_id'] = $_SESSION['ls']['lead_status'] == 'Fresh' ? null : $_SESSION['ls']['lead_status'];
        }
        if (isset($_SESSION['ls']['lead_sub_status'])) {
          $wd['lead_sub_status_id'] = $_SESSION['ls']['lead_sub_status'] == 'Fresh' ? null : $_SESSION['ls']['lead_sub_status'];
        }


        $sarr4 = $_SESSION['ls'];
        unset($sarr4['start_date']);
        unset($sarr4['end_date']);
        unset($sarr4['asigned']);
        unset($sarr4['intr_result']);
        unset($sarr4['lead_status']);
        unset($sarr4['lead_sub_status']);
        unset($sarr4['followup_date']);
        if (!empty($sarr4)) {
          foreach ($sarr4 as $key => $value) {
            $wd[$key] = $value;
          }
        }
      }
      $wd['department_id'] = $c_department_id;
      $wd['status_lead_type_id'] = $row->id;
      $numoflead = $this->mm->CountStaffLeadsByCondition($wd, $staff_id);
      //}

      if ($clt == $row->id) {
        $cls = 'btn-success';
      } else if ($numoflead == 0) {
        $cls = 'btn-outline-nazia';
      } else {
        $cls = 'btn-outline-warning';
      }

      $output .= '<a href="' . base_url('stafff/leads/' . $c_department_id . '/' . $row->id) . '" data-toggle="tooltip" class="btn btn-sm ' . $cls . ' "> ' . ucwords($row->name) . ' (' . $numoflead . ')' . ' </a>';
    }
    //echo json_encode($leadtype);
    echo $output;
  }
  public function getLeadTypeCount2()
  {
    $c_department_id = $_POST['c_department_id'];

    $staff_id = $this->session->userdata('userid');

    $whrlt = ['department_id' => $c_department_id];
    $leadtype = $this->mm->getDataByOW('order_weight', 'ASC', $whrlt, 'lead_types');
    //$leadtype = $this->mm->getAllData7(['department_id' => $c_department_id], 'lead_types');
    // echo json_encode($whrlt);
    // die;
    $output = '<div class="card"><div class="card-header">
    <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">Leadtype</h5>
    </div>
    <div class="card-body">
    <div style="float:left;margin-right: 1rem!important;" class="mb-3">';
    if ($leadtype != false) {
      foreach ($leadtype as $row) {

        if (isset($_SESSION['ls'])) {
          if (isset($_SESSION['ls']['followup_date'])) {
            $wd['followup_date <='] = $_SESSION['ls']['followup_date'];
          }
          if (isset($_SESSION['ls']['start_date'])) {
            $wd['created_at >='] = $_SESSION['ls']['start_date'];
          }
          if (isset($_SESSION['ls']['end_date'])) {
            $wd['created_at <'] = date('Y-m-d', strtotime($_SESSION['ls']['end_date'] . '+1 day'));
          }
          if (isset($_SESSION['ls']['intr_result'])) {
            $wd['intr_result >='] = $_SESSION['ls']['intr_result'];
          }


          $sarr4 = $_SESSION['ls'];
          unset($sarr4['start_date']);
          unset($sarr4['end_date']);
          unset($sarr4['asigned']);
          unset($sarr4['intr_result']);
          unset($sarr4['followup_date']);
          if (!empty($sarr4)) {
            foreach ($sarr4 as $key => $value) {
              $wd[$key] = $value;
            }
          }
        }
        $wd['lead_type'] = $row->slug;
        $numoflead = $this->mm->CountStaffLeadsByCondition($wd, $staff_id);


        if ($numoflead == 0) {
          $cls = 'btn-outline-nazia';
        } else {
          $cls = 'btn-outline-warning';
        }

        $output .= '<a target="_blank" href="' . base_url('staff/leads/' . $c_department_id . '/' . $row->slug) . '" data-toggle="tooltip" class="btn btn-sm ' . $cls . ' "> ' . ucwords($row->title) . ' (' . $numoflead . ')' . ' </a>';
      }
      $output .= '</div></div></div>';
    } else {
      $output = '<div class="card"><div class="card-body">No Leadtype found.</div></div>';
    }
    //echo json_encode($leadtype);
    echo $output;
  }
  public function getLeadtypeForAsign()
  {
    $c_department_id = $_POST['c_department_id'];

    $whrlt = ['department_id' => $c_department_id];
    $leadtype = $this->mm->getDataByOW('order_weight', 'ASC', $whrlt, 'lead_types');
    $output = '';
    foreach ($leadtype as $row) {
      $output .= '<a onclick="ajaxBulkUpdate(`lead_type`,`' . $row->slug . '`)" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-warning"> ' . ucwords($row->title) . '</a>';
    }
    //echo json_encode($leadtype);
    echo $output;
  }
  public function fetchAllCounsellor()
  {
    $staff_id = $_POST['staff_id'];
    $baccess = $this->mm->getAsignBranchesByUser($staff_id);

    $output = '<hr><h3 class="text-info">Counsellor</h3>';
    foreach ($baccess as $bar) {
      $output .= '<h5>' . $bar->branch_name . '</h5>';

      $cnslr = $this->mm->getAllData7(['status' => 1, 'branch_id' => $bar->id, 'id !=' => $staff_id], 'users');

      foreach ($cnslr as $cnslr) {
        $output .= '<a onclick="asignAndUnAsignLead(`' . $cnslr->id . '`,`counsellor`,`' . $cnslr->email . '`)" href="javascript:void()" id="' . $cnslr->id . '" data-toggle="tooltip" class="btn btn-sm btn-outline-warning"> ' . ucwords($cnslr->name) . '</a>';
      }
      $output .= '<hr>';
    }
    //echo json_encode($leadtype);
    echo $output;
  }
  public function getProgram()
  {
    $staff_id = $_POST['staff_id'];

    $prog = $this->sm->getFilterFieldStaff('intrested_course', $staff_id);

    $output = '<option value="">Select Program</option>';
    foreach ($prog as $row) {
      $output .= '<option value="' . $row->intrested_course . '">' . ucwords($row->intrested_course) . '</option>';
    }
    echo $output;
  }
  public function getNationality()
  {
    $staff_id = $_POST['staff_id'];

    $prog = $this->sm->getFilterFieldStaff('nationality', $staff_id);

    $output = '<option value="">Select Nationality</option>';
    foreach ($prog as $row) {
      $output .= '<option value="' . $row->nationality . '">' . ucwords($row->nationality) . '</option>';
    }
    echo $output;
  }
  public function getState()
  {
    $staff_id = $_POST['staff_id'];

    $prog = $this->sm->getFilterFieldStaff('state', $staff_id);

    $output = '<option value="">Select State</option>';
    foreach ($prog as $row) {
      $output .= '<option value="' . $row->state . '">' . ucwords($row->state) . '</option>';
    }
    echo $output;
  }
  public function getCity()
  {
    $staff_id = $_POST['staff_id'];

    $prog = $this->sm->getFilterFieldStaff('city', $staff_id);

    $output = '<option value="">Select City</option>';
    foreach ($prog as $row) {
      $output .= '<option value="' . $row->city . '">' . ucwords($row->city) . '</option>';
    }
    echo $output;
  }
  public function getNeetQ()
  {
    $staff_id = $_POST['staff_id'];

    $prog = $this->sm->getFilterFieldStaff('neet_qualified', $staff_id);

    $output = '<option value="">Select Neet Qualified</option>';
    foreach ($prog as $row) {
      $output .= '<option value="' . $row->neet_qualified . '">' . ucwords($row->neet_qualified) . '</option>';
    }
    echo $output;
  }
  public function getUniversity()
  {
    $staff_id = $_POST['staff_id'];

    $prog = $this->sm->getFilterFieldStaff('intrested_university', $staff_id);

    $output = '<option value="">Select University</option>';
    foreach ($prog as $row) {
      $output .= '<option value="' . $row->intrested_university . '">' . ucwords($row->intrested_university) . '</option>';
    }
    echo $output;
  }
  public function getSource()
  {
    $staff_id = $_POST['staff_id'];

    $prog = $this->sm->getFilterFieldStaff('event', $staff_id);

    $output = '<option value="">Select Source</option>';
    foreach ($prog as $row) {
      $output .= '<option value="' . $row->event . '">' . ucwords($row->event) . '</option>';
    }
    echo $output;
  }
  public function getLS()
  {
    $staff_id = $_POST['staff_id'];
    $c_department_id = $_POST['c_department_id'];

    $ldsts = $this->mm->getDataByOW('priority', 'ASC', ['department_id' => $c_department_id], 'lead_statuses');

    $output = '<option value="">Select Source</option><option value="Fresh">Fresh</option>';
    foreach ($ldsts as $row) {
      $output .= '<option value="' . $row->title . '">' . ucwords($row->title) . '</option>';
    }
    echo $output;
  }
}
