<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Fullcalendar extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->load->model('fullcalendar_model');
  }

  function index()
  {
    $this->load->view('fullcalendar');
  }

  function load()
  {
    if (isset($_SESSION['adminLoggedIn'])) {
      //$userid = 'admin';
      $userid = $this->session->userdata('userid');
    } else {
      $userid = $this->session->userdata('userid');
    }
    $event_data = $this->fullcalendar_model->fetch_all_event($userid);
    foreach ($event_data->result_array() as $row) {
      $data[] = array(
        'id'  =>  $row['id'],
        'title'  =>  $row['title'],
        'start'  =>  $row['start_event'],
        'end'  =>  $row['end_event']
      );
    }
    echo json_encode($data);
  }

  function insert()
  {
    if (isset($_SESSION['adminLoggedIn'])) {
      //$userid = 'admin';
      $userid = $this->session->userdata('userid');
    } else {
      $userid = $this->session->userdata('userid');
    }
    if ($this->input->post('title')) {
      $data = array(
        'userid'    =>  $userid,
        'title'    =>  $this->input->post('title'),
        'start_event' =>  $this->input->post('start'),
        'end_event'  =>  $this->input->post('end')
      );
      $this->fullcalendar_model->insert_event($data);
    }
  }

  function update()
  {
    if ($this->input->post('id')) {
      $data = array(
        'title'      =>  $this->input->post('title'),
        'start_event'  =>  $this->input->post('start'),
        'end_event'    =>  $this->input->post('end')
      );

      $this->fullcalendar_model->update_event($data, $this->input->post('id'));
    }
  }

  function delete()
  {
    if ($this->input->post('id')) {
      $this->fullcalendar_model->delete_event($this->input->post('id'));
    }
  }
}
