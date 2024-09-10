<?php
defined('BASEPATH') or exit('No direct script access allowed');

class EmailController extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    // Load the custom IMAP client library
    $this->load->library('ImapClient');
  }

  public function fetchEmails($page = 1)
  {
    $limit = 10;  // Number of emails to fetch per page
    $emails = $this->imapclient->getMessages('INBOX', $limit, $page);

    $i = 1;
    foreach ($emails as $email) {
      echo 'Sr No.: ' . $i . '<br>';
      echo 'Subject: ' . $email->getSubject() . '<br>';
      echo 'From: ' . $email->getFrom()[0]->mail . '<br>';
      echo 'Message: ' . $email->getHTMLBody() . '<br><hr><br>';
      $i++;
    }

    // Create simple pagination links
    echo '<a href="' . base_url('emailcontroller/fetchemails/' . ($page - 1)) . '">Previous</a> | ';
    echo '<a href="' . base_url('emailcontroller/fetchemails/' . ($page + 1)) . '">Next</a>';
  }
  public function listEmailFolders()
  {
    $this->imapclient->listFolders();
  }
}
