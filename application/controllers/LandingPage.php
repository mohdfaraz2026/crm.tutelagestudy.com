<?php
defined('BASEPATH') or exit('No direct script access allowed');

class LandingPage extends CI_Controller
{

  function __construct()
  {
    parent::__construct();
    $this->load->model('MasterModel', 'mm');
    $this->load->library('pagination');
    $this->load->helper('text');
    $this->load->library('form_validation');
    date_default_timezone_set('Asia/Kolkata');
  }

  public function index()
  {
    $tbl = 'universities';
    $whr = array('website' => site_var);
    $data['universities'] = $this->mm->getAllData7($whr, $tbl);
    $this->load->view('landing/webnar/index', $data);
  }
  public function Register()
  {
    //print_r($_POST);die;
    $tbl = 'leads';
    $arr = array(
      'name' => $this->input->post('name'),
      'email' => $this->input->post('email'),
      'mobile' => $this->input->post('mobile'),
      'intrested_university' => $this->input->post('mx_Country'),
      'dayslot' => $this->input->post('dayslot'),
      'timeslot' => $this->input->post('timeslot'),
      'message' => $this->input->post('message'),
      'source' => 'webnar',
      'created_on' => date('Y-m-d H:i:s')
    );
    if ($this->mm->addData($arr, $tbl) == true) {
      $name = $this->input->post('name');
      $email = $this->input->post('email');
      $mobile = $this->input->post('mobile');
      if (!empty($this->input->post('email'))) {
        // send mail
        $config = array(
          'mailtype' => 'html',
          'charset'  => 'utf-8',
          'priority' => '1'
        );
        //$message=$message;
        $bodyMsg = '<p style="font-size:14px;font-weight:normal;margin-bottom:10px;margin-top:0;">New registeration.</p>';
        $delimeter = $name . "<br>" . $email . "<br>" . $mobile;
        $dataMail = array('topMsg' => 'Hi Team', 'bodyMsg' => $bodyMsg, 'thanksMsg' => 'Details,', 'delimeter' => $delimeter);

        $this->email->initialize($config);
        $this->email->from($email, $name);
        $this->email->to("amanahlawat1918@gmail.com");
        $this->email->to("farazahmad280@gmail.com");
        $this->email->subject('New registeration');
        $message = $this->load->view('mailTemplate/enquiryForm', $dataMail, TRUE);
        $this->email->message($message);
        $this->email->send();

        // confirm mail
        $bodyMsg = '<p style="font-size:14px;font-weight:normal;margin-bottom:10px;margin-top:0;">Thank you for registeration.We will contact you soon.</p>';
        $dataMail = array('topMsg' => 'Hi ' . $name, 'bodyMsg' => $bodyMsg, 'thanksMsg' => 'Best regards,', 'delimeter' => 'LV-Overseas');

        $this->email->initialize($config);
        $this->email->from("info@educationmalaysia.in", "Get Invite");
        $this->email->to($email);
        $this->email->subject('Successfully registered.');
        $message = $this->load->view('mailTemplate/enquiryForm', $dataMail, TRUE);
        $this->email->message($message);
        $this->email->send();
      }
      $this->session->set_flashdata('smsg', 'Successfully registered.');
      redirect(base_url('schedule-webinar'));
    }
  }
  public function addUD()
  {
    //print_r($_POST);die;
    $tbl = 'leads';
    $arr = array(
      'name' => $this->input->post('name'),
      'email' => $this->input->post('email'),
      'mobile' => $this->input->post('mobile'),
      'intrested_university' => $this->input->post('intrested_university'),
      'intrested_subject' => 'MBBS in malaysia',
      'father' => $this->input->post('father'),
      'hs_result' => $this->input->post('hs_result'),
      'intr_result' => $this->input->post('intr_result'),
      'neet_score' => $this->input->post('neet_score'),
      'city' => $this->input->post('city'),
      'state' => $this->input->post('state'),
      'message' => $this->input->post('message'),
      'source' => 'delegate',
      'created_on' => date('Y-m-d H:i:s')
    );
    if ($this->mm->addData($arr, $tbl) == true) {
      $name = $this->input->post('name');
      $email = $this->input->post('email');
      $mobile = $this->input->post('mobile');
      if (!empty($this->input->post('email'))) {
        // send mail
        $config = array(
          'mailtype' => 'html',
          'charset'  => 'utf-8',
          'priority' => '1'
        );
        //$message=$message;
        $bodyMsg = '<p style="font-size:14px;font-weight:normal;margin-bottom:10px;margin-top:0;">New registeration.</p>';
        $delimeter = $name . "<br>" . $email . "<br>" . $mobile;
        $dataMail = array('topMsg' => 'Hi Team', 'bodyMsg' => $bodyMsg, 'thanksMsg' => 'Details,', 'delimeter' => $delimeter);

        $this->email->initialize($config);
        $this->email->from($email, $name);
        $this->email->to("amanahlawat1918@gmail.com");
        $this->email->to("farazahmad280@gmail.com");
        $this->email->subject('New Enquiry');
        $message = $this->load->view('mailTemplate/enquiryForm', $dataMail, TRUE);
        $this->email->message($message);
        $this->email->send();

        // confirm mail
        $bodyMsg = '<p style="font-size:14px;font-weight:normal;margin-bottom:10px;margin-top:0;">Thank you for registeration.We will contact you soon.</p>';
        $dataMail = array('topMsg' => 'Hi ' . $name, 'bodyMsg' => $bodyMsg, 'thanksMsg' => 'Best regards,', 'delimeter' => 'LV-Overseas');

        $this->email->initialize($config);
        $this->email->from("info@educationmalaysia.in", "Education Malaysia");
        $this->email->to($email);
        $this->email->subject('Successfully registered.');
        $message = $this->load->view('mailTemplate/enquiryForm', $dataMail, TRUE);
        $this->email->message($message);
        $this->email->send();
      }
      //$this->session->set_flashdata('smsg', 'Successfully registered.');
      //redirect(base_url('schedule-webinar'));
    }
  }

  public function deligate()
  {
    $tbl = 'universities';
    $whr = array('website' => site_var);
    $data['universities'] = $this->mm->getAllData7($whr, $tbl);
    $this->load->view('landing/deligate/index1', $data);
  }
  public function mbbsmalaysia()
  {
    $this->load->view('dynamiclandingpage/index');
  }
}
