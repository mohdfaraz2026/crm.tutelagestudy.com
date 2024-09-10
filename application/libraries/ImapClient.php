<?php

use Webklex\PHPIMAP\ClientManager;

class ImapClient
{

  protected $client;

  public function __construct()
  {
    // Initialize the IMAP client manager
    $clientManager = new ClientManager();

    // Setup the client configuration (Gmail, Webmail, etc.)
    $this->client = $clientManager->make([
      'host'          => 'mail.britannicaoverseas.com',   // Replace with your IMAP server host
      'port'          => 993,                // Replace with your IMAP server port
      'encryption'    => 'ssl',              // Use ssl or tls
      'validate_cert' => true,               // Validate the SSL certificate
      'username'      => 'info@britannicaoverseas.com',  // Email username
      'password'      => '4hm3df4r42@#$',         // Email password
      'protocol'      => 'imap'                   // Protocol, in this case IMAP
    ]);
  }

  // public function connect()
  // {
  //   // Connect to the IMAP server
  //   $this->client->connect();
  // }
  public function connect()
  {
    try {
      // Attempt to connect to the IMAP server
      $this->client->connect();
      echo "Connected successfully to IMAP server.";
    } catch (Exception $e) {
      // If the connection fails, display the error message
      echo "Failed to connect to IMAP server: " . $e->getMessage();
      die();
    }
  }


  // public function getMessages($folder = 'INBOX')
  // {
  //   // Connect and get messages from the specified folder
  //   $this->connect();
  //   $folder = $this->client->getFolder($folder);
  //   return $folder->messages()->all()->get(); // Fetch all messages
  // }
  public function getMessages($folder = 'INBOX', $limit = 50, $page = 1)
  {
    $this->connect();
    $folder = $this->client->getFolder($folder);

    // Calculate the offset for pagination
    $offset = ($page - 1) * $limit;

    // Fetch limited number of messages with offset
    return $folder->messages()->all()->limit($limit, $offset)->get();
  }
  public function listFolders()
  {
    $this->connect();
    $folders = $this->client->getFolders();

    foreach ($folders as $folder) {
      echo 'Folder: ' . $folder->path . '<br>';
    }
  }
}
