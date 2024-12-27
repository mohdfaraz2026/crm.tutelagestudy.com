<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Welcome extends CI_Controller
{

  function __construct()
  {
    parent::__construct();
    $this->load->helper('text');
    $this->load->helper('url');
  }
  public function index()
  {
    $this->load->view('index');
  }

  public function hashAllPasswords()
  {

    $users = $this->db->get('users')->result();

    foreach ($users as $user) {
      // Hash the plain-text password
      $hashedPassword = password_hash($user->password_copy, PASSWORD_BCRYPT);

      // Update the password in the database
      $this->db->where('id', $user->id);
      $this->db->update('users', ['password' => $hashedPassword]);
    }

    echo "All passwords have been hashed successfully!";
  }
}
