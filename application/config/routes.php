<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
//ADMIN
$route['admin/leads'] = 'AdminStudentLeads/leads';
$route['admin/leads/(:any)'] = 'AdminStudentLeads/leads/$1';
$route['admin/leads/(:any)/(:any)'] = 'AdminStudentLeads/leads/$1/$2';
$route['admin/leads-details'] = 'Admin/leadStatics';
$route['admin/lead-dashboard/(:any)'] = 'Admin/leadStaticsDetails/$1';
$route['admin/status/lead-types'] = 'StatusLeadTypes/leadtype';
$route['admin/status/lead-types/update/(:num)'] = 'StatusLeadTypes/leadtype';

// AFTER REMOVE LEADTYPE
$route['admin/lead/departments'] = 'AdminLeads/Departments';
//$route['ad/leads'] = 'AdminLeads/leads';
$route['ad/leads/(:num)'] = 'AdminLeads/leads/$1';
$route['ad/leads/(:any)/(:any)'] = 'AdminLeads/leads/$1/$2';

$route['admin/bulk-lead-management'] = 'BulkLeadManagementController/index';
$route['admin/update-leads'] = 'LeadUpdateController/index';
$route['admin/delete-leads'] = 'LeadDeleteController/index';

// Agent
$route['agent-login'] = 'AgentLogin/login';
$route['agent-signup'] = 'AgentLogin/Signup';
$route['register'] = 'AgentLogin/Register';
$route['thankyou'] = 'AgentLogin/Thankyou';
$route['signin'] = 'AgentLogin/signin';
$route['logout'] = 'AgentLogin/Logout';
$route['contact-details'] = 'Agent/ContactDetail';
$route['agent-documents'] = 'Agent/AgentDocument';
$route['brochure-request'] = 'Agent/BrochureRequest';
$route['downloads'] = 'Agent/Downloads';
$route['your-students'] = 'Agent/AgentStudent';

//EMPLOYEE
$route['employee-login'] = 'EmployeeLogin/login';
$route['employee-logout'] = 'EmployeeLogin/logout';
$route['employee-dashboard'] = 'Employe/index';
$route['employee-profile'] = 'Employe/Profile';
$route['employee-task'] = 'Employe/Task';
$route['employee-report'] = 'Employe/report';
$route['employee-report/(:any)/(:any)'] = 'Employe/report/$1/$2';
$route['asign-task/(:any)/(:any)'] = 'Employe/asignTask/$1/$2';
$route['asign-task/(:any)'] = 'Employe/asignTask/$1';
$route['asign-task'] = 'Employe/asignTask';

//COUNSELLOR
$route['counsellor/track/comments'] = 'Counsellor/TrackComment';
$route['counsellor/add-leads'] = 'Counsellor/addLeads';
$route['counsellor-task'] = 'Counsellor/Task';
$route['counsellor-report'] = 'Counsellor/report';
$route['counsellor-report/(:any)/(:any)'] = 'Counsellor/report/$1/$2';

$route['counsellor/leads-details'] = 'Counsellor/leadStatics';
$route['user/lead-dashboard/(:any)'] = 'Counsellor/leadStaticsDetails/$1';

// AFTER LEAD TYPE REMOVE
$route['stafff/leads'] = 'StaffLeads/leads';
$route['stafff/leads/(:any)'] = 'StaffLeads/leads/$1';
$route['stafff/leads/(:any)/(:any)'] = 'StaffLeads/leads/$1/$2';
$route['leads/departments'] = 'StaffLeads/Departments';

// AFTER LEAD TYPE REMOVE
$route['user/leads'] = 'UserLeadController/leads';
$route['user/leads/(:any)'] = 'UserLeadController/leads/$1';
$route['user/leads/(:any)/(:any)'] = 'UserLeadController/leads/$1/$2';
//$route['leads/departments'] = 'UserLeadController/Departments';

$route['c/chat'] = 'Counsellor/Chats';
$route['c/unlock-chat'] = 'Counsellor/viewUnlockChat';
$route['c/l/unlock-chat'] = 'Counsellor/UnlockChat';
$route['c/lock'] = 'Counsellor/lockChat';

//FRANCHISE

// BEFORE LEAD TYPE REMOVE
$route['franchise/add-leads'] = 'Franchise/addLeads';
// $route['franchise/leads'] = 'FranchiseStudentLeads/leads';
// $route['franchise/leads/(:any)'] = 'FranchiseStudentLeads/leads/$1';
// $route['franchise/leads/(:any)/(:any)'] = 'FranchiseStudentLeads/leads/$1/$2';


$route['franchise/track/comments'] = 'Franchise/TrackComment';
$route['franchise-task'] = 'Franchise/task';
$route['franchise-report'] = 'Franchise/report';
$route['franchise-report/(:any)/(:any)'] = 'Franchise/report/$1/$2';

// AFTER LEAD TYPE REMOVE
$route['franchisee/departments'] = 'FranchiseLeads/Departments';
$route['franchisee/leads'] = 'FranchiseLeads/leads';
$route['franchisee/leads/(:any)'] = 'FranchiseLeads/leads/$1';
$route['franchisee/leads/(:any)/(:any)'] = 'FranchiseLeads/leads/$1/$2';

//LANDING
$route['contact-information'] = 'Landing/index';
$route['get-info'] = 'Landing/GetInfo';
$route['migration-info'] = 'Landing/MigrationInfo';

$route['admin-login'] = 'AdminLogin/login';
$route['counsellor-login'] = 'CounsellorLogin/login';
$route['franchise-login'] = 'FranchiseLogin/login';

$route['to-do-list'] = 'Common/todolist';
$route['to-do-list/(:any)'] = 'Common/todolist/$1';

$route['application-track'] = 'Admin/AppTrackStudent';
$route['application-track-profile'] = 'Admin/AppTrackStudentProfile';
$route['application-track-profile/(:any)'] = 'Admin/AppTrackStudentProfile/$1';
$route['application-track/(:any)/(:any)'] = 'Admin/AppTrackStudent/$1/$2';
$route['employees'] = 'Admin/Employees';
$route['employees/(:any)'] = 'Admin/Employees/$1';
$route['employees/(:any)/(:any)'] = 'Admin/Employees/$1/$2';
$route['employee/(:any)'] = 'Admin/Employee/$1';
$route['employee'] = 'Admin/Employee';

// API
$route['api/my-mbbs'] = 'MyMbbsApi/index';


$route['default_controller'] = 'Welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
