<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Common extends CI_Controller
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
  public function todolist()
  {
    $this->load->view('admin/header');
    $this->load->view('admin/todolist');
    $this->load->view('admin/footer');
  }
  public function addNewTodo()
  {
    $title = $this->input->post('title');
    $task = $this->input->post('task');
    $task_date = $this->input->post('task_date');
    $tbl = 'to_do_lists';
    $arr = array(
      'userid' => 'admin',
      'title' => $title,
      'task' => $task,
      'task_date' => $task_date,
      'status' => '0',
      'created_at' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
  }

  public function taskComplete()
  {
    if ($this->input->post('id')) {
      $arr = array(
        'status' => 1,
        'updated_at' => date('Y-m-d H:i:s')
      );
      $this->mm->updateData($arr, $this->input->post('id'), $this->input->post('tbl'));
    }
  }

  public function taskComplete2()
  {
    if ($this->input->post('id')) {
      $arr = array(
        'status' => $this->input->post('val'),
        'updated_at' => date('Y-m-d H:i:s')
      );
      echo $this->mm->updateData($arr, $this->input->post('id'), $this->input->post('tbl'));
    }
  }

  public function changeTab()
  {
    if ($this->input->post('tab')) {
      $_SESSION['todo_tab'] = $this->input->post('tab');
    }
  }
  public function DeleteAjax()
  {
    if ($this->input->post('id')) {
      echo $this->mm->deleteData($this->input->post('id'), $this->input->post('tbl'));
    }
  }

  public function addEmpTask()
  {
    $empid = $this->input->post('empid');
    $task = $this->input->post('task');
    $title = $this->input->post('title');
    $task_date = $this->input->post('task_date');
    $tbl = 'to_do_lists';
    $arr = array(
      'asign_by' => $this->session->userdata('loginid'),
      'empid' => $empid,
      'task' => $task,
      'title' => $title,
      'task_date' => $task_date,
      'status' => '0',
      'created_at' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Task addded.');
  }
  public function OnOff()
  {
    if ($this->input->post('id')) {
      $arr = array($this->input->post('col') => $this->input->post('val'));
      echo $this->mm->updateData($arr, $this->input->post('id'), $this->input->post('tbl'));
    }
  }
  public function eventCount()
  {
    if (isset($_SESSION['adminLoggedIn'])) {
      $userid = 'admin';
    } else {
      $userid = $this->session->userdata('loginid');
    }
    $whr['start_event >='] = $this->input->post('start_event');
    $whr['end_event <='] = $this->input->post('end_event');
    $whr['userid'] = $userid;
    echo $this->mm->getCount($whr, $this->input->post('tbl'));
  }
  public function eventGet()
  {
    if (isset($_SESSION['adminLoggedIn'])) {
      $userid = 'admin';
    } else {
      $userid = $this->session->userdata('loginid');
    }
    $whr['start_event >='] = $this->input->post('start_event');
    $whr['end_event <='] = $this->input->post('end_event');
    $whr['userid'] = $userid;
    $oc = 'start_event';
    $ov = 'ASC';
    $result = $this->mm->getAllDataBywhereOrder($whr, $oc, $ov, $this->input->post('tbl'));
    if ($result) {
      foreach ($result as $row) {
        if (date('H:i:s', strtotime($row->start_event)) == '00:00:00') {
          $tm = '';
        } else {
          $tm = date('h:i A', strtotime($row->start_event));
        }
        if (date('H:i:s', strtotime($row->start_event)) <= date('H:i:s')) {
          $clr = 'text-danger';
        } else {
          $clr = 'text-muted';
        }
        echo $output = '<li class="timeline-item"><span class="float-right ' . $clr . ' text-sm">' . $tm . '</span><p class="' . $clr . '">' . $row->title . '</p></li>';
      }
    }
  }
  public function addMessage()
  {
    $sender = $this->input->post('sender');
    $message = encrption($this->input->post('message'));
    $receiver = $this->input->post('receiver');
    $tbl = 'chat_messages';
    $arr = array(
      'sender' => $sender,
      'receiver' => $receiver,
      'msg' => $message,
      'senddate' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
  }
  public function fetchUserLIstinChat()
  {
    $me = $this->input->post('me');
    $waa = array('id !=' => 0,);
    $alluser = $this->mm->getAllData('users');
    //printArray($alluser);
    //$alluser = $this->mm->getAllDataBywhereOrder($waa, 'senddate', 'DESC', 'users');
    //$alldata[] = '';
    foreach ($alluser as $userd) {
      $where = '(sender="' . $me . '" AND receiver = "' . $userd->id . '") or (sender="' . $userd->id . '" AND receiver = "' . $me . '")';
      $ifUsersChatExist = $this->mm->getCount($where, 'chat_messages');
      $where2 = '(sender="' . $userd->id . '" AND receiver = "' . $me . '" AND status = "0")';
      $newmsg = $this->mm->getCount($where2, 'chat_messages');
      $whr3 = '(sender="' . $me . '" AND receiver = "' . $userd->id . '") or (sender="' . $userd->id . '" AND receiver = "' . $me . '")';
      $lastmsg = $this->mm->getRow($whr3, 'id', 'DESC', 'chat_messages');
      if ($ifUsersChatExist > 0) {
        $newarr = [
          'id' => $userd->id,
          'name' => $userd->nick_name,
          'role' => $userd->role,
          'newmsg' => $newmsg,
          'lastmsg' => decrption($lastmsg->msg),
          'senddate' => $lastmsg->senddate,
          'readdate' => $lastmsg->readdate,
          'status' => $lastmsg->status,
          'notif' => $lastmsg->notif,
        ];
        $alldata[] = $newarr;
      }
    }
    //printArray($alldata);
    $keys = array_column($alldata, 'senddate');
    array_multisort($keys, SORT_DESC, $alldata);
    //printArray($alldata);
    $alldata = json_decode(json_encode($alldata));
    //printArray($alldata);
    if (!empty($alldata)) {
      foreach ($alldata as $chatd) {
        $lms = strlen($chatd->lastmsg) >= 30 ? substr($chatd->lastmsg, 0, 30) . '...' : $chatd->lastmsg;
        $output = '<div class="list-group" style="font-weight:bold;color:#fff!important"><a href="javascript:void()" class="list-group-item" onclick="setChatId(' . $chatd->id . ')" ><div class="row no-gutters align-items-center"><div class="col-12"><div class="text-dark">' . ucwords($chatd->name);
        if ($chatd->newmsg > 0) {
          $output .= '<span class="badge badge-success float-right">' . $chatd->newmsg . '</span>';
        }
        echo $output .= '</div><div class="text-dark"><small>' . $lms . '</small><small><span class="text-muted float-right">' . lastMsgDate($chatd->senddate) . '</span></small></div></div></div></a></div>';
      }
    } else {
      $output = 'No data found.';
    }
  }
  public function clearAllChat()
  {
    $sender = $this->input->post('sender');
    $receiver = $this->input->post('receiver');
    $where = ['sender' => $sender, 'receiver' => $receiver];
    $this->mm->deleteByWhere($where, 'chat_messages');
    $where = ['sender' => $receiver, 'receiver' => $sender];
    $this->mm->deleteByWhere($where, 'chat_messages');
  }
  public function fetchChat()
  {
    $sender = $this->input->post('sender');
    $receiver = $this->input->post('receiver');
    $tbl = 'chat_messages';
    $where = '(sender="' . $sender . '" AND receiver = "' . $receiver . '") or (sender="' . $receiver . '" AND receiver = "' . $sender . '")';
    $result = $this->mm->getAllDataBywhereOrder($where, 'id', 'desc', $tbl);
    if ($result) {
      //$output = '';
      foreach ($result as $row) {
        $msg = decrption($row->msg);
        // $words = explode(" ", $student->name);
        // $acronym = "";
        // foreach ($words as $w) {
        //  	$acronym .= $w[0];
        // }
        // echo $acronym;

        $d = date("Y-m-d", strtotime($row->senddate));
        $today = date("Y-m-d");
        if ($d == $today) {
          $pd = date("h:i A", strtotime($row->senddate));
        } else {
          $pd = date("d/m/Y h:i A", strtotime($row->senddate));
        }


        if ($row->sender == $sender) {
          $box = 'adminBox';
        } else {
          $box = 'userBox';
        }
        if ($row->sender == $sender) {
          $bc = '';
        } else {
          $bc = '';
        }
        $output = '<div class="media">';
        $output .= '<div class="media-body"></center><div class="box sb1 border p-1 mt-1 ' . $box . '"><p class="msg-para">' . $msg . '<span><small class="text-mute float-right" title="time " data-toggle="tooltip">' . $pd . '</small></span>';
        if ($box == 'adminBox') {
          if ($row->status == 0) {
            $output .= '<br><span><small class="float-right"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check align-middle mr-2"><polyline points="20 6 9 17 4 12"></polyline></svg></small></span>';
          }
          if ($row->status == 1) {
            $output .= '<br><span><small class="float-right"><svg class="svg-inline--fa fa-check-double fa-w-16 align-middle mr-2 fa-fw" aria-hidden="true" data-prefix="fas" data-icon="check-double" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M504.5 171.95l-36.2-36.41c-10-10.05-26.21-10.05-36.2 0L192 377.02 79.9 264.28c-10-10.06-26.21-10.06-36.2 0L7.5 300.69c-10 10.05-10 26.36 0 36.41l166.4 167.36c10 10.06 26.21 10.06 36.2 0l294.4-296.09c10-10.06 10-26.36 0-36.42zM166.57 282.71c6.84 7.02 18.18 7.02 25.21.18L403.85 72.62c7.02-6.84 7.02-18.18.18-25.21L362.08 5.29c-6.84-7.02-18.18-7.02-25.21-.18L179.71 161.19l-68.23-68.77c-6.84-7.02-18.18-7.02-25.2-.18l-42.13 41.77c-7.02 6.84-7.02 18.18-.18 25.2l122.6 123.5z"></path></svg></small></span>';
          }
        }
        $output .= '</p></div><a onclick="deleteAjax(id)" style="float:right;" data-toggle="tooltip" title="Delete"><i class="align-middle" data-feather="trash-2"></i></a></div>';
        echo $output .= '</div>';
      }
    }
  }
  public function fetchChatDetail()
  {
    $_SESSION['youid'] = $you = $this->input->post('you');
    $tbl = 'users';
    $row = $this->mm->getAllData3('id', $you, $tbl);
    $name = $row->name;
    $role = $row->role;
    echo $name . ' ( ' . $role . ' ) ';
  }
  public function fetchLastMsg()
  {
    $me = $this->input->post('me');
    $tbl = 'chat_messages';
    $where = array(
      'receiver' => $me,
      'status' => 0,
      'notif' => 0
    );
    $result = $this->mm->getRow($where, 'id', 'DESC', $tbl);
    if ($result) {
      echo $output = $result->sender . ' - ' . $result->msg;
    }
  }
  public function msgSeen()
  {
    $otherguy = $this->input->post('otherguy');
    $me = $this->input->post('me');
    $tbl = 'chat_messages';
    $whre = array(
      'sender' => $otherguy,
      'receiver' => $me,
      'status' => 0
    );
    $arr = array(
      'status' => 1,
      'readdate' => date('Y-m-d H:i:s')
    );
    $this->mm->updateDataWhere($whre, $arr, $tbl);
  }
  public function clearNotif()
  {
    $me = $this->input->post('me');
    $tbl = 'chat_messages';
    $whre = array(
      'receiver' => $me
    );
    $arr = array(
      'notif' => 1
    );
    $this->mm->updateDataWhere($whre, $arr, $tbl);
  }
  public function checkNewMsg()
  {
    $me = $this->input->post('me');
    $tbl = 'chat_messages';
    $whre = array(
      'receiver' => $me,
      'status' => 0,
      'notif' => 0
    );
    echo $this->mm->getCount($whre, $tbl);
  }
  public function setSession()
  {
    if ($this->input->post('sv')) {
      $_SESSION[$this->input->post('sn')] = $this->input->post('sv');
    }
  }
  public function Clear()
  {
    unset($_SESSION['ls'][$this->uri->segment(3)]);
    redirect(base_url() . $this->uri->segment(5) . '/StudentLeads/' . $this->uri->segment(4));
  }
  public function ClearAll()
  {
    unset($_SESSION['ls']);
    redirect(base_url() . $this->uri->segment(4) . '/StudentLeads/' . $this->uri->segment(3));
  }
  public function setFilters()
  {
    $ff = $_POST;
    array_shift($ff);
    foreach ($ff as $key => $value) {
      if ($value !== '') {
        $_SESSION['ls'][$key] = $value;
      }
    }
    redirect(base_url($this->input->post('retpath')));
  }
  public function SearchByKey()
  {
    redirect(base_url($this->input->post('retpath') . '?key=' . $this->input->post('keyword')));
  }
  public function viewTodayFup()
  {
    $_SESSION['ls']['followup_date'] = date("Y-m-d");
  }
  public function flagList()
  {
    if ($this->input->post('std_id')) {
      echo $this->mm->flagList($this->input->post('std_id'));
    }
  }
  public function viewAllFollowUp()
  {
    if ($this->input->post('std_id')) {
      $std_id = $this->input->post('std_id');
      $wcmnt = array('std_id' => $std_id);
      $oc = 'userid';
      $ov = 'ASC';
      $gbycmnt = 'userid';
      $allCommenor = $this->mm->getDataByGroupOrder($wcmnt, $oc, $ov, 'tbl_followup', $gbycmnt);
      $output = '';
      foreach ($allCommenor as $allCommenor) {
        $usrid = $allCommenor->userid;
        $cnsl = $this->mm->getDataById($usrid, 'users');

        $output .= '<div class="card flex-fill w-100"><div class="card-header"><h5 class="card-title mb-0">' . $cnsl->name . '</h5></div><div class="card-body"><ul class="timeline">';

        $wl = array(
          'std_id' => $std_id,
          'userid' => $allCommenor->userid
        );
        $tbl = 'tbl_followup';
        $sl = $this->mm->getDataByOW('id', 'desc', $wl, $tbl);
        foreach ($sl as $sl) {
          $fld = getFormattedDate($sl->followup_date, 'd M , Y');
          $output .= '<li class="timeline-item"><strong>' . $fld . '</strong><br><small style="color:#5e09e6" data-toggle="tooltip" title="Type : ' . $sl->type . '">' . $sl->type . '</small>&nbsp;|&nbsp;<small style="color:#04b361" data-toggle="tooltip" title="Status : ' . $sl->f_status . '">' . $sl->f_status . '</small><br><p>' . $sl->description . '</p></li>';
        }
        $output .= '</ul></div></div>';
      }
      echo $output;
    }
  }
  public function fetchLastFollowupXX()
  {
    if ($this->input->post('std_id')) {
      $std_id = $this->input->post('std_id');

      $wcmnt = array('std_id' => $std_id);

      $lr = $this->mm->getAllData10($wcmnt, 'tbl_followup');
      if ($lr != false) {
        $usrid = $lr->userid;
        $cnsl = $this->mm->getDataById($usrid, 'users');
        $cron = getFormattedDate($lr->created_at, 'd M , Y - h:i A');
        $fupdate = getFormattedDate($lr->followup_date, 'd M , Y');

        $output = '<small style="color:#000" data-toggle="tooltip" title="Next Follow UP Date : ' . $fupdate . '">Next Follow-up - ' . $fupdate . '</small>';
        if ($lr->type != '' || $lr->f_status != '') {
          $output .= '<br>
					<small style="color:#5e09e6" data-toggle="tooltip" title="Type : ' . $lr->type . '">' . $lr->type . '</small>&nbsp;|&nbsp;<small style="color:#04b361" data-toggle="tooltip" title="Status : ' . $lr->f_status . '">' . $lr->f_status . '</small><br>';
        }
        $output .= '<p>' . $lr->description . ' &nbsp; <small>
				<a onclick="viewAllFollowUp(' . $std_id . ')" href="javascript:void()" data-toggle="modal" data-target="#followupListModel" class="badge badge-danger" title="Comments">View All</a>
			</small></p>';
        echo $output;
      }
    }
  }
  public function fetchLastFollowup()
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
  public function fetchLastCommentX()
  {
    if ($this->input->post('std_id')) {
      $std_id = $this->input->post('std_id');
      $wcmnt = array('std_id' => $std_id);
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
  public function fetchLastComment()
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
    if ($this->input->post('std_id')) {
      $std_id = $this->input->post('std_id');
      $wcmnt = ['std_id' => $std_id];
      $lc = $this->mm->getAllData10($wcmnt, 'lead_followups');
      if ($lc != false) {
        echo $lc->comment;
      }
    }
  }


  public function fetchLastReminder()
  {
    if ($this->input->post('std_id')) {
      $std_id = $this->input->post('std_id');
      $wcmnt = array('std_id' => $std_id);
      $lc = $this->mm->getAllData10($wcmnt, 'tbl_reminder');
      if ($lc != false) {
        $cron = getFormattedDate($lc->created_at, 'd M , Y - h:i A');
        $usrid = $lc->userid;
        $cnsl = $this->mm->getDataById($usrid, 'users');

        $output = '<small>
					<b class="text-danger">' . $cnsl->name . '</b>
				</small>
				<br>
				<small>' . $cron . '</small>
				<br>
				<p style="width:200px">' . $lc->comment . '</p>';

        echo $output;
      }
    }
  }
  public function viewAllCommentsList()
  {
    if ($this->input->post('std_id')) {
      $std_id = $this->input->post('std_id');
      $wcmnt = array('std_id' => $std_id);
      $oc = 'userid';
      $ov = 'ASC';
      $gbycmnt = 'userid';
      $allCommenor = $this->mm->getDataByGroupOrder($wcmnt, $oc, $ov, 'lead_followups', $gbycmnt);
      $output = '';
      foreach ($allCommenor as $allCommenor) {
        $usrid = $allCommenor->userid;
        $cnsl = $this->mm->getDataById($usrid, 'users');

        $output .= '<div class="card flex-fill w-100"><div class="card-header"><h5 class="card-title mb-0">' . $cnsl->name . '</h5></div><div class="card-body"><ul class="timeline">';

        $wl = array(
          'std_id' => $std_id,
          'userid' => $allCommenor->userid
        );
        $tbl = 'lead_followups';
        $sl = $this->mm->getDataByOW('id', 'desc', $wl, $tbl);
        foreach ($sl as $sl) {
          $fld = getFormattedDate($sl->created_at, 'd M , Y - h:i A');
          $output .= '<li class="timeline-item"><strong>' . $fld . '</strong><p>' . $sl->comment . '</p></li>';
        }
        $output .= '</ul></div></div>';
      }
      echo $output;
    }
  }
  public function viewAllCommentsListAdmin()
  {
    $std_id = $this->input->post('std_id');

    $rows = $this->mm->getAdminStdFollowuplist($std_id);
    // printArray($rows);
    // die;
    $output = '<div class="card flex-fill w-100"><div class="card-body"><ul class="timeline">';

    if (count($rows) > 0) {
      foreach ($rows as $row) {
        $fld = getFormattedDate($row->created_at, 'd M , Y - h:i A');

        $output .= '<li class="timeline-item"><strong>' . $row->user_name . '</strong><strong class="text-primary" style="float:right">' . $fld . '</strong></li>';
        if (!empty($row->c_lead_status)) {
          $output .= '<li class=""><strong class="btn btn-sm btn-info">' . $row->c_lead_status . '</strong>';
        }
        if (!empty($row->c_sub_status)) {
          $output .= '&nbsp; <strong class="btn btn-sm btn-primary">' . $row->c_sub_status . '</strong></li>';
        }
        if (!empty($row->followup_date)) {
          $nfd = getFormattedDate($row->followup_date, 'd M , Y');
          $output .= '<li class="">Next Follow-up : <strong class="text-danger">' . $nfd . '</strong></li>';
        }
        $output .= '<li class=""><p>' . $row->comment . '</p></li>';
      }
    } else {
      $output .= 'No Data Found';
    }
    $output .= '</ul></div></div>';

    echo $output;
  }
  public function viewFlag()
  {
    $_SESSION['ls'][$this->input->post('flag_field')] = 1;
  }
  public function clearFlag()
  {
    $this->mm->updateDataWhere(array('id' => $this->input->post('std_id')), array('flag_send' => 0, 'flag_rcv' => 0), 'leads');
    $this->session->set_flashdata('smsg', 'Flag Clear.');
  }
  public function updateField()
  {
    //if ($this->input->post('val')) {
    $arr = array($this->input->post('col') => $this->input->post('val'));
    echo $this->mm->updateData($arr, $this->input->post('id'), $this->input->post('tbl'));
    //}
  }
  public function updateCourse()
  {
    if ($this->input->post('course')) {
      $arr = array('intrested_course' => $this->input->post('course'));
      echo $this->mm->updateData($arr, $this->input->post('id'), 'leads');
    }
  }
  public function AddCommentAjax()
  {
    //print_r($_POST);die();
    $tbl = 'lead_followups';
    $arr = array(
      'userid' => $this->session->userdata('userid'),
      'std_id' => $this->input->post('id'),
      'followup' => $this->input->post('followup'),
      'comment' => $this->input->post('comment'),
      'status' => '0',
      'created_at' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->mm->updateDataWhere(array('id' => $this->input->post('id')), array('comment_date' => date('Y-m-d')), 'leads');
    $this->session->set_flashdata('smsg', 'Comment added Sucessfully.');
    //redirect(base_url($this->input->post('retpath')));
  }
  public function AddComment()
  {
    //print_r($_POST);die();
    $tbl = 'lead_followups';
    $arr = array(
      'userid' => $this->session->userdata('userid'),
      'std_id' => $this->input->post('id'),
      'followup' => $this->input->post('followup'),
      'comment' => $this->input->post('comment'),
      'status' => '0',
      'created_at' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->mm->updateDataWhere(array('id' => $this->input->post('id')), array('comment_date' => date('Y-m-d')), 'leads');
    $this->session->set_flashdata('smsg', 'Comment added Sucessfully.');
    redirect(base_url($this->input->post('retpath')));
  }
  public function ajaxAddBulkComment()
  {
    //print_r($_POST);die();
    $tbl = 'lead_followups';
    $id = $this->input->post('ids');
    $followup = $this->input->post('followup');
    $comment = $this->input->post('comment');
    for ($count = 0; $count < count($id); $count++) {
      $arr = array(
        'userid' => $this->session->userdata('userid'),
        'std_id' => $id[$count],
        'followup' => $followup,
        'comment' => $comment,
        'status' => '0',
        'created_at' => date('Y-m-d H:i:s')
      );
      $this->mm->addData($arr, $tbl);
      $this->mm->updateDataWhere(array('id' => $id[$count]), array('comment_date' => date('Y-m-d')), 'leads');
    }
    $this->session->set_flashdata('smsg', 'Comment added to all leads Sucessfully.');
  }
  public function AddFlag()
  {
    //print_r($_POST);die();
    $user = $this->mm->getDataById($this->session->userdata('userid'), 'users');
    if ($user->role == 'admin') {
      $flag_send = 1;
      $flag_rcv = 0;
    }
    if ($user->role == 'counsellor') {
      $flag_send = 0;
      $flag_rcv = 1;
    }
    $tbl = 'tbl_flagmsg';
    $arr = array(
      'userid' => $this->session->userdata('userid'),
      'std_id' => $this->input->post('id'),
      'comment' => $this->input->post('comment'),
      'status' => '0',
      'created_at' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->mm->updateDataWhere(array('id' => $this->input->post('id')), array('flag_send' => $flag_send, 'flag_rcv' => $flag_rcv,), 'leads');
    $this->session->set_flashdata('smsg', 'Flag added.');
    redirect(base_url($this->input->post('retpath')));
  }
  public function AddFollowUpAjax()
  {
    //print_r($_POST);die();
    $tbl = 'tbl_followup';
    $arr = array(
      'userid' => $this->session->userdata('userid'),
      'std_id' => $this->input->post('std_id'),
      'type' => $this->input->post('type'),
      'f_status' => $this->input->post('status'),
      'followup_date' => $this->input->post('followup_date'),
      'description' => $this->input->post('description'),
      'status' => '0',
      'created_at' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->mm->updateDataWhere(array('id' => $this->input->post('std_id')), array('followup_date' => $this->input->post('followup_date')), 'leads');
    $this->session->set_flashdata('smsg', 'Follow added Sucessfully.');
    //redirect(base_url($this->input->post('retpath')));
  }
  public function AddFollowUp()
  {
    //print_r($_POST);die();
    $tbl = 'tbl_followup';
    $arr = array(
      'userid' => $this->session->userdata('userid'),
      'std_id' => $this->input->post('std_id'),
      'type' => $this->input->post('type'),
      'f_status' => $this->input->post('status'),
      'followup_date' => $this->input->post('followup_date'),
      'description' => $this->input->post('description'),
      'status' => '0',
      'created_at' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->mm->updateDataWhere(array('id' => $this->input->post('std_id')), array('followup_date' => $this->input->post('followup_date')), 'leads');
    $this->session->set_flashdata('smsg', 'Follow added Sucessfully.');
    redirect(base_url($this->input->post('retpath')));
  }
  public function ajaxAddBulkFollowup()
  {
    //print_r($_POST);die();
    $tbl = 'tbl_followup';
    $id = $this->input->post('ids');
    $type = $this->input->post('type');
    $status = $this->input->post('status');
    $followup_date = $this->input->post('followup_date');
    $description = $this->input->post('description');
    for ($count = 0; $count < count($id); $count++) {
      $arr = array(
        'userid' => $this->session->userdata('userid'),
        'std_id' => $id[$count],
        'type' => $type,
        'f_status' => $status,
        'followup_date' => $followup_date,
        'description' => $description,
        'status' => '0',
        'created_at' => date('Y-m-d H:i:s')
      );
      $this->mm->addData($arr, $tbl);
      $this->mm->updateDataWhere(array('id' => $id[$count]), array('followup_date' => $followup_date), 'leads');
    }
    $this->session->set_flashdata('smsg', 'Follow added Sucessfully.');
  }
  public function AddReminderAjax()
  {
    //print_r($_POST);die();
    $tbl = 'tbl_reminder';
    $arr = array(
      'userid' => $this->session->userdata('userid'),
      'std_id' => $this->input->post('id'),
      'followup' => $this->input->post('followup'),
      'comment' => $this->input->post('comment'),
      'status' => '0',
      'created_at' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->mm->updateDataWhere(array('id' => $this->input->post('id')), array('reminder_date' => $this->input->post('followup')), 'leads');
    $this->session->set_flashdata('smsg', 'Reminder set Sucessfully.');
    //redirect(base_url($this->input->post('retpath')));
  }
  public function AddReminder()
  {
    //print_r($_POST);die();
    $tbl = 'tbl_reminder';
    $arr = array(
      'userid' => $this->session->userdata('userid'),
      'std_id' => $this->input->post('id'),
      'followup' => $this->input->post('followup'),
      'comment' => $this->input->post('comment'),
      'status' => '0',
      'created_at' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->mm->updateDataWhere(array('id' => $this->input->post('id')), array('reminder_date' => $this->input->post('followup')), 'leads');
    $this->session->set_flashdata('smsg', 'Reminder set Sucessfully.');
    redirect(base_url($this->input->post('retpath')));
  }
  public function advanceSearch()
  {
    $_SESSION['af'] = $this->input->post('af');
  }
  public function updUserTab()
  {
    if ($this->input->post('val')) {
      $_SESSION['emp_page_tab'] = $this->input->post('val');
    }
  }
  public function updateStdInfo()
  {
    $tbl = 'leads';
    $arr = array();
    foreach ($_POST as $key => $value) {
      $arr[$key] = $value;
    }
    $done = $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    if ($done) {
      $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    }
  }
  public function updateStdEdInfo()
  {
    $tbl = 'leads';
    $arr = array();
    foreach ($_POST as $key => $value) {
      $arr[$key] = $value;
    }
    $done = $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    if ($done) {
      $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    }
  }

  public function DeleteDocument()
  {
    $tbl = 'student_documents';
    $id = $this->input->post('id');
    $img = $this->input->post('img');
    $path = 'assets/uploadFiles/document/';
    $res = $this->mm->deleteStdDoc($id, $img, $tbl, $path);
  }
  public function updatephoto()
  {
    $tbl = 'leads';
    if ($_FILES["files"]["name"] != '') {
      $fname = "IMG_" . date("Ymd_His");
      $ext = $file_ext = pathinfo($_FILES["files"]["name"], PATHINFO_EXTENSION);
      $config1['upload_path'] = './assets/uploadFiles/document/';
      $config1['allowed_types'] = 'gif|jpg|png|jpeg|pdf';
      $config1['file_name'] = $fname . '.' . $ext;
      $this->load->library('upload', $config1);
      if ($this->upload->do_upload('files')) {
        $data1 = array('upload_data' => $this->upload->data());
        $arr['imgpath'] = base_url('assets/uploadFiles/document/') . $data1['upload_data']['file_name'];
        $arr['imgname'] = $data1['upload_data']['file_name'];
      } else {
        $this->session->set_flashdata('emsg', 'Corrupt file.');
        redirect(base_url() . 'Admin/User/' . $this->uri->segment(3));
      }
    }
    $this->mm->updateData($arr, $this->uri->segment(3), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url() . $this->uri->segment(4) . '/User/' . $this->uri->segment(3));
  }
  public function uploadDocument()
  {
    //print_r($_POST);print_r($_FILES);die();
    $tbl = 'student_documents';
    $arr = array(
      'std_id' => $this->input->post('id'),
      'doc_name' => $this->input->post('doc_name'),
      'upload_by' => $this->session->userdata('userid'),
      'status' => '1',
      'created_at' => date('Y-m-d H:i:s')
    );
    if ($_FILES["files"]["name"] != '') {
      $fname = str_replace(' ', '-', $this->input->post('doc_name')) . "_" . date("Ymd_His");
      $ext = $file_ext = pathinfo($_FILES["files"]["name"], PATHINFO_EXTENSION);
      $config1['upload_path'] = './assets/uploadFiles/document/';
      $config1['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx';
      $config1['file_name'] = $fname . '.' . $ext;
      $this->load->library('upload', $config1);
      if ($this->upload->do_upload('files')) {
        $data1 = array('upload_data' => $this->upload->data());
        $arr['imgpath'] = base_url('assets/uploadFiles/document/') . $data1['upload_data']['file_name'];
        $arr['imgname'] = $data1['upload_data']['file_name'];
      } else {
        $this->session->set_flashdata('emsg', 'Corrupt file.');
        redirect(base_url($this->input->post('retpath')));
      }
    }
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url($this->input->post('retpath')));
  }
  public function addCourseToUser()
  {
    $stdid = $this->input->post('stdid');
    $prog_id = $this->input->post('prog_id');
    $tbl = 'tbl_shortlist';
    $arr = array(
      'website' => $this->input->post('website'),
      'stdid' => $stdid,
      'prog_id' => $prog_id,
      'status' => 1,
      'created_at' => date('Y-m-d H:i:s')
    );
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Courses added Sucessfully.');
    redirect(base_url($this->input->post('retpath')));
  }
  public function fetchTemplate()
  {
    if ($this->input->post('id')) {
      echo $this->mm->fetchTemplate($this->input->post('id'));
    }
  }
  public function fetchSign()
  {
    if ($this->input->post('signid')) {
      echo $this->mm->fetchSign($this->input->post('signid'));
    }
  }
  public function crypto_rand_secure($min, $max)
  {
    $range = $max - $min;
    if ($range < 1) return $min; // not so random...
    $log = ceil(log($range, 2));
    $bytes = (int) ($log / 8) + 1; // length in bytes
    $bits = (int) $log + 1; // length in bits
    $filter = (int) (1 << $bits) - 1; // set all lower bits to 1
    do {
      $rnd = hexdec(bin2hex(openssl_random_pseudo_bytes($bytes)));
      $rnd = $rnd & $filter; // discard irrelevant bits
    } while ($rnd > $range);
    return $min + $rnd;
  }
  public function getToken($length)
  {
    $token = "";
    $codeAlphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    $codeAlphabet .= "abcdefghijklmnopqrstuvwxyz";
    $codeAlphabet .= "0123456789";
    $max = strlen($codeAlphabet); // edited

    for ($i = 0; $i < $length; $i++) {
      $token .= $codeAlphabet[$this->crypto_rand_secure(0, $max - 1)];
    }

    return $token;
  }
  public function  sendMail()
  {
    //echo "<pre>";print_r($_POST);echo "</pre>";echo "<br>";
    //echo "<pre>";print_r($_FILES);echo "</pre>";die();
    $cc = $this->input->post('cc');
    $token = $this->getToken(30);
    $tbl = 'student_mail_histories';
    $sndr = explode('|', $this->input->post('senderemail'));
    $sender_name = $sndr[0];
    $sender_email = $sndr[1];
    // $smtp_host = $sndr[2];
    // $smtp_pass = $sndr[3];
    // $protocol = $sndr[4];
    $arr = array(
      'std_id' => $this->uri->segment(3),
      'message' => $this->input->post('p'),
      'sender' => $this->session->userdata('userid'),
      'subject' => $this->input->post('mailsubject'),
      'token' => $token,
      'senddate' => date('Y-m-d H:i:s')
    );

    $arr3 = array(
      'token' => $token,
      'std_id' => $this->uri->segment(3),
      'egreeting' => $this->input->post('egreeting'),
      'greetname' => $this->input->post('greetname'),
      'email' => $this->input->post('email'),
      'p' => $this->input->post('p'),
      'postsignature' => $this->input->post('postsignature'),
      'senderemail' => $sender_email,
      'pmobile' => $this->input->post('pmobile')
    );
    //print_r($_POST);die;
    if (!empty($this->input->post('email'))) {
      $atf = explode(',', $this->input->post('pattachfile'));
      // send mail
      $config = [
        'protocol' => 'sendmail',
        'mailtype' => 'html',
        'charset' => 'utf-8',
        'wordwrap' => TRUE
      ];

      $dataMail = $arr3;

      $this->email->initialize($config);
      $this->email->from('info@tutelagestudy.com', $sender_name);
      $this->email->to($this->input->post('email'));
      $this->email->cc($cc);
      $this->email->subject($this->input->post('mailsubject'));
      $message = $this->load->view('mailTemplate/replyemail2', $dataMail, TRUE);
      $message .= '<img src="' . base_url() . 'Common/mailStatus/' . $this->uri->segment(3) . '/' . $token . '"  height="1px" width="1px">';
      $this->email->message($message);
      foreach ($atf as $atf) {
        $this->email->attach($atf);
      }
      $sended = $this->email->send();
      if ($sended) {
        $this->mm->addData($arr, $tbl);
        $this->session->set_flashdata('smsg', 'Mail has been sent succesfully.');
      } else {
        $this->session->set_flashdata('smsg', 'email address is not exist.');
      }
    }
    redirect(base_url($this->input->post('retpath')));
  }
  public function mailStatus()
  {
    $std_id = $this->uri->segment(3);
    $token = $this->uri->segment(4);
    $arr = array('seen' => 1, 'token' => '0');
    $where = array('std_id' => $std_id, 'token' => $token);
    $this->mm->updateDataWhere($where, $arr, 'student_mail_histories');
  }
  public function mailStatus2()
  {
    $token = $this->uri->segment(3);
    $arr = array('seen' => 1, 'token' => '0');
    $where = array('token' => $token);
    $this->mm->updateDataWhere($where, $arr, 'student_mail_histories');
  }
  public function onOffAjax()
  {
    if ($this->input->post('id')) {
      $id = $this->input->post('id');
      $col = $this->input->post('col');
      $val = $this->input->post('val');
      $arr = array($col => $val);
      echo $this->mm->updateData($arr, $this->input->post('id'), $this->input->post('tbl'));
    }
  }
  public function fetchUByWeb()
  {
    if ($this->input->post('country')) {
      echo $this->mm->fetchUByWeb($this->input->post('country'));
    }
  }

  public function fetchCrsByU()
  {
    if ($this->input->post('u_id')) {
      echo $this->mm->fetchCrsByU($this->input->post('u_id'));
    }
  }
  public function enrollStd()
  {
    // echo "<pre>";
    // print_r($_POST);
    // echo "</pre>";
    // die();
    $tbl = 'leads';
    $arr = array(
      'uname' => $this->input->post('uname'),
      'course' => $this->input->post('course'),
      'total_fees' => $this->input->post('total_fees'),
      'balance_fees' => $this->input->post('total_fees'),
      'next_fees_date' => $this->input->post('next_fees_date'),
      'lead_type' => 'enrolled',
      'enrolled' => 1
    );
    $this->mm->updateDataWhere(array('id' => $this->input->post('stdid')), $arr, $tbl);
    $this->session->set_flashdata('smsg', 'Student Enrolled succesfully.');
    redirect(base_url($this->input->post('retpath')));
  }
  public function submitStudentFees()
  {
    // echo "<pre>";
    // print_r($_POST);
    // echo "</pre>";
    // die();

    $fi = array_combine($_POST['fees_name'], $_POST['amount']);
    $fees_info = json_encode($fi);
    $tda = 0;
    foreach ($_POST['amount'] as $value) {
      $tda = $tda + $value;
    }

    $std_id = $this->input->post('stdid');
    $retpath = $this->input->post('retpath');

    $fees_name = $this->input->post('fees_name');
    $amount = $this->input->post('amount');

    //$discount = $this->input->post('discount');
    $payment_mode = $this->input->post('payment_mode');
    $bank_name = $this->input->post('bank_name');
    $name_on_bank = $this->input->post('name_on_bank');
    $account_number = $this->input->post('account_number');
    $total_fees = $this->input->post('total_fees');
    //$balance_fees = $this->input->post('balance_fees');
    $next_fees_date = $this->input->post('next_deposit');
    if ($this->input->post('total_deposit_fees')) {
      $total_deposit_fees = $this->input->post('total_deposit_fees');
    } else {
      $total_deposit_fees = 0;
    }
    $utda = $total_deposit_fees + $tda;
    $balance_fees = $total_fees - $utda;

    $paid_on = $this->input->post('paid_on');
    $refrence_no = $this->input->post('refrence_no');
    $relation_to_student = $this->input->post('relation_to_student');
    $invoicenumber = $std_id . '-' . date('ymd') . '-' . date('His');

    for ($i = 0; $i < count($fees_name); $i++) {
      $arr = array(
        'std_id' => $std_id,
        'fee_name' => $fees_name[$i],
        'amount' => $amount[$i],
        'fees_info' => $fees_info,
        'bank_name' => $bank_name,
        'name_on_bank' => $name_on_bank,
        'relation_to_student' => $relation_to_student,
        'paid_on' => $paid_on,
        'refrence_no' => $refrence_no,
        'invoice_no' => $invoicenumber,
        'account_number' => $account_number,
        //'discount' => $discount,
        'payment_mode' => $payment_mode
      );
      $this->mm->addData($arr, 'tbl_feespayment');
    }
    $arr2 = array(
      'balance_fees' => $balance_fees,
      'total_deposit_fees' => $utda,
      'next_fees_date' => $next_fees_date
    );
    $where = array('id' => $std_id);
    $this->mm->updateDataWhere($where, $arr2, 'leads');
    $this->session->set_flashdata('smsg', 'Fees submit succesfully.');
    redirect(base_url($retpath));
  }
  public function ViewInvoice()
  {
    $this->load->view('common/invoice');
  }
  public function EditInvoice()
  {
    $this->load->view('common/invoice3');
  }
  public function GetInvoicePdf()
  {
    $this->load->library('pdf');
    $this->load->view('common/invoice2');
    $html = $this->output->get_output();
    $this->dompdf->loadHtml($html);
    $this->dompdf->setPaper('A4', 'portrait');
    $this->dompdf->render();
    $this->dompdf->stream("Invoice-" . $this->uri->segment(3) . ".pdf", array("Attachment" => 0));
  }
  public function  sendInvoice()
  {
    $invoicenumber = $this->uri->segment(3);
    $data['allfees'] = $this->mm->getAllData7(array('invoice_no' => $invoicenumber), 'tbl_feespayment');
    $data['singdet'] = $this->mm->getAllData10(array('invoice_no' => $invoicenumber), 'tbl_feespayment');
    $std_id = $data['singdet']->std_id;
    $data['std'] = $this->mm->getAllData10(array('id' => $std_id), 'leads');
    // echo "<pre>";
    // print_r($data);
    // echo "</pre>";
    // echo "<br>";
    // die();


    $sender_name = 'Britannica Overseas';
    $sender_email = 'studytutelage@gmail.com';
    $to = $data['std']->email;
    if (!empty($to)) {
      // send mail
      $config = array(
        'mailtype' => 'html',
        'charset'  => 'utf-8',
        'newline'  => '\r\n',
        'validation'  => true,
        'priority' => '1'
      );
      $dataMail = $data;

      $this->email->initialize($config);
      $this->email->from($sender_email, $sender_name);
      $this->email->to($to);
      //$this->email->cc($cc);
      $this->email->subject('Fees Invoice');
      $message = $this->load->view('mailTemplate/invoice', $dataMail, TRUE);
      //	$message .= '<img src="' . base_url() . 'Common/mailStatus/' . $this->uri->segment(3) . '/' . $token . '"  height="1px" width="1px">';
      $this->email->message($message);
      $sended = $this->email->send();
      if ($sended) {
        $this->session->set_flashdata('smsg', 'Mail has been sent succesfully.');
      } else {
        $this->session->set_flashdata('emsg', 'email address is not exist.');
      }
    } else {
      $this->session->set_flashdata('emsg', 'Email is empty.');
    }
    redirect(base_url($this->uri->segment(4) . '/User/' . $invoicenumber));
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
    $leads = $this->mm->getLeads($limit, $start);
    //$id = ['28320', '28319', '28318'];
    //printArray($leads);
    //die;
    foreach ($leads as $lead) {
      $clrs = ['13', '27', '30', '44'];
      foreach ($clrs as $clr) {
        $web = array(
          'clr_id' => $clr,
          'std_id' => $lead->id
        );
        //printArray($web);
        $checkAsignedLead = $this->mm->getCount($web, 'asigned_leads');
        if ($checkAsignedLead == 0) {
          $arr = array(
            'std_id' => $lead->id,
            'clr_id' => $clr,
            'status' => '1',
            'created_at' => $lead->created_at
          );
          //printArray($arr);
          $this->mm->addData($arr, 'asigned_leads');
        }
      }
    }
    $_SESSION['start'] = $limit * $page;
    $_SESSION['page'] = $page + 1;
    echo "100 Lead asigned " . $start . " to " . $_SESSION['start'];
  }
  public function changeLeaveStatus()
  {
    $leave_status = $this->input->post('leave_status');
    $arr = array(
      'leave_status' => $leave_status
    );
    echo $this->mm->updateDataWhere(array('id' => $this->input->post('id')), array('leave_status' => $leave_status), 'employee_leaves');
  }
  public function createInvoice()
  {
    // printArray($_POST);
    // die;
    $tbl = 'tbl_invoicelist';
    for ($i = 0; $i < count($this->input->post('description')); $i++) {
      $arr[] = array(
        'std_id' => $this->input->post('stdid'),
        'description' => $this->input->post('description')[$i],
        'duration' => $this->input->post('duration')[$i],
        'fees_date' => $this->input->post('fees_date')[$i],
        'amount' => $this->input->post('amount')[$i],
        'pay_to' => $this->input->post('pay_to'),
        'discount' => $this->input->post('discount'),
        'created_at' => date('Y-m-d H:i:s'),
      );
    }
    $this->mm->insertBatch($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Invoice created succesfully.');
    redirect(base_url($this->input->post('retpath')));
  }
  public function updInvoice()
  {
    // printArray($_POST);
    // die;
    $tbl = 'tbl_invoicelist';
    $arr = array(
      'pay_to' => $this->input->post('pay_to'),
      'discount' => $this->input->post('discount'),
    );
    $this->mm->updateDataWhere(['std_id' => $this->input->post('std_id')], $arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully.');
    redirect(base_url($this->input->post('retpath')));
  }
  public function Invoice()
  {
    $this->load->view('common/upaidinvoice');
  }
  public function updInvoice2()
  {
    // printArray($_POST);
    // die;
    $tbl = 'tbl_invoicelist';
    $arr = array(
      'description' => $this->input->post('description'),
      'duration' => $this->input->post('duration'),
      'fees_date' => $this->input->post('fees_date'),
      'amount' => $this->input->post('amount'),
    );
    $this->mm->updateDataWhere(['id' => $this->input->post('id')], $arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully.');
    redirect(base_url($this->input->post('retpath')));
  }
  public function changeStatusAjaxOld()
  {
    //print_r($_POST);die();
    $tbl = 'leads';
    $ls = $this->input->post('lead_status');
    $ldss = $this->mm->getDataById($ls, 'lead_statuses');
    $lead_status = $ldss->title;
    $lead_sub_status = $this->input->post('lead_sub_status');
    $arr = array(
      'std_id' => $this->input->post('id'),
      'lead_status' => $lead_status,
      'lead_sub_status' => $lead_sub_status,
      'created_at' => date('Y-m-d H:i:s')
    );
    $ad = $this->mm->addData($arr, 'tbl_leadstatustimeline');
    if ($ad) {
      $arrr['lead_status'] = $lead_status;
      $arrr['lead_sub_status'] = $lead_sub_status;
      if ($ldss->move_to != '') {
        $arrr['lead_type'] = $ldss->move_to;
      }
      $this->mm->updateDataWhere(['id' => $this->input->post('id')], $arrr, 'leads');
      $msg = 'success';
    } else {
      $msg = 'failed';
    }
    echo $msg;
  }
  public function changeStatusAjax()
  {
    // print_r($_POST);die();
    /** UPDATE LEAD STATUS **/
    $sc = 0;
    if ($this->input->post('lead_status') != '') {
      $ls = $this->input->post('lead_status');
      $ldss = $this->mm->getDataById($ls, 'lead_statuses');
      $lead_status = $ldss->title;
      $lead_sub_status = $this->input->post('lead_sub_status');
      $arr = array(
        'std_id' => $this->input->post('id'),
        'lead_status' => $lead_status,
        'lead_sub_status' => $lead_sub_status,
        'created_at' => date('Y-m-d H:i:s')
      );
      $ad = $this->mm->addData($arr, 'tbl_leadstatustimeline');
      if ($ad) {
        $arrr['lead_status'] = $lead_status;
        $arrr['lead_sub_status'] = $lead_sub_status;
        if ($ldss->move_to != '') {
          $arrr['lead_type'] = $ldss->move_to;
          $this->mm->updateDataWhere(['std_id' => $this->input->post('id')], ['lead_type' => $ldss->move_to], 'asigned_leads');
        }
        $this->mm->updateDataWhere(['id' => $this->input->post('id')], $arrr, 'leads');

        //$msg = 'success';
        $sc = 1;
      }
    }
    /** ADD COMMENT **/
    if ($this->input->post('comment') != '') {
      $comment_arr = array(
        'userid' => $this->session->userdata('userid'),
        'std_id' => $this->input->post('id'),
        'comment' => $this->input->post('comment'),
        'status' => '0',
        'created_at' => date('Y-m-d H:i:s')
      );
      $this->mm->addData($comment_arr, 'lead_followups');
      $this->mm->updateDataWhere(array('id' => $this->input->post('id')), array('comment_date' => date('Y-m-d')), 'leads');
      $this->session->set_flashdata('smsg', 'Comment added Sucessfully.');
      $sc = 1;
    }
    /** ADD NEXT FOLLOWUP DATE **/
    if ($this->input->post('followup_date') != '') {
      $followup_arr = array(
        'userid' => $this->session->userdata('userid'),
        'std_id' => $this->input->post('id'),
        'type' => $this->input->post('type'),
        'f_status' => $this->input->post('status'),
        'followup_date' => $this->input->post('followup_date'),
        'description' => $this->input->post('description'),
        'status' => '0',
        'created_at' => date('Y-m-d H:i:s')
      );
      $this->mm->addData($followup_arr, 'tbl_followup');
      $this->mm->updateDataWhere(['id' => $this->input->post('id')], ['followup_date' => $this->input->post('followup_date')], 'leads');
      $this->session->set_flashdata('smsg', 'Follow added Sucessfully.');
      $sc = 1;
    }

    echo $sc > 0 ? 'success' : 'failed';
  }
  public function changeStatusAjaxNewX()
  {
    // print_r($_POST);die();
    /** UPDATE LEAD STATUS **/
    $sc = 0;
    if ($this->input->post('lead_status') != '') {
      $ls = $this->input->post('lead_status');
      $ldss = $this->mm->getDataById($ls, 'lead_statuses');
      $lead_status = $ldss->title;
      $lead_sub_status = $this->input->post('lead_sub_status');
      $leadsubsts = $this->mm->getRow(['status_id' => $ldss->id, 'sub_status' => $lead_sub_status], 'id', 'ASC', 'lead_sub_statuses');
      $arr = [
        'std_id' => $this->input->post('id'),
        'lead_status' => $lead_status,
        'lead_sub_status' => $lead_sub_status,
        'created_at' => date('Y-m-d H:i:s')
      ];
      $ad = $this->mm->addData($arr, 'tbl_leadstatustimeline');
      if ($ad) {
        $arrr['lead_status'] = $lead_status;
        $arrr['lead_sub_status'] = $lead_sub_status;
        $arrr['lead_status_id'] = $ldss->id;
        $arrr['lead_sub_status_id'] = $leadsubsts->id;
        $arrr['lead_follow_status'] = $this->input->post('lead_follow_status');
        $arrr['call_answered_status'] = $this->input->post('call_answered_status');
        if ($leadsubsts->move_to != null) {
          $lt = $this->mm->getDataById($leadsubsts->move_to, 'lead_types');
          $arrr['lead_type'] = $lt->slug;
          $this->mm->updateDataWhere(['std_id' => $this->input->post('id')], ['lead_type' => $lt->slug], 'asigned_leads');
        }
        $this->mm->updateDataWhere(['id' => $this->input->post('id')], $arrr, 'leads');

        //$msg = 'success';
        $sc = 1;
      }
    }
    /** ADD COMMENT **/
    if ($this->input->post('comment') != '') {
      $comment_arr = array(
        'lead_status_id' => $ls,
        'lead_sub_status_id' => $leadsubsts->id,
        'userid' => $this->session->userdata('userid'),
        'std_id' => $this->input->post('id'),
        'comment' => $this->input->post('comment'),
        'type' => $this->input->post('type'),
        'f_status' => $this->input->post('status'),
        'followup_date' => $this->input->post('followup_date'),
        'description' => $this->input->post('description'),
        'call_answered_status' => $this->input->post('call_answered_status'),
        'status' => '0',
        'created_at' => date('Y-m-d H:i:s')
      );
      $this->mm->addData($comment_arr, 'lead_followups');
      $this->mm->updateDataWhere(array('id' => $this->input->post('id')), array('comment_date' => date('Y-m-d')), 'leads');
      $this->session->set_flashdata('smsg', 'Comment added Sucessfully.');
      $sc = 1;
    }
    /** ADD NEXT FOLLOWUP DATE **/
    if ($this->input->post('followup_date') != '') {
      $followup_arr = array(
        'userid' => $this->session->userdata('userid'),
        'std_id' => $this->input->post('id'),
        'type' => $this->input->post('type'),
        'f_status' => $this->input->post('status'),
        'followup_date' => $this->input->post('followup_date'),
        'description' => $this->input->post('description'),
        'status' => '0',
        'created_at' => date('Y-m-d H:i:s')
      );
      $this->mm->addData($followup_arr, 'tbl_followup');
      $this->mm->updateDataWhere(['id' => $this->input->post('id')], ['followup_date' => $this->input->post('followup_date')], 'leads');
      $this->session->set_flashdata('smsg', 'Follow added Sucessfully.');
      $sc = 1;
    }

    echo $sc > 0 ? 'success' : 'failed';
  }
  public function changeStatusAjaxNew()
  {
    $user = $this->mm->getDataById($this->session->userdata('userid'), 'users');
    // print_r($_POST);die();
    /** UPDATE LEAD STATUS **/
    $sc = 0;
    if ($this->input->post('lead_status') != '') {
      $ls = $this->input->post('lead_status');
      $ldss = $this->mm->getDataById($ls, 'lead_statuses');
      $lead_status = $ldss->title;
      $lead_sub_status = $this->input->post('lead_sub_status');
      $leadsubsts = $this->mm->getRow(['status_id' => $ldss->id, 'sub_status' => $lead_sub_status], 'id', 'ASC', 'lead_sub_statuses');

      $arrr['lead_status_id'] = $ldss->id;
      $arrr['lead_sub_status_id'] = $leadsubsts->id;
      $arrr['lead_follow_up_status_id'] = $this->input->post('lead_follow_status');
      $arrr['call_answered_status'] = $this->input->post('call_answered_status');
      if ($leadsubsts->move_to != null) {
        $lt = $this->mm->getDataById($leadsubsts->move_to, 'lead_types');
        $arrr['lead_type'] = $lt->slug;
      }
      if ($leadsubsts->department_id != null) {
        $arrr['department_id'] = $leadsubsts->department_id;
      }
      if ($user->role != 'admin') {
        $this->mm->updateDataWhere(['std_id' => $this->input->post('id'), 'clr_id' => $this->session->userdata('userid')], $arrr, 'asigned_leads');
      }

      $arrr['lead_status'] = $lead_status;
      $arrr['lead_sub_status'] = $lead_sub_status;
      $arrr['lead_follow_status'] = $this->input->post('lead_follow_status');
      if ($this->input->post('followup_date') != null) {
        $arrr['followup_date'] = $this->input->post('followup_date');
      }
      if ($this->input->post('comment') != '') {
        $arrr['comment_date'] = date('Y-m-d');
      }

      if ($leadsubsts->status_lead_type_id != null) {
        $arrr['status_lead_type_id'] = $leadsubsts->status_lead_type_id;
      }
      unset($arrr['lead_follow_up_status_id']);
      $this->mm->updateDataWhere(['id' => $this->input->post('id')], $arrr, 'leads');

      //$msg = 'success';
      $sc = 1;
    }
    /** ADD COMMENT **/
    if ($this->input->post('comment') != '') {
      $comment_arr = array(
        'lead_status_id' => $ls,
        'lead_sub_status_id' => $leadsubsts->id,
        'userid' => $this->session->userdata('userid'),
        'std_id' => $this->input->post('id'),
        'comment' => $this->input->post('comment'),
        'type' => $this->input->post('type'),
        'f_status' => $this->input->post('status'),
        'followup_date' => $this->input->post('followup_date'),
        'description' => $this->input->post('description'),
        'call_answered_status' => $this->input->post('call_answered_status'),
        'status' => '0',
        'created_at' => date('Y-m-d H:i:s')
      );
      $this->mm->addData($comment_arr, 'lead_followups');
      //$this->mm->updateDataWhere(array('id' => $this->input->post('id')), array('comment_date' => date('Y-m-d')), 'leads');
      //$this->session->set_flashdata('smsg', 'Comment added Sucessfully.');
      $sc = 1;
    }

    echo $sc > 0 ? 'success' : 'failed';
  }
  public function getLastCAS()
  {
    if ($this->input->post('std_id')) {
      $std_id = $this->input->post('std_id');
      $wcmnt = ['id' => $std_id];
      $lc = $this->mm->getAllData10($wcmnt, 'leads');
      echo $lc->call_answered_status;
    }
  }
  public function fetchLastStatus()
  {
    if ($this->input->post('std_id')) {
      $std_id = $this->input->post('std_id');
      $wcmnt = array('id' => $std_id);
      $lc = $this->mm->getAllData10($wcmnt, 'leads');
      echo $lc->lead_status . ' | ' . $lc->lead_sub_status;
    }
  }
  public function fetchLastLFS()
  {
    if ($this->input->post('std_id')) {
      $std_id = $this->input->post('std_id');
      $wcmnt = ['id' => $std_id];
      $lc = $this->mm->getAllData10($wcmnt, 'leads');
      $lfs = $this->mm->getDataById($lc->lead_follow_status, 'lead_followup_statuses');
      echo '<b class="badge badge-warning">' . $lfs->status . '</b>';
    }
  }
  public function getLeadSubStatus()
  {
    $id = $_REQUEST['id'];
    $lead = $this->mm->getUserDetails3(['id' => $id], 'leads');
    $ls = $lead->lead_sub_status;

    if ($this->input->post('lead_status')) {
      $leadss = $this->mm->getAllData7(['status_id' => $this->input->post('lead_status')], 'lead_sub_statuses');
      $output = '<option value="">Select</option>';
      foreach ($leadss as $row) {
        $sel = $ls == $row->sub_status ? 'Selected' : '';
        $output .= '<option value="' . $row->sub_status . '" ' . $sel . '>' . $row->sub_status . '</option>';
      }
      echo $output;
    }
  }
  public function getLFS()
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
  public function getLeadSubStatus2()
  {
    if ($this->input->post('lead_status')) {
      $leadsts = $this->mm->getUserDetails3(['title' => $this->input->post('lead_status')], 'lead_statuses');
      $ldsts_id = $leadsts->id;
      $leadss = $this->mm->getAllData7(['status_id' => $ldsts_id], 'lead_sub_statuses');
      $output = '<option value="">Select</option>';
      foreach ($leadss as $row) {
        $output .= '<option value="' . $row->sub_status . '">' . $row->sub_status . '</option>';
      }
      echo $output;
    }
  }
  public function addTask()
  {
    $tbl = 'to_do_lists';
    $arr = array(
      'asign_by' => $this->input->post('asign_by'),
      'empid' => $this->input->post('empid'),
      'title' => $this->input->post('title'),
      'task' => $this->input->post('task'),
      'task_date' => $this->input->post('task_date'),
      'priority' => $this->input->post('priority'),
      'status' => '0'
    );
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Task added.');
    redirect(base_url($this->input->post('retpath')));
  }
  public function updateTask()
  {
    $tbl = 'to_do_lists';
    $arr = array(
      'asign_by' => $this->input->post('asign_by'),
      'empid' => $this->input->post('empid'),
      'title' => $this->input->post('title'),
      'task' => $this->input->post('task'),
      'task_date' => $this->input->post('task_date'),
      'priority' => $this->input->post('priority'),
      'status' => '0'
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Task updated.');
    redirect(base_url($this->input->post('retpath')));
  }
  public function getStdLeadSts()
  {
    $leadss = $this->mm->getDataByOW('priority', 'ASC', ['department_id' => $_REQUEST['department_id']], 'lead_statuses');
    //echo json_encode($leadss);
    $output = '<option value="">Select</option>';
    foreach ($leadss as $row) {
      $output .= '<option value="' . $row->id . '">' . $row->title . '</option>';
    }

    echo $output;
  }
  public function getStdLeadSts__OLD()
  {
    // echo "Hello";
    // die;
    $id = $_REQUEST['id'];
    $lead = $this->mm->getUserDetails3(['id' => $id], 'leads');
    $ls = $lead->lead_status;
    if ($ls != '') {
      $leadsts = $this->mm->getUserDetails3(['title' => $ls], 'lead_statuses');
      if ($leadsts != false) {
        $lsp = $leadsts->priority - 1;
      } else {
        $lsp = 0;
      }
    } else {
      $lsp = 0;
    }
    if ($lsp == 0) {
      $limit = 5;
    } else {
      $limit = 5;
    }
    $leadss = $this->mm->getStdLeadSts($lsp, $limit);
    //echo json_encode($leadss);
    $output = '<option value="">Select</option>';
    foreach ($leadss as $row) {
      $sel = $ls == $row->title ? 'Selected' : '';
      $output .= '<option value="' . $row->id . '">' . $row->title . '</option>';
    }

    if (count($leadss) < 5) {
      $leadss = $this->mm->getStdLeadSts('0', '2');
      foreach ($leadss as $row) {
        $sel = $ls == $row->title ? 'Selected' : '';
        $output .= '<option value="' . $row->id . '">' . $row->title . '</option>';
      }
    }
    echo $output;
  }
  public function getStdDoc()
  {
    $leadss = $this->mm->getAllData7(['std_id' => $this->input->post('std_id')], 'student_documents');
    if ($leadss != false) {
      $output = '';
      foreach ($leadss as $row) {
        $output .= '<tr><td>
                              <div class="form-group col-md-6">
                                <input type="checkbox" name="docs[]" class="form-contro checkbox2" value="' . $row->imgpath . '">
                              </div>
                            </td>
                            <td>
                              ' . $row->doc_name . '
                            </td>
                            <td>
                              <a target="_blank" href="' . $row->imgpath . '">View</a>
                            </td>
                          </tr>';
      }
    } else {
      $output = '<tr><td colspan="3"> No Data Found </td></tr>';
    }
    echo $output;
  }
  public function sendDocsToUniversity()
  {
    // printArray($_POST);
    // die;
    $std_id = $this->input->post('std_id');
    $university_id = $this->input->post('university_id');
    $retpath = $this->input->post('retpath');
    $to = $this->input->post('to');
    $cc = $this->input->post('cc');
    $docs = $this->input->post('docs');

    $tbl = 'university_mails';
    $token = $this->getToken(30);
    $sender_name = 'Tutelage Study';
    $sender_email = 'info@tutelagestudy.com';
    $egreeting = $this->input->post('egreeting');
    $greetname = $this->input->post('greetname');
    $p = $this->input->post('p');

    $arr = array(
      'university_id' => $university_id,
      'std_id' => $std_id,
      'message' => $p,
      'sender' => $this->session->userdata('userid'),
      'subject' => 'Student Information',
      'token' => $token,
      'email' => $to,
      'cc' => $cc,
      'senddate' => date('Y-m-d H:i:s')
    );

    $data['student'] = $this->mm->getUserDetails3(['id' => $std_id], 'leads');

    $signdet = $this->mm->getUserDetails3(['id' => $this->input->post('signid')], 'signatures');

    $data['bsc'] = array(
      'egreeting' => $egreeting,
      'greetname' => $greetname,
      'p' => $p,
      'postsignature' => $signdet->signature,
    );
    //print_r($_POST);die;
    if (!empty($to)) {

      $config = array(
        'protocol' => 'sendmail',
        'mailtype' => 'html',
        'charset' => 'utf-8',
        'wordwrap' => TRUE,
        'priority' => '1'
      );

      // $config = array(
      // 	'protocol'  => 'smtp',
      // 	'smtp_host' => 'mail.tutelagestudy.com',
      // 	'smtp_port' => 587,
      // 	'smtp_user' => 'info@tutelagestudy.com',
      // 	'smtp_pass' => 'Admin@tutelage',
      // 	'mailtype'  => 'html',
      // 	'charset'   => 'utf-8',
      // 	'wordwrap' => TRUE,
      // 	'priority' => '1'
      // );
      $mailSubject = 'Application - ' . $data['student']->name;


      $this->email->initialize($config);
      $this->email->from($sender_email, $sender_name);
      $this->email->to($to);
      $this->email->cc($cc);
      $this->email->subject($mailSubject);
      $message = $this->load->view('mailTemplate/student-info', $data, TRUE);

      //$message .= '<img src="' . base_url() . 'Common/mailStatus/' . $std_id . '/' . $token . '"  height="1px" width="1px">';

      $message .= '<img src="' . base_url() . 'Common/mailStatus3/' . $token . '"  height="1px" width="1px">';

      $this->email->message($message);
      if (!empty($docs)) {
        foreach ($docs as $docs) {
          $this->email->attach($docs);
        }
      }
      $sended = $this->email->send();
      if ($sended) {
        $this->mm->addData($arr, $tbl);
        $this->session->set_flashdata('smsg', 'Mail has been sent succesfully.');
      } else {
        $this->email->print_debugger();
        //$this->session->set_flashdata('emsg', 'Some problem exist.');
        //die;
      }
    }
    redirect(base_url($this->input->post('retpath')));
  }
  public function mailStatus3()
  {
    $token = $this->uri->segment(3);
    $arr = array('seen' => 1, 'token' => '0');
    $where = array('token' => $token);
    $this->mm->updateDataWhere($where, $arr, 'university_mails');
  }
  public function changeAppStatus()
  {
    //print_r($_POST);die();
    $tbl = 'university_mails';
    $app_status = $this->input->post('app_status');
    $arr = array(
      'app_id' => $this->input->post('id'),
      'app_status' => $app_status
    );
    $ad = $this->mm->addData($arr, 'app_status_timelines');
    if ($ad) {
      $arrr['app_status'] = $app_status;
      $this->mm->updateDataWhere(['id' => $this->input->post('id')], $arrr, 'university_mails');
      $msg = 'success';
    } else {
      $msg = 'failed';
    }
    echo $msg;
  }
  public function fetchLastAppStatus()
  {
    if ($this->input->post('id')) {
      $id = $this->input->post('id');
      $wcmnt = array('id' => $id);
      $lc = $this->mm->getAllData10($wcmnt, 'university_mails');
      echo $lc->app_status;
    }
  }
  public function changeAppStage()
  {
    //print_r($_POST);die();
    $tbl = 'university_mails';
    $stage = $this->input->post('stage');
    $arr = array(
      'app_id' => $this->input->post('id'),
      'stage' => $stage
    );
    $ad = $this->mm->addData($arr, 'app_stage_timelines');
    if ($ad) {
      $arrr['stage'] = $stage;
      $this->mm->updateDataWhere(['id' => $this->input->post('id')], $arrr, 'university_mails');
      $msg = 'success';
    } else {
      $msg = 'failed';
    }
    echo $msg;
  }
  public function fetchLastAppStage()
  {
    if ($this->input->post('id')) {
      $id = $this->input->post('id');
      $wcmnt = array('id' => $id);
      $lc = $this->mm->getAllData10($wcmnt, 'university_mails');
      echo $lc->stage;
    }
  }
  public function addNotesToApp()
  {
    //print_r($_POST);die();
    $tbl = 'lead_notes';
    $arr = array(
      //'app_id' => $this->input->post('app_id'),
      'student_id' => $this->input->post('student_id'),
      'title' => $this->input->post('title'),
      'description' => $this->input->post('description'),
    );
    $ad = $this->mm->addData($arr, $tbl);
    if ($ad) {
      $msg = 'success';
    } else {
      $msg = 'failed';
    }
    echo $msg;
  }
  public function fetchLastAppNote()
  {
    if ($this->input->post('id')) {
      $student_id = $this->input->post('id');
      $wcmnt = ['student_id' => $student_id];
      $row = $this->mm->getAllData10($wcmnt, 'lead_notes');
      $output = '<span><h4>' . $row->title . '</h4><p>' . $row->description . '</p></span>';
      echo $output;
    }
  }
  public function viewAppNotes()
  {
    if ($this->input->post('id')) {
      $app_id = $this->input->post('id');
      $wcmnt = ['app_id' => $app_id];
      $rows = $this->mm->getAllData7($wcmnt, 'app_notes');
      $output = '';
      foreach ($rows as $row) {
        $output .= '<ul class="timeline">';
        $fld = getFormattedDate($row->created_at, 'd M Y | h:i A');
        $output .= '<li class="timeline-item"><strong>' . $fld . '</strong><p>' . $row->description . '</p></li>';

        $output .= '</ul>';
      }
      echo $output;
    }
  }
  public function viewAppNotesAll()
  {
    if ($this->input->post('id')) {
      $student_id = $this->input->post('id');
      $wcmnt = ['student_id' => $student_id];
      $rows = $this->mm->getAllData7($wcmnt, 'lead_notes');
      $output = '';
      foreach ($rows as $row) {
        $output .= '<ul class="timeline">';
        $fld = getFormattedDate($row->created_at, 'd M Y | h:i A');
        $output .= '<li class="timeline-item"><strong>' . $fld . '</strong><p>' . $row->description . '</p></li>';
        $output .= '</ul>';
      }
      echo $output;
    }
  }
  public function ajaxUnAsignLeads()
  {
    if ($this->input->post('ids')) {
      $id = $this->input->post('ids');
      for ($count = 0; $count < count($id); $count++) {
        $web = array(
          'clr_id' => $this->input->post('clr_id'),
          'std_id' => $id[$count]
        );
        $checkAsignedLead = $this->mm->getCount($web, 'asigned_leads');
        if ($checkAsignedLead >= 0) {
          $tbl = 'asigned_leads';
          $where = array(
            'std_id' => $id[$count],
            'clr_id' => $this->input->post('clr_id')
          );
          $this->mm->deleteByWhere($where, $tbl);
        }
      }
    }
  }
  public function getLeadStatus()
  {
    $leadss = $this->mm->getAllData('lead_statuses');
    $output = '<option value="">Select</option>';
    foreach ($leadss as $row) {
      $output .= '<option value="' . $row->id . '">' . $row->title . '</option>';
    }
    echo $output;
  }
  // NEW FILTERS CLEAR
  public function remove_filter()
  {
    $key = $_GET['key'];
    unset($_SESSION['ls'][$key]);
  }
  public function remove_all_filter()
  {
    unset($_SESSION['ls']);
  }

  public function bulkFollowUp()
  {
    $user = $this->mm->getDataById($this->session->userdata('userid'), 'users');

    $ids = $this->input->post('ids');
    $student = explode(',', $ids);

    for ($id = 0; $id < count($student); $id++) {
      // print_r($_POST);die();
      /** UPDATE LEAD STATUS **/
      $sc = 0;
      if ($this->input->post('lead_status') != '') {
        $ls = $this->input->post('lead_status');
        $ldss = $this->mm->getDataById($ls, 'lead_statuses');
        $lead_status = $ldss->title;
        $lead_sub_status = $this->input->post('lead_sub_status');
        $leadsubsts = $this->mm->getRow(['status_id' => $ldss->id, 'sub_status' => $lead_sub_status], 'id', 'ASC', 'lead_sub_statuses');

        $arrr['lead_status_id'] = $ldss->id;
        $arrr['lead_sub_status_id'] = $leadsubsts->id;
        $arrr['lead_follow_up_status_id'] = $this->input->post('lead_follow_status');
        $arrr['call_answered_status'] = $this->input->post('call_answered_status');
        if ($leadsubsts->move_to != null) {
          $lt = $this->mm->getDataById($leadsubsts->move_to, 'lead_types');
          $arrr['lead_type'] = $lt->slug;
        }
        if ($leadsubsts->department_id != null) {
          $arrr['department_id'] = $leadsubsts->department_id;
        }
        if ($user->role != 'admin') {
          $this->mm->updateDataWhere(['std_id' => $student[$id], 'clr_id' => $this->session->userdata('userid')], $arrr, 'asigned_leads');
        }

        $arrr['lead_status'] = $lead_status;
        $arrr['lead_sub_status'] = $lead_sub_status;
        $arrr['lead_follow_status'] = $this->input->post('lead_follow_status');
        if ($this->input->post('followup_date') != null) {
          $arrr['followup_date'] = $this->input->post('followup_date');
        }
        if ($this->input->post('comment') != '') {
          $arrr['comment_date'] = date('Y-m-d');
        }

        if ($leadsubsts->status_lead_type_id != null) {
          $arrr['status_lead_type_id'] = $leadsubsts->status_lead_type_id;
        }
        unset($arrr['lead_follow_up_status_id']);
        $this->mm->updateDataWhere(['id' => $student[$id]], $arrr, 'leads');

        //$msg = 'success';
        $sc = 1;
      }
      /** ADD COMMENT **/
      if ($this->input->post('comment') != '') {
        $comment_arr = array(
          'lead_status_id' => $ls,
          'lead_sub_status_id' => $leadsubsts->id,
          'userid' => $this->session->userdata('userid'),
          'std_id' => $student[$id],
          'comment' => $this->input->post('comment'),
          'type' => $this->input->post('type'),
          'f_status' => $this->input->post('status'),
          'followup_date' => $this->input->post('followup_date'),
          'description' => $this->input->post('description'),
          'call_answered_status' => $this->input->post('call_answered_status'),
          'status' => '0',
          'created_at' => date('Y-m-d H:i:s')
        );
        $this->mm->addData($comment_arr, 'lead_followups');
        //$this->mm->updateDataWhere(array('id' => $this->input->post('id')), array('comment_date' => date('Y-m-d')), 'leads');
        //$this->session->set_flashdata('smsg', 'Comment added Sucessfully.');
        $sc = 1;
      }
    }
    $this->session->set_flashdata('smsg', 'Record Updated.');
    echo $sc > 0 ? 'success' : 'failed';
  }
  public function bulkFollowUp__OLD()
  {
    //printArray($_POST);
    // echo $data = json_encode($_POST);
    // die();
    /** UPDATE LEAD STATUS **/
    $ids = $this->input->post('ids');
    $ids = explode(',', $ids);

    for ($i = 0; $i < count($ids); $i++) {
      $sc = 0;
      if ($this->input->post('lead_status') != '') {
        $ls = $this->input->post('lead_status');
        $ldss = $this->mm->getDataById($ls, 'lead_statuses');
        $lead_status = $ldss->title;
        $lead_sub_status = $this->input->post('lead_sub_status');
        $leadsubsts = $this->mm->getRow(['status_id' => $ldss->id, 'sub_status' => $lead_sub_status], 'id', 'ASC', 'lead_sub_statuses');
        $arr = [
          'std_id' => $ids[$i],
          'lead_status' => $lead_status,
          'lead_sub_status' => $lead_sub_status,
          'created_at' => date('Y-m-d H:i:s')
        ];
        $ad = $this->mm->addData($arr, 'tbl_leadstatustimeline');
        if ($ad) {
          $arrr['lead_status'] = $lead_status;
          $arrr['lead_sub_status'] = $lead_sub_status;
          // if ($ldss->move_to != '') {
          //   $arrr['lead_type'] = $ldss->move_to;
          //   $this->mm->updateDataWhere(['std_id' => $ids[$i]], ['lead_type' => $ldss->move_to], 'tbl_asignlead');
          // }
          if ($leadsubsts->move_to != null) {
            $lt = $this->mm->getDataById($leadsubsts->move_to, 'lead_types');
            $arrr['lead_type'] = $lt->slug;
            $this->mm->updateDataWhere(['std_id' => $this->input->post('id')], ['lead_type' => $lt->slug], 'asigned_leads');
          }
          $this->mm->updateDataWhere(['id' => $ids[$i]], $arrr, 'leads');

          //$msg = 'success';
          $sc = 1;
        }
      }
      /** ADD COMMENT **/
      if ($this->input->post('comment') != '') {
        $comment_arr = array(
          'lead_status_id' => $ls,
          'lead_sub_status_id' => $leadsubsts->id,
          'userid' => $this->session->userdata('userid'),
          'std_id' => $ids[$i],
          'comment' => $this->input->post('comment'),
          'type' => $this->input->post('type'),
          'f_status' => $this->input->post('status'),
          'followup_date' => $this->input->post('followup_date'),
          'description' => $this->input->post('description'),
          'status' => '0',
          'created_at' => date('Y-m-d H:i:s')
        );
        $this->mm->addData($comment_arr, 'lead_followups');
        $this->mm->updateDataWhere(array('id' => $ids[$i]), array('comment_date' => date('Y-m-d')), 'leads');
        $this->session->set_flashdata('smsg', 'Comment added Sucessfully.');
        $sc = 1;
      }

      /** ADD NEXT FOLLOWUP DATE **/
      if ($this->input->post('followup_date') != '') {
        $followup_arr = array(
          'userid' => $this->session->userdata('userid'),
          'std_id' => $ids[$i],
          'type' => $this->input->post('type'),
          'f_status' => $this->input->post('status'),
          'followup_date' => $this->input->post('followup_date'),
          'description' => $this->input->post('description'),
          'status' => '0',
          'created_at' => date('Y-m-d H:i:s')
        );
        $this->mm->addData($followup_arr, 'tbl_followup');
        $this->mm->updateDataWhere(array('id' => $ids[$i]), array('followup_date' => $this->input->post('followup_date')), 'leads');
        $this->session->set_flashdata('smsg', 'Follow added Sucessfully.');
        $sc = 1;
      }
    }
    $this->session->set_flashdata('smsg', 'Record Updated.');
    echo $sc > 0 ? 'success' : 'failed';
  }

  public function updateStudentDetail()
  {
    $tbl = 'leads';
    $arr = array();
    foreach ($_POST as $key => $value) {
      $arr[$key] = $value;
    }
    $done = $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    echo $done ? 'success' : 'failed';
  }
  public function addSchool()
  {
    // printArray($_POST);
    // die;
    $tbl = 'student_schools';
    $arr = [
      'std_id' => $this->input->post('std_id'),
      'country_of_institution' => $this->input->post('country_of_institution'),
      'name_of_institution' => $this->input->post('name_of_institution'),
      'level_of_education' => $this->input->post('level_of_education'),
      'primary_language_of_instruction' => $this->input->post('primary_language_of_instruction'),
      'attended_institution_from' => $this->input->post('attended_institution_from'),
      'attended_institution_to' => $this->input->post('attended_institution_to'),
      'degree_name' => $this->input->post('degree_name'),
      'graduated_from_this' => $this->input->post('graduated_from_this'),
      'graduation_date' => $this->input->post('graduation_date'),
      'have_physical_certificate' => $this->input->post('have_physical_certificate'),
      'study_mode' => $this->input->post('study_mode'),
      'address' => $this->input->post('address'),
      'city' => $this->input->post('city'),
      'state' => $this->input->post('state'),
      'zipcode' => $this->input->post('zipcode'),
      'created_at' => date('Y-m-d H:i:s')
    ];
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record added Sucessfully');
    redirect(base_url($this->input->post('retpath')));
  }
  public function updSchool()
  {
    // printArray($_POST);
    // die;
    $tbl = 'student_schools';
    $arr = [
      'country_of_institution' => $this->input->post('country_of_institution'),
      'name_of_institution' => $this->input->post('name_of_institution'),
      'level_of_education' => $this->input->post('level_of_education'),
      'primary_language_of_instruction' => $this->input->post('primary_language_of_instruction'),
      'attended_institution_from' => $this->input->post('attended_institution_from'),
      'attended_institution_to' => $this->input->post('attended_institution_to'),
      'degree_name' => $this->input->post('degree_name'),
      'graduated_from_this' => $this->input->post('graduated_from_this'),
      'graduation_date' => $this->input->post('graduation_date'),
      'have_physical_certificate' => $this->input->post('have_physical_certificate'),
      'study_mode' => $this->input->post('study_mode'),
      'address' => $this->input->post('address'),
      'city' => $this->input->post('city'),
      'state' => $this->input->post('state'),
      'zipcode' => $this->input->post('zipcode'),
    ];
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url($this->input->post('retpath')));
  }
  public function updUcat()
  {
    // printArray($_POST);
    // die;
    $tbl = 'leads';
    if ($this->input->post('ucat') == 'on') {
      $ucat = 1;
    } else {
      $ucat = 0;
    }
    $arr = [
      'ucat' => $ucat,
      'ucat_exam_date' => $this->input->post('ucat_exam_date'),
      'ucat_v_score' => $this->input->post('ucat_v_score'),
      'ucat_v_rank' => $this->input->post('ucat_v_rank'),
      'ucat_q_score' => $this->input->post('ucat_q_score'),
      'ucat_q_rank' => $this->input->post('ucat_q_rank'),
      'ucat_w_score' => $this->input->post('ucat_w_score'),
      'ucat_w_rank' => $this->input->post('ucat_w_rank'),
    ];
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url($this->input->post('retpath')));
  }
  public function updDmat()
  {
    // printArray($_POST);
    // die;
    $tbl = 'leads';
    if ($this->input->post('dmat') == 'on') {
      $dmat = 1;
    } else {
      $dmat = 0;
    }
    $arr = [
      'dmat' => $dmat,
      'dmat_exam_date' => $this->input->post('dmat_exam_date'),
      'dmat_v_score' => $this->input->post('dmat_v_score'),
      'dmat_v_rank' => $this->input->post('dmat_v_rank'),
      'dmat_q_score' => $this->input->post('dmat_q_score'),
      'dmat_q_rank' => $this->input->post('dmat_q_rank'),
      'dmat_w_score' => $this->input->post('dmat_w_score'),
      'dmat_w_rank' => $this->input->post('dmat_w_rank'),
      'dmat_ir_score' => $this->input->post('dmat_ir_score'),
      'dmat_ir_rank' => $this->input->post('dmat_ir_rank'),
      'dmat_total_score' => $this->input->post('dmat_total_score'),
      'dmat_total_rank' => $this->input->post('dmat_total_rank'),
    ];
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url($this->input->post('retpath')));
  }
  public function updSat()
  {
    // printArray($_POST);
    // die;
    $tbl = 'leads';
    if ($this->input->post('sat') == 'on') {
      $sat = 1;
    } else {
      $sat = 0;
    }
    $arr = [
      'sat' => $sat,
      'sat_exam_date' => $this->input->post('sat_exam_date'),
      'sat_reasoning_point' => $this->input->post('sat_reasoning_point'),
      'sat_subject_point' => $this->input->post('sat_subject_point'),
    ];
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url($this->input->post('retpath')));
  }

  public function updBackInfo()
  {
    // printArray($_POST);
    // die;
    $tbl = 'leads';
    $arr = [
      'refused_visa' => $this->input->post('refused_visa'),
      'valid_study_permit' => $this->input->post('valid_study_permit'),
      'visa_note' => $this->input->post('visa_note'),
    ];
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url($this->input->post('retpath')));
  }
  public function getUpdInfo()
  {
    if ($this->input->post('id')) {
      $id = $this->input->post('id');
      $student = $this->mm->getDataById($id, 'leads');
      $ns = $student->nationality == '' ? "Selected" : '';
      $countrys = $this->mm->getDataByOW('name', 'ASC', ['id !=' => '0'], 'countries');

      $output = '<div class="form-group col-md-6">
			<label class="form-label sr-onl" for="name">Name</label>
			<input type="text" class="form-control" name="name" placeholder="Enter Name" value="' . $student->name . '">
		</div>
		<div class="form-group col-md-6">
			<label class="form-label sr-onl" for="email">Email</label>
			<input type="text" class="form-control" name="email" placeholder="Enter Email" value="' . $student->email . '">
		</div>
		<div class="form-group col-md-6">
			<label class="form-label sr-onl" for="mobile">Mobile</label>
			<input type="text" class="form-control" name="mobile" placeholder="Enter Mobile" value="' . $student->mobile . '">
		</div>
		<div class="form-group col-md-6">
			<label class="form-label sr-onl" for="intrested_course">Intrested Subject/Course</label>
			<input type="text" name="intrested_course" value="' . $student->intrested_course . '" placeholder="Enter Intrested Subject/Course" class="form-control">
		</div>
		<div class="form-group col-md-6">
			<label class="form-label sr-onl" for="city">City</label>
			<input type="text" name="city" value="' . $student->city . '" placeholder="Enter Intrested Subject/Course" class="form-control">
		</div>
		<div class="form-group col-md-6">
			<label class="form-label sr-onl" for="state">State</label>
			<input type="text" name="state" value="' . $student->state . '" placeholder="Enter State" class="form-control">
		</div>
		<div class="form-group col-md-6">
			<label class="form-label sr-onl" for="neet_qualified">NEET Qualified ?</label>
			<input type="text" name="neet_qualified" value="' . $student->neet_qualified . '" placeholder="NEET Qualified Status" class="form-control">
		</div>
		<div class="form-group col-md-6">
			<label class="form-label sr-onl" for="neet_passing_year">NEET Passing Year</label>
			<input type="text" name="neet_passing_year" value="' . $student->neet_passing_year . '" placeholder="NEET Passing Year" class="form-control">
		</div>
		<div class="form-group col-md-6">
			<label class="form-label sr-onl" for="neet_result">NEET Result</label>
			<input type="text" name="neet_result" value="' . $student->neet_result . '" placeholder="NEET Result" class="form-control">
		</div>
		<div class="form-group col-md-6">
			<label class="form-label sr-onl" for="intr_result">12th Result</label>
			<input type="number" step="any" name="intr_result" value="' . $student->intr_result . '" placeholder="12th Result" class="form-control" max="100">
		</div>
    <div class="form-group col-md-6 col-sm-12">
                <label class="form-label sr-onl" for="nationality">Nationality</label>
                <select name="nationality" id="nationality" class="form-control select2">
                  <option value="" ' . $ns . '>Select</option>';


      foreach ($countrys as $c) {
        $cs = $student->nationality == $c->name ? "Selected" : '';
        $output .= '<option value="' . $c->name . '" ' . $cs . '>' . $c->name . '</option>';
      }
      $output .= '</select>
              </div>';

      echo $output;
    }
  }
  public function fetchLastUpdatedRecord()
  {
    if ($this->input->post('id')) {
      $id = $this->input->post('id');
      $row = $this->mm->getDataById($id, 'leads');
      $output = '<tr>
			<th>Name</td>
			<td>' . $row->name . '</td>
			<th>Mobile</th>
			<td>' . $row->mobile;
      if ($row->mobile != '') {
        $wcmed = ['mobile' => $row->mobile];
        $cmed = $this->mm->getCount($wcmed, 'leads');
        if ($cmed > 1) {
          $output .= '<span class="badge badge-danger">Dup</span>';
        }
      }
      $output .= '</td>
			<th>Email</td>
			<td>' . $row->email;
      if ($row->email != '') {
        $wceed = array('email' => $row->email);
        $ceed = $this->mm->getCount($wceed, 'leads');
        if ($ceed > 1) {
          $output .= '<span class="badge badge-danger">Dup</span>';
        }
      }
      $output .= '</td>
			<th>Course</td>
			<td>' . $row->intrested_course . '</td>
		</tr>
		<tr>
			<th>City</th>
			<td>' . $row->city . '</td>
			<th>State</th>
			<td>' . $row->state . '</td>
			<th>Neet Qualified ?</th>
			<td>' . $row->neet_qualified . '</td>
			<th>12th Result</th>
			<td>' . $row->intr_result . '</td>
		</tr>';

      echo $output;
    }
  }

  public function getTodayLeadCount()
  {
    $created_at = date('Y-m-d');
    $wc['created_at >='] = $created_at;
    $wc['created_at <'] = date('Y-m-d', strtotime($created_at . '+1 day'));

    echo $this->mm->getCount($wc, 'leads');
  }
  public function getLastWeekLeadCount()
  {
    $created_at = date('Y-m-d');
    $wc['created_at >='] = date('Y-m-d', strtotime($created_at . '-9 day'));
    $wc['created_at <'] = date('Y-m-d', strtotime($created_at . '+1 day'));

    echo $this->mm->getCount($wc, 'leads');
  }
  public function getLastMonthLeadCount()
  {
    $created_at = date('Y-m-d');
    $wc['created_at >='] = date('Y-m-d', strtotime($created_at . '-29 day'));
    $wc['created_at <'] = date('Y-m-d', strtotime($created_at . '+1 day'));

    echo $this->mm->getCount($wc, 'leads');
  }
  public function getTotalLeadCount()
  {
    echo $this->mm->getTotalCount('leads');
  }
  public function countLeadbyDate()
  {
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $wc['created_at >='] = $start_date;
    $wc['created_at <'] = date('Y-m-d', strtotime($end_date . '+1 day'));

    echo $this->mm->getCount($wc, 'leads');
  }

  public function countLeadbyDateWeb()
  {
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $wc['created_at >='] = $start_date;
    $wc['created_at <'] = date('Y-m-d', strtotime($end_date . '+1 day'));

    if ($_POST['value'] == 'other') {
      $notin = ['Tutelage Study'];
      echo $this->mm->countOtherLead($notin, $wc, 'leads');
    } else {
      $wc['event'] = $_POST['value'];
      echo $this->mm->getCount($wc, 'leads');
    }
  }


  public function getTodayLeadCountByWeb()
  {
    $created_at = date('Y-m-d');
    $wc['created_at >='] = $created_at;
    $wc['created_at <'] = date('Y-m-d', strtotime($created_at . '+1 day'));

    if ($_POST['value'] == 'other') {
      $notin = ['Tutelage Study'];
      echo $this->mm->countOtherLead($notin, $wc, 'leads');
    } else {
      $wc['event'] = $_POST['value'];
      echo $this->mm->getCount($wc, 'leads');
    }
  }
  public function getLastWeekLeadCountByWeb()
  {
    $created_at = date('Y-m-d');
    $wc['created_at >='] = date('Y-m-d', strtotime($created_at . '-9 day'));
    $wc['created_at <'] = date('Y-m-d', strtotime($created_at . '+1 day'));

    if ($_POST['value'] == 'other') {
      $notin = ['Tutelage Study'];
      echo $this->mm->countOtherLead($notin, $wc, 'leads');
    } else {
      $wc['event'] = $_POST['value'];
      echo $this->mm->getCount($wc, 'leads');
    }
  }
  public function getLastMonthLeadCountByWeb()
  {
    $created_at = date('Y-m-d');
    $wc['created_at >='] = date('Y-m-d', strtotime($created_at . '-29 day'));
    $wc['created_at <'] = date('Y-m-d', strtotime($created_at . '+1 day'));

    if ($_POST['value'] == 'other') {
      $notin = ['Tutelage Study'];
      echo $this->mm->countOtherLead($notin, $wc, 'leads');
    } else {
      $wc['event'] = $_POST['value'];
      echo $this->mm->getCount($wc, 'leads');
    }
  }
  public function getTotalLeadCountByWeb()
  {
    $wc['id !='] = '0';
    if ($_POST['value'] == 'other') {
      $notin = ['Tutelage Study'];
      echo $this->mm->countOtherLead($notin, $wc, 'leads');
    } else {
      $wc['event'] = $_POST['value'];
      echo $this->mm->getCount($wc, 'leads');
    }
  }


  public function updateEmpDetail()
  {
    $tbl = 'users';
    $arr = array();
    foreach ($_POST as $key => $value) {
      $arr[$key] = $value;
    }
    $done = $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    echo $done ? 'success' : 'failed';
  }
  public function addFB()
  {
    // printArray($_POST);
    // die;
    $tbl = 'user_family_backgrounds';
    $arr = array();
    foreach ($_POST as $key => $value) {
      $arr[$key] = $value;
    }
    $done = $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record added Sucessfully');
    //redirect(base_url($this->input->post('retpath')));
    echo $done ? 'success' : 'failed';
  }
  public function updFB()
  {
    // printArray($_POST);
    // die;
    $tbl = 'user_family_backgrounds';
    $arr = array();
    foreach ($_POST as $key => $value) {
      $arr[$key] = $value;
    }
    $done = $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    echo $done ? 'success' : 'failed';
  }

  public function getFBUpdInfo()
  {
    if ($this->input->post('id')) {
      $id = $this->input->post('id');
      $student = $this->mm->getDataById($id, 'user_family_backgrounds');

      $output = '<div class="form-group col-md-3 col-sm-12">
			<label class="form-label sr-onl" for="relation">Relation<span class="rqr">*</span></label>
			<select name="relation" id="relation" class="form-control select2"
				required>
				<option value="">Select</option>';

      $relations = ['Father', 'Mother', 'Brother', 'Sister', 'Spouse'];
      foreach ($relations as $c) {
        $selected = $c == $student->relation ? 'selected' : '';
        $output .= '<option value="' . $c . '" ' . $selected . '>' . $c . '</option>';
      }
      $output .= '</select>
		</div>
		<div class="form-group col-md-3 col-sm-12">
			<label class="form-label sr-onl" for="name">Name <span class="rqr">*</span></label>
			<input type="text" class="form-control" name="name" id="name" value="' . $student->name . '" placeholder="Enter Name" required>
		</div>
		<div class="form-group col-md-3 col-sm-12">
			<label class="form-label sr-onl" for="email">Email</label>
			<input type="email" class="form-control" name="email" id="email" value="' . $student->email . '" placeholder="Enter Email">
		</div>
		<div class="form-group col-md-3 col-sm-12">
			<label class="form-label sr-onl" for="mobile">Mobile</label>
			<input type="number" class="form-control" name="mobile" id="mobile" value="' . $student->mobile . '" placeholder="Enter Mobile" required>
		</div>
		<div class="form-group col-md-6 col-sm-12">
			<label class="form-label sr-onl" for="address">Address</label>
			<input type="text" class="form-control" name="address" id="address" value="' . $student->address . '" placeholder="Enter Address" >
		</div>';

      echo $output;
    }
  }

  public function AddEmpDoc()
  {
    //print_r($_POST);print_r($_FILES);die();
    $tbl = 'employee_documents';
    $arr = [
      'user_id' => $this->input->post('user_id'),
      'document_name' => $this->input->post('document_name'),
    ];
    if ($_FILES["files"]["name"] != '') {
      $fname = slugify($this->input->post('document_name')) . "_" . date("Ymd_His");
      $ext = pathinfo($_FILES["files"]["name"], PATHINFO_EXTENSION);
      $config1['upload_path'] = './uploads/empdocument/';
      $config1['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx';
      $config1['file_name'] = $fname . '.' . $ext;
      $this->load->library('upload', $config1);
      if ($this->upload->do_upload('files')) {
        $data1 = array('upload_data' => $this->upload->data());
        $arr['file_path'] = base_url('uploads/empdocument/') . $data1['upload_data']['file_name'];
        $arr['file_name'] = $data1['upload_data']['file_name'];
      } else {
        $this->session->set_flashdata('emsg', 'Corrupt file.');
        redirect(base_url($this->input->post('retpath')));
      }
    }
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url($this->input->post('retpath')));
  }
  public function viewAllCommentsListCounsellor()
  {
    $std_id = $this->input->post('std_id');
    //$std_id = $_GET['std_id'];
    $user = $this->mm->getDataById($this->session->userdata('userid'), 'users');
    $branch_id = $user->branch_id;
    $allusers = $this->mm->getAllData7(['branch_id' => $branch_id], 'users');
    $allAdmin = $this->mm->getAdmin();
    $userIds = [];
    foreach ($allusers as $row) {
      $userIds[] = $row->id;
    }
    foreach ($allAdmin as $row) {
      $userIds[] = $row->id;
    }
    $userIds = json_encode($userIds);
    $userIds = json_decode($userIds);
    $rows = $this->mm->getStdFollowuplist($userIds, $std_id);
    // printArray($rows);
    // printArray($userIds);
    // die;

    $output = '<div class="card flex-fill w-100"><div class="card-body"><ul class="timeline">';

    if ($rows != false) {
      foreach ($rows as $row) {
        $fld = getFormattedDate($row->created_at, 'd M , Y - h:i A');
        $nfd = getFormattedDate($row->followup_date, 'd M , Y');

        $output .= '<li class="timeline-item"><strong>' . $row->user_name . '</strong><strong class="text-primary" style="float:right">' . $fld . '</strong></li>';

        if (!empty($row->c_lead_status)) {
          $output .= '<li class=""><strong class="btn btn-sm btn-info">' . $row->c_lead_status . '</strong>';
        }
        if (!empty($row->c_sub_status)) {
          $output .= '&nbsp; <strong class="btn btn-sm btn-primary">' . $row->c_sub_status . '</strong></li>';
        }

        if ($row->followup_date != null) {
          $output .= '<li class="">Next Follow-up : <strong class="text-danger">' . $nfd . '</strong></li>';
        }

        $output .= '<li class=""><p>' . $row->comment . '</p></li>';
      }
    } else {
      $output .= 'No Data Found';
    }
    $output .= '</ul></div></div>';

    echo $output;
  }
}
