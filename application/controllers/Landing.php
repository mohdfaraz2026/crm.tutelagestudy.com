<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Landing extends CI_Controller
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
    date_default_timezone_set("Asia/kolkata");
  }
  public function index()
  {
    $this->load->view('landingpage/index');
  }
  public function submitForm()
  {
    $tbl = 'leads';
    $arr = array(
      'name' => $this->input->post('name'),
      'father' => $this->input->post('father'),
      'email' => $this->input->post('email'),
      'mobile' => $this->input->post('mobile'),
      '10marks' => $this->input->post('10marks'),
      '12marks' => $this->input->post('12marks'),
      'neetscore' => $this->input->post('neetscore'),
      'city' => $this->input->post('city'),
      'state' => $this->input->post('state'),
      'intrested_course' => $this->input->post('intrested_course'),
      'comment' => $this->input->post('comment'),
      'lead_type' => 'contact-info',
      'status' => '1',
      'created_on' => date('Y-m-d H:i:s')

    );
    $this->mm->addData($arr, $tbl);
    $this->session->set_flashdata('smsg', 'Your information submitted succesflly.');
    redirect(base_url() . 'contact-information');
  }
  public function GetInfo()
  {
    $this->load->view('landingpage/get-info');
  }
  public function submitFormGetInfo()
  {
    //$tbl = 'tbl_getinfo';
    $tbl2 = 'leads';
    $arr = array(
      'name' => $this->input->post('name'),
      //'father'=>$this->input->post('father'),
      'email' => $this->input->post('email'),
      'mobile' => $this->input->post('mobile'),
      //'10marks'=>$this->input->post('10marks'),
      //'12marks'=>$this->input->post('12marks'),
      //'neetscore'=>$this->input->post('neetscore'),
      'city' => $this->input->post('city'),
      //'state'=>$this->input->post('state'),
      'intrested_course' => $this->input->post('intrested_course'),
      //'comment'=>$this->input->post('comment'),
      'lead_type' => 'get-info',
      'status' => '1',
      'created_on' => date('Y-m-d H:i:s')

    );
    //$this->mm->addData($arr,$tbl);
    $this->mm->addData($arr, $tbl2);
    $this->session->set_flashdata('smsg', 'Your information submitted successfully.');
    redirect(base_url() . 'get-info');
  }
  public function MigrationInfo()
  {
    $this->load->view('landingpage/migration-info');
  }
  public function submitFormMigrationInfo()
  {
    //$tbl = 'tbl_getinfo';
    $tbl2 = 'leads';
    $arr = array(
      'name' => $this->input->post('name'),
      //'father'=>$this->input->post('father'),
      'email' => $this->input->post('email'),
      'mobile' => $this->input->post('mobile'),
      //'10marks'=>$this->input->post('10marks'),
      //'12marks'=>$this->input->post('12marks'),
      //'neetscore'=>$this->input->post('neetscore'),
      //'city'=>$this->input->post('city'),
      //'state'=>$this->input->post('state'),
      //'intrested_course'=>$this->input->post('intrested_course'),
      'comment' => $this->input->post('comment'),
      'persuing_country' => $this->input->post('persuing_country'),
      'lead_type' => 'migration-info',
      'status' => '1',
      'created_on' => date('Y-m-d H:i:s')

    );
    //$this->mm->addData($arr,$tbl);
    $this->mm->addData($arr, $tbl2);
    $this->session->set_flashdata('smsg', 'Your information submitted successfully.');
    redirect(base_url() . 'migration-info');
  }
}
