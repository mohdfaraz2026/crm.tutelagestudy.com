<?php
defined('BASEPATH') or exit('No direct script access allowed');

class LeadUpdateController extends CI_Controller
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
    $data['fields'] = ['City' => 'city', 'State' => 'state', 'Nationality' => 'nationality', 'Source' => 'event', 'Program' => 'intrested_course', 'University' => 'intrested_university', 'Neet Status' => 'neet_qualified'];
    $data['sources'] = $this->mm->getByWOG(['event !=' => ''], 'event', 'ASC', 'leads', 'event');
    $data['cities'] = $this->mm->getByWOG(['city !=' => ''], 'city', 'ASC', 'leads', 'city');
    $this->load->view('admin/header', $data);
    $this->load->view('admin/update-leads-by-field');
    $this->load->view('admin/footer');
  }
  public function getOldDataList()
  {
    $field = $this->input->post('field');
    $data = $this->mm->getByWOG([$field . ' !=' => ''], $field, 'ASC', 'leads', $field);
    $output = '<option value="">Select</option>';
    foreach ($data as $row) {
      $output .= '<option value="' . $row->$field . '">' . $row->$field . '</option>';
    }
    echo $output;
  }
  public function update_leads()
  {
    $field = $this->input->post('field');
    // Get form data
    $old = $this->input->post('old'); // This will be an array

    // Convert array to comma-separated string
    $source_old_string = implode(',', $old);

    $new = $this->input->post('new');

    // Update leads table where event IN old
    $this->db->where_in($field, $old);
    $this->db->update('leads', array($field => $new));

    // Get the number of updated leads
    $updated_leads = $this->db->affected_rows();

    // Return the number of updated leads
    echo $updated_leads;
  }
}
