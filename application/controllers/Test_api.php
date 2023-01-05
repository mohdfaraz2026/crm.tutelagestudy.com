<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Test_api extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->load->model('MasterModel', 'mm');
    $this->load->helper('text');
    $this->load->helper('url');
    $this->load->library('session');
  }

  function index()
  {
    $this->load->view('api_view');
  }

  function action()
  {
    if ($this->input->post('data_action')) {
      $data_action = $this->input->post('data_action');

      if ($data_action == "Delete") {
        $api_url = "http://localhost/britannica/api/delete";

        $form_data = array(
          'id'  => $this->input->post('user_id')
        );

        $client = curl_init($api_url);

        curl_setopt($client, CURLOPT_POST, true);

        curl_setopt($client, CURLOPT_POSTFIELDS, $form_data);

        curl_setopt($client, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($client);

        curl_close($client);

        echo $response;
      }

      if ($data_action == "Edit") {
        $api_url = "http://localhost/britannica/api/update";

        $form_data = array(
          'first_name'  => $this->input->post('first_name'),
          'last_name'   => $this->input->post('last_name'),
          'id'    => $this->input->post('user_id')
        );

        $client = curl_init($api_url);

        curl_setopt($client, CURLOPT_POST, true);

        curl_setopt($client, CURLOPT_POSTFIELDS, $form_data);

        curl_setopt($client, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($client);

        curl_close($client);

        echo $response;
      }

      if ($data_action == "fetch_single") {
        $api_url = "http://localhost/britannica/api/fetch_single";

        $form_data = array(
          'id'  => $this->input->post('user_id')
        );

        $client = curl_init($api_url);

        curl_setopt($client, CURLOPT_POST, true);

        curl_setopt($client, CURLOPT_POSTFIELDS, $form_data);

        curl_setopt($client, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($client);

        curl_close($client);

        echo $response;
      }

      if ($data_action == "Insert") {
        $api_url = "http://localhost/britannica/api/insert";


        $form_data = array(
          'first_name'  => $this->input->post('first_name'),
          'last_name'   => $this->input->post('last_name')
        );

        $client = curl_init($api_url);

        curl_setopt($client, CURLOPT_POST, true);

        curl_setopt($client, CURLOPT_POSTFIELDS, $form_data);

        curl_setopt($client, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($client);

        curl_close($client);

        echo $response;
      }





      if ($data_action == "fetch_all") {
        $api_url = "http://localhost/britannica/api";

        $client = curl_init($api_url);

        curl_setopt($client, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($client);

        curl_close($client);

        $result = json_decode($response);

        $output = '';

        if (count($result) > 0) {
          foreach ($result as $row) {
            $output .= '
      <tr>
       <td>' . $row->first_name . '</td>
       <td>' . $row->last_name . '</td>
       <td><butto type="button" name="edit" class="btn btn-warning btn-xs edit" id="' . $row->id . '">Edit</button></td>
       <td><button type="button" name="delete" class="btn btn-danger btn-xs delete" id="' . $row->id . '">Delete</button></td>
      </tr>

      ';
          }
        } else {
          $output .= '
     <tr>
      <td colspan="4" align="center">No Data Found</td>
     </tr>
     ';
        }

        echo $output;
      }
    }
  }
  function moveToBritannica()
  {
    if ($this->input->post('ids')) {
      $id = $this->input->post('ids');
      for ($count = 0; $count < count($id); $count++) {
        $lead = $this->mm->getDataById($id[$count], 'tbl_users');
        //$api_url = "http://localhost/britannica/api/insertLead";
        $api_url = "https://www.britannicaoverseas.com/crm/Api/insertLead";
        $form_data = array(
          'name'  => $lead->name,
          'email'  => $lead->email,
          'mobile'  => $lead->mobile,
          'father'  => $lead->father,
          'father_mobile'  => $lead->father_mobile,
          'mother'  => $lead->mother,
          'mother_mobile'  => $lead->mother_mobile,
          'intrested_subject'  => $lead->intrested_course,
          'intrested_university'  => $lead->intrested_university,
          'city'  => $lead->city,
          'state'  => $lead->state,
          'nationality'  => $lead->country,
          'home_address'  => $lead->home_address,
          'home_contact_number'  => $lead->home_contact_number,
          'passport_number'  => $lead->passport_number,
          'gender'  => $lead->gender,
          'dob'  => $lead->dob,
          'source'  => $lead->event,
          'lead_type'  => $lead->lead_type
        );

        $client = curl_init($api_url);

        curl_setopt($client, CURLOPT_POST, true);

        curl_setopt($client, CURLOPT_POSTFIELDS, $form_data);

        curl_setopt($client, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($client);

        curl_close($client);

        echo $response;
      }
    }
  }
  function moveToCoaching()
  {
    if ($this->input->post('ids')) {
      $id = $this->input->post('ids');
      for ($count = 0; $count < count($id); $count++) {
        $lead = $this->mm->getDataById($id[$count], 'tbl_users');
        $api_url = "https://www.britannicaoverseas.com/britannicacoaching/Api/insertLead";
        $form_data = array(
          'name'  => $lead->name,
          'email'  => $lead->email,
          'mobile'  => $lead->mobile,
          'father'  => $lead->father,
          'father_mobile'  => $lead->father_mobile,
          'mother'  => $lead->mother,
          'mother_mobile'  => $lead->mother_mobile,
          'intrested_course'  => $lead->intrested_course,
          'intrested_university'  => $lead->intrested_university,
          'city'  => $lead->city,
          'state'  => $lead->state,
          'country'  => $lead->country,
          'home_address'  => $lead->home_address,
          'home_contact_number'  => $lead->home_contact_number,
          'passport_number'  => $lead->passport_number,
          'gender'  => $lead->gender,
          'dob'  => $lead->dob,
          'event'  => $lead->source,
          //'lead_type'  => $lead->lead_type
          'lead_type'  => 'new'
        );
        echo json_encode($form_data, true);

        $client = curl_init($api_url);

        curl_setopt($client, CURLOPT_POST, true);

        curl_setopt($client, CURLOPT_POSTFIELDS, $form_data);

        curl_setopt($client, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($client);

        curl_close($client);

        echo $response;
      }
    }
  }
}
