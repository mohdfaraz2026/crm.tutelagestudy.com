<?php

class Fullcalendar_model extends CI_Model
{
  function fetch_all_event($userid)
  {
    $this->db->order_by('id');
    $this->db->where('userid', $userid);
    return $this->db->get('events');
  }

  function insert_event($data)
  {
    $this->db->insert('events', $data);
  }

  function update_event($data, $id)
  {
    $this->db->where('id', $id);
    $this->db->update('events', $data);
  }

  function delete_event($id)
  {
    $this->db->where('id', $id);
    $this->db->delete('events');
  }
}
