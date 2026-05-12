<?php
defined('BASEPATH') or exit('No direct script access allowed');

class MyMbbsApi extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->load->model('api_model');
    $this->load->model('MasterModel', 'mm');
    $this->load->library('form_validation');
  }

  public function index()
  {
    // Ensure we always return JSON
    $this->output->set_content_type('application/json', 'utf-8');

    // --- 1) API KEY CHECK ---
    $raw_headers = $this->input->request_headers();
    // normalize to uppercase keys
    $headers = array_change_key_case($raw_headers, CASE_UPPER);

    $valid_key = $this->config->item('api_keys')['crm_signup'] ?? null;
    $received_key = $headers['API-KEY'] ?? null;
    log_message('debug', 'My MBBS Admission - Received API KEY: ' . ($received_key ?? 'MISSING'));

    if (empty($received_key) || $received_key !== $valid_key) {
      $payload = ['success' => false, 'message' => 'Unauthorized'];
      return $this->output
        ->set_status_header(401)
        ->set_output(json_encode($payload));
    }

    // --- 2) VALIDATION SETUP ---
    // Load form_validation library if not autoloaded
    $this->load->library('form_validation');

    // Prepare POST array for validation (so we can validate once)
    $post = $this->input->post(NULL, TRUE) ?? [];

    // set data to validate (so form_validation uses $post values)
    $this->form_validation->set_data($post);

    // Validation rules
    $this->form_validation->set_rules('name', 'Name', 'trim|required|max_length[200]');
    $this->form_validation->set_rules('country_code', 'Country Code', 'trim|max_length[10]');
    // Basic phone: allow + and digits, length between 7-15
    $this->form_validation->set_rules('mobile', 'Mobile', 'trim|required|regex_match[/^\+?[0-9]{7,15}$/]');
    $this->form_validation->set_rules('email', 'Email', 'trim|valid_email|max_length[255]');

    $this->form_validation->set_rules('nationality', 'Nationality', 'trim|max_length[100]');
    $this->form_validation->set_rules('source_url', 'Source Url', 'trim|max_length[500]');
    $this->form_validation->set_rules('event', 'Event', 'trim|max_length[255]');
    $this->form_validation->set_rules('inquiry_message', 'Inquiry Message', 'trim|max_length[255]');
    $this->form_validation->set_rules('city', 'City', 'trim');
    $this->form_validation->set_rules('preferred_destination', 'Destination', 'trim');

    if ($this->form_validation->run() === false) {
      // collect validation errors in a single array
      $errors = $this->form_validation->error_array();
      $payload = [
        'success' => false,
        'message' => 'Validation failed',
        'errors' => $errors
      ];
      return $this->output
        ->set_status_header(400)
        ->set_output(json_encode($payload));
    }

    // --- 3) SANITIZE & PREPARE DATA FOR INSERT ---
    // Use the validated $post values (already XSS cleaned by input->post with TRUE param)
    $website         = trim($post['website'] ?? 'My MBBS Admission');
    $inquiry_message = trim($post['inquiry_message'] ?? '');
    $name            = (string) trim($post['name'] ?? '');
    $email_in        = trim($post['email'] ?? '');
    $email           = $email_in !== '' && filter_var($email_in, FILTER_VALIDATE_EMAIL) ? $email_in : null;
    $country_code    = trim($post['country_code'] ?? '');
    $mobile          = trim($post['country_code'] ?? '') . trim($post['mobile'] ?? '');
    $city            = $post['city'] ?? null;
    $nationality     = trim($post['nationality'] ?? '');
    $source_url     = trim($post['source_url'] ?? '');
    $event          = trim($post['event'] ?? '');
    $preferred_destination          = trim($post['preferred_destination'] ?? '');

    // Keep HTML-unsafe fields sanitized for storage/display
    $data = [
      'name'                       => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
      'email'                      => $email,
      'mobile'                     => htmlspecialchars($mobile, ENT_QUOTES, 'UTF-8'),
      'city'                       => $city,
      'nationality'                => htmlspecialchars($nationality, ENT_QUOTES, 'UTF-8'),
      'source_url'                => htmlspecialchars($source_url, ENT_QUOTES, 'UTF-8'),
      'event'                     => htmlspecialchars($event, ENT_QUOTES, 'UTF-8'),
      'website'                    => $website,
      'message'                    => $inquiry_message,
      'preferred_destination'      => $preferred_destination,
    ];

    log_message('debug', 'My MBBS Admission lead data (prepared): ' . json_encode($data));

    // --- 4) INSERT LEAD via model ---
    $this->load->model('api_model'); // ensure model loaded
    $inserted = false;
    $insert_id = null;

    try {
      // submitTSWLead should do safe insert (use CI query bindings or Active Record)
      $inserted = $this->api_model->submitTSWLead($data);
      // check insert id
      $insert_id = (int) $this->db->insert_id();
    } catch (Exception $e) {
      log_message('error', 'My MBBS Admission - DB/Model error: ' . $e->getMessage());
      $payload = ['success' => false, 'message' => 'Server error'];
      return $this->output
        ->set_status_header(500)
        ->set_output(json_encode($payload));
    }

    // --- 5) ASSIGN TO TEAMS (if configured) ---
    $assigned_team_ids = [];
    $this->load->model('mm'); // ensure mm model loaded (used in original)
    if ($inserted && $insert_id) {
      $tids = $this->mm->getTeamIdsByWhr(['automatic_asign_lead' => 1]);
      if (!empty($tids) && is_array($tids) || is_object($tids)) {
        foreach ($tids as $tid) {
          // $tid might be object or array
          $tid_id = is_object($tid) ? ($tid->id ?? null) : ($tid['id'] ?? null);
          if ($tid_id) {
            $arr = [
              'std_id' => $insert_id,
              'clr_id' => $tid_id,
              'status' => '1',
            ];
            // addData should be safe; check return if needed
            $this->mm->addData($arr, 'asigned_leads');
            $assigned_team_ids[] = $tid_id;
          }
        }
      }
    }

    // --- 6) SUCCESS RESPONSE ---
    $payload = [
      'success' => ($inserted ? true : false),
      'message' => $inserted ? 'Lead submitted' : 'Failed to submit lead',
      'insert_id' => $insert_id ?: null,
      'assigned_team_ids' => $assigned_team_ids
    ];

    $status = $inserted ? 200 : 500;
    return $this->output
      ->set_status_header($status)
      ->set_output(json_encode($payload));
  }
}
