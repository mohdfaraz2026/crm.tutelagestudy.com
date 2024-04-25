<?php
defined('BASEPATH') or exit('No direct script access allowed');

class StatusLeadTypes extends CI_Controller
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
  public function leadtype()
  {
    $data['departments'] = $this->mm->getAllData('lead_departments');
    $tbl = 'lead_department_leadtypes';
    $whr = ['id !=' => 0];
    $data['leadtype'] = $this->mm->getAllDataByWO('position', 'ASC', $whr,  $tbl);
    if ($this->uri->segment(4) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(5), $tbl);
    }
    $this->load->view('admin/header', $data);
    $this->load->view('admin/lead-types');
    $this->load->view('admin/footer');
  }
  public function addleadtype()
  {
    $tbl = 'lead_department_leadtypes';
    $chk = $this->mm->getCount(['name' => $this->input->post('name'), 'department_id' => $this->input->post('department_id')], $tbl);
    $arr = [
      'name' => $this->input->post('name'),
      'slug' => slugify($this->input->post('name')),
      'department_id' => $this->input->post('department_id'),
      'status' => '1',
    ];
    if ($chk == 0) {
      $this->mm->addData($arr, $tbl);
      $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    } else {
      $this->session->set_flashdata('emsg', 'Record already exist.');
    }
    redirect(base_url('admin/status/lead-types'));
  }
  public function updateleadtype()
  {
    $tbl = 'lead_department_leadtypes';
    $arr = [
      'name' => $this->input->post('name'),
      'slug' => slugify($this->input->post('name')),
      'department_id' => $this->input->post('department_id'),
    ];
    $chk = $this->mm->getCount(['name' => $this->input->post('name'), 'department_id' => $this->input->post('department_id'), 'id !=' => $this->input->post('id')], $tbl);

    if ($chk == 0) {
      $this->mm->updateData($arr, $this->input->post('id'), $tbl);
      $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    } else {
      $this->session->set_flashdata('emsg', 'Record already exist.');
    }
    redirect(base_url('admin/status/lead-types'));
  }
  public function deleteleadtype()
  {
    $tbl = 'lead_department_leadtypes';
    $id = $this->uri->segment('3');
    $res = $this->mm->deleteData($id, $tbl);
    $this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
    redirect(base_url('admin/status/lead-types'));
  }
}
