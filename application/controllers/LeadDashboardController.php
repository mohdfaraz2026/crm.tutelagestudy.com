<?php
defined('BASEPATH') or exit('No direct script access allowed');

class LeadDashboardController extends CI_Controller
{

  function __construct()
  {
    parent::__construct();
    $this->load->model('MasterModel', 'mm');
    $this->load->helper('text');
    $this->load->library('csvimport');
    $this->load->library('email');
    date_default_timezone_set("Asia/kolkata");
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

    $wc['website'] = $_POST['value'];
    echo $this->mm->getCount($wc, 'leads');
  }


  public function getTodayLeadCountByWeb()
  {
    $created_at = date('Y-m-d');
    $wc['created_at >='] = $created_at;
    $wc['created_at <'] = date('Y-m-d', strtotime($created_at . '+1 day'));

    $wc['website'] = $_POST['value'];
    echo $this->mm->getCount($wc, 'leads');
  }
  public function getLastWeekLeadCountByWeb()
  {
    $created_at = date('Y-m-d');
    $wc['created_at >='] = date('Y-m-d', strtotime($created_at . '-9 day'));
    $wc['created_at <'] = date('Y-m-d', strtotime($created_at . '+1 day'));

    $wc['website'] = $_POST['value'];
    echo $this->mm->getCount($wc, 'leads');
  }
  public function getLastMonthLeadCountByWeb()
  {
    $created_at = date('Y-m-d');
    $wc['created_at >='] = date('Y-m-d', strtotime($created_at . '-29 day'));
    $wc['created_at <'] = date('Y-m-d', strtotime($created_at . '+1 day'));

    $wc['website'] = $_POST['value'];
    echo $this->mm->getCount($wc, 'leads');
  }
  public function getTotalLeadCountByWeb()
  {
    $wc['id !='] = '0';
    $wc['website'] = $_POST['value'];
    echo $this->mm->getCount($wc, 'leads');
  }








  public function getLastYearLeadCount()
  {
    // Get the current date
    $created_at = date('Y-m-d');

    // Calculate the first day of the current year
    $first_day_of_year = date('Y') . '-01-01';

    // Set the condition for leads from the first day of the current year to today
    $wc['created_at >='] = $first_day_of_year;
    $wc['created_at <'] = date('Y-m-d', strtotime($created_at . '+1 day'));

    // Output the lead count
    echo $this->mm->getCount($wc, 'leads');
  }






  public function countLeadbyDateOther()
  {
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $notin = ['MYS', 'IND', 'BRI', 'CAN', 'DEU'];

    $wc['created_at >='] = $start_date;
    $wc['created_at <'] = date('Y-m-d', strtotime($end_date . '+1 day'));

    echo $this->mm->countOtherLead($notin, $wc, 'leads');
  }

  public function getLastYearLeadCountByWeb()
  {
    $created_at = date('Y-m-d');

    // Calculate the first day of the current year
    $first_day_of_year = date('Y') . '-01-01';

    // Set the condition for leads from the first day of the current year to today
    $wc['created_at >='] = $first_day_of_year;

    $wc['created_at <'] = date('Y-m-d', strtotime($created_at . '+1 day'));

    if ($_POST['value'] == 'other') {
      $notin = ['MYS', 'IND', 'BRI', 'CAN', 'DEU'];
      echo $this->mm->countOtherLead($notin, $wc, 'leads');
    } else {
      $wc['website'] = $_POST['value'];
      echo $this->mm->getCount($wc, 'leads');
    }
  }

  public function getLeadCountBySource()
  {
    $event = $this->input->post('event');
    $website = strtoupper($this->input->post('website'));

    $data = [];

    // Get today's date
    $today = date('Y-m-d');
    $this_week_start = date('Y-m-d', strtotime('monday this week'));
    $last_week_start = date('Y-m-d', strtotime('monday last week'));
    $last_week_end = date('Y-m-d', strtotime('sunday last week'));
    $first_day_of_this_month = date('Y-m-01');
    $first_day_of_last_month = date('Y-m-01', strtotime('-1 month'));
    $last_day_of_last_month = date('Y-m-t', strtotime('-1 month'));
    $first_day_of_this_year = date('Y') . '-01-01';
    $first_day_of_last_year = date('Y', strtotime('-1 year')) . '-01-01';
    $last_day_of_last_year = date('Y', strtotime('-1 year')) . '-12-31';

    // Query for each time period
    $data['today'] = $this->mm->getCount(['event' => $event, 'website' => $website, 'DATE(created_at)' => $today], 'leads');

    $data['thisWeek'] = $this->mm->getCount(['event' => $event, 'website' => $website, 'created_at >=' => $this_week_start, 'created_at <=' => $today], 'leads');

    $data['lastWeek'] = $this->mm->getCount(['event' => $event, 'website' => $website, 'created_at >=' => $last_week_start, 'created_at <=' => $last_week_end], 'leads');

    $data['thisMonth'] = $this->mm->getCount(['event' => $event, 'website' => $website, 'created_at >=' => $first_day_of_this_month, 'created_at <=' => $today], 'leads');

    $data['lastMonth'] = $this->mm->getCount(['event' => $event, 'website' => $website, 'created_at >=' => $first_day_of_last_month, 'created_at <=' => $last_day_of_last_month], 'leads');

    $data['thisYear'] = $this->mm->getCount(['event' => $event, 'website' => $website, 'created_at >=' => $first_day_of_this_year, 'created_at <=' => $today], 'leads');

    $data['lastYear'] = $this->mm->getCount(['event' => $event, 'website' => $website, 'created_at >=' => $first_day_of_last_year, 'created_at <=' => $last_day_of_last_year], 'leads');

    $data['totalSourceLeads'] = $this->mm->getCount(['event' => $event, 'website' => $website], 'leads');

    // Return the data as JSON
    echo json_encode($data);
  }
  public function getLeadsTrendData()
  {
    $website = strtoupper($this->input->post('website'));
    $startDate = $this->input->post('startDate');  // Assume startDate and endDate are passed from the frontend
    $endDate = $this->input->post('endDate');

    $data = [];

    // Query leads by date range, assuming you have a `created_at` field
    $this->db->select('DATE(created_at) as date, COUNT(*) as total_leads');
    $this->db->from('leads');
    $this->db->where('website', $website);
    $this->db->where('created_at >=', $startDate);
    $this->db->where('created_at <=', $endDate);
    $this->db->group_by('DATE(created_at)');
    $this->db->order_by('DATE(created_at)', 'ASC');
    $query = $this->db->get();

    $result = $query->result();

    // Format data to send back
    foreach ($result as $row) {
      $data['dates'][] = $row->date;
      $data['leads'][] = $row->total_leads;
    }

    echo json_encode($data);
  }
  public function getLeadsBySourceData()
  {
    $website = strtoupper($this->input->post('website'));

    $data = [];

    // Query to count leads by event
    $this->db->select('event, COUNT(*) as total_leads');
    $this->db->from('leads');
    $this->db->where('website', $website);
    $this->db->group_by('event');
    $this->db->order_by('total_leads', 'DESC');
    $query = $this->db->get();

    $result = $query->result();

    // Format the data to be returned as JSON
    foreach ($result as $row) {
      $data['sources'][] = $row->event; // Source names
      $data['leads'][] = $row->total_leads; // Lead counts for each event
    }

    echo json_encode($data);
  }
  public function getLeadsByWebsiteData()
  {
    $data = [];

    // Query to count leads by website
    $this->db->select('website, COUNT(*) as total_leads');
    $this->db->from('leads');
    $this->db->group_by('website');
    $this->db->order_by('total_leads', 'DESC');
    $query = $this->db->get();

    $result = $query->result();

    // Format the data to be returned as JSON
    foreach ($result as $row) {
      $data['websites'][] = $row->website; // Website names
      $data['leads'][] = $row->total_leads; // Lead counts for each website
    }

    echo json_encode($data);
  }
  public function getLeadComparisonData()
  {
    $website = strtoupper($this->input->post('website'));

    // This month and today
    $first_day_of_this_month = date('Y-m-01');
    $today = date('Y-m-d');

    // Last month
    $first_day_of_last_month = date('Y-m-01', strtotime('-1 month'));
    $last_day_of_last_month = date('Y-m-t', strtotime('-1 month'));

    // This year
    $first_day_of_this_year = date('Y') . '-01-01';

    // Last year
    $first_day_of_last_year = date('Y', strtotime('-1 year')) . '-01-01';
    $last_day_of_last_year = date('Y', strtotime('-1 year')) . '-12-31';

    // Query for this month
    $this_month_leads = $this->mm->getCount([
      'website' => $website,
      'created_at >=' => $first_day_of_this_month,
      'created_at <=' => $today
    ], 'leads');

    // Query for last month
    $last_month_leads = $this->mm->getCount([
      'website' => $website,
      'created_at >=' => $first_day_of_last_month,
      'created_at <=' => $last_day_of_last_month
    ], 'leads');

    // Query for this year
    $this_year_leads = $this->mm->getCount([
      'website' => $website,
      'created_at >=' => $first_day_of_this_year,
      'created_at <=' => $today
    ], 'leads');

    // Query for last year
    $last_year_leads = $this->mm->getCount([
      'website' => $website,
      'created_at >=' => $first_day_of_last_year,
      'created_at <=' => $last_day_of_last_year
    ], 'leads');

    // Calculate percentage difference for months
    $percentage_change_month = 0;
    if ($last_month_leads > 0) {
      $percentage_change_month = (($this_month_leads - $last_month_leads) / $last_month_leads) * 100;
    }

    // Calculate percentage difference for years
    $percentage_change_year = 0;
    if ($last_year_leads > 0) {
      $percentage_change_year = (($this_year_leads - $last_year_leads) / $last_year_leads) * 100;
    }

    // Return the data as JSON
    echo json_encode([
      'thisMonthLeads' => $this_month_leads,
      'lastMonthLeads' => $last_month_leads,
      'percentageChangeMonth' => $percentage_change_month,
      'thisYearLeads' => $this_year_leads,
      'lastYearLeads' => $last_year_leads,
      'percentageChangeYear' => $percentage_change_year
    ]);
  }
  public function getMonthWiseLeadData()
  {
    $website = strtoupper($this->input->post('website'));

    // Start from January of the current year
    $year = date('Y');
    $data = [];
    $previous_month_leads = 0; // To store the leads of the previous month

    // Loop through each month of the current year
    for ($month = 1; $month <= 12; $month++) {
      // Get the first and last day of the month
      $first_day = date('Y-m-01', strtotime("$year-$month"));
      $last_day = date('Y-m-t', strtotime("$year-$month"));

      // Query to get the lead count for the current month
      $month_leads = $this->mm->getCount([
        'website' => $website,
        'created_at >=' => $first_day,
        'created_at <=' => $last_day
      ], 'leads');

      // Calculate the percentage change compared to the previous month
      $percentage_change = 0;
      if ($previous_month_leads > 0) {
        $percentage_change = (($month_leads - $previous_month_leads) / $previous_month_leads) * 100;
      }

      // Add the data for the current month to the result array
      $data[] = [
        'month' => date('F', strtotime("$year-$month")),  // Get month name
        'leads' => $month_leads,
        'percentageChange' => $percentage_change
      ];

      // Update the previous month's lead count
      $previous_month_leads = $month_leads;
    }

    // Return the month-wise data as JSON
    echo json_encode($data);
  }
  public function getYearWiseLeadDataBySource()
  {
    // Get the data passed from AJAX
    $sources = $this->input->post('sources');  // Should be an array
    $website = strtoupper($this->input->post('website'));  // Should be a string, converting to uppercase

    // Check if sources or website are missing
    if (!$sources || !$website) {
      echo json_encode(['error' => 'Sources or Website not provided']);
      return;
    }

    // Get the current year and previous 3 years
    $current_year = date('Y');
    $years = [$current_year, $current_year - 1, $current_year - 2, $current_year - 3];

    $data = [];

    // Loop through each event
    foreach ($sources as $event) {
      $source_data = ['event' => $event];  // Initialize array with event name
      $previous_year_leads = 0;

      // Loop through each year
      foreach ($years as $year) {
        // Define first and last day of the year
        $first_day_of_year = "$year-01-01";
        $last_day_of_year = "$year-12-31";

        // Fetch leads count for the given year, event, and website
        $year_leads = $this->mm->getCount([
          'event' => $event,
          'website' => $website,
          'created_at >=' => $first_day_of_year,
          'created_at <=' => $last_day_of_year
        ], 'leads');

        if ($year_leads === false) {
          echo json_encode(['error' => 'Error fetching leads for event: ' . $event . ' in year: ' . $year]);
          return;
        }

        // Calculate percentage change from the previous year
        $percentage_change = ($previous_year_leads > 0) ? (($year_leads - $previous_year_leads) / $previous_year_leads) * 100 : 0;

        // Store data for this event and year
        $source_data[$year] = [
          'leads' => $year_leads,
          'percentageChange' => round($percentage_change, 2)  // Round the percentage change
        ];

        // Set the current year leads as previous for next iteration
        $previous_year_leads = $year_leads;
      }

      // Add the event data to the result array
      $data[] = $source_data;
    }

    // Return the data as JSON
    if (empty($data)) {
      echo json_encode(['error' => 'No data found']);
    } else {
      echo json_encode($data);
    }
  }
}
