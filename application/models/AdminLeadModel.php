<?php

defined('BASEPATH') or exit('No direct script access allowed');

class AdminLeadModel extends CI_Model
{
  public function getLeadsBySearch($oc, $ov, $limit, $start, $department_id, $key)
  {
    $this->db->select('leads.*');
    $this->db->from('leads');
    $this->db->join('lead_types', 'lead_types.slug = leads.lead_type');
    $this->db->where('leads.trash', 0);
    $this->db->where('lead_types.department_id', $department_id);
    $this->db->group_start();
    $this->db->like('leads.name', $key);
    $this->db->or_like('leads.email', $key);
    $this->db->or_like('leads.mobile', $key);
    $this->db->or_like('leads.id', $key);
    $this->db->group_end();
    $this->db->order_by('leads.' . $oc, $ov);
    $this->db->limit($limit, $start);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function CountLeadsBySearch($department_id, $key)
  {
    $this->db->select('leads.*');
    $this->db->from('leads');
    $this->db->where('leads.trash', 0);
    $this->db->join('lead_types', 'lead_types.slug = leads.lead_type');
    $this->db->where('lead_types.department_id', $department_id);
    $this->db->group_start();
    $this->db->like('leads.name', $key);
    $this->db->or_like('leads.email', $key);
    $this->db->or_like('leads.mobile', $key);
    $this->db->or_like('leads.id', $key);
    $this->db->group_end();
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }
  public function getLeadsByCondition__OLD($oc, $ov, $limit, $start, $wd, $clr_id = null)
  {
    $this->db->select('leads.*');
    $this->db->from('leads');
    if ($clr_id != null) {
      $this->db->join('asigned_leads', 'asigned_leads.std_id = leads.id');
      $this->db->where('asigned_leads.clr_id', $clr_id);
    }
    $this->db->order_by('leads.' . $oc, $ov);
    foreach ($wd as $key => $value) {
      $this->db->where('leads.' . $key, $value);
    }
    $this->db->limit($limit, $start);
    $this->db->where('leads.trash', 0);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function CountLeadsByCondition__OLD($wd, $clr_id = null)
  {
    $this->db->select('leads.*');
    $this->db->from('leads');
    if ($clr_id != null) {
      $this->db->join('asigned_leads', 'asigned_leads.std_id = leads.id');
      $this->db->where('asigned_leads.clr_id', $clr_id);
    }
    foreach ($wd as $key => $value) {
      $this->db->where('leads.' . $key, $value);
    }
    $this->db->where('leads.trash', 0);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }
  public function getLeadsByCondition($oc, $ov, $limit, $start, $wd2, $mode, $clr_id = null, $wd = null)
  {
    $this->db->select('leads.*');
    $this->db->from('leads');
    if ($clr_id != null) {
      $this->db->join('asigned_leads', 'asigned_leads.std_id = leads.id');
      if ($mode == 'Include') {
        $this->db->where('asigned_leads.clr_id', $clr_id);
      } else {
        $this->db->where('asigned_leads.clr_id !=', $clr_id);
      }
    }
    $this->db->order_by('leads.' . $oc, $ov);
    $this->db->group_start();
    foreach ($wd2 as $key => $value) {
      $this->db->where('leads.' . $key, $value);
    }
    $this->db->group_end();
    if ($wd != null) {
      $this->db->group_start();
      foreach ($wd as $key => $value) {
        if ($mode == 'Include') {
          $this->db->where('leads.' . $key, $value);
        } else {
          $this->db->where('leads.' . $key . ' !=', $value);
        }
      }
      $this->db->group_end();
    }
    $this->db->group_start();
    $this->db->where('leads.trash', 0);
    $this->db->group_end();
    $this->db->limit($limit, $start);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function CountLeadsByCondition($wd2, $mode, $clr_id = null, $wd = null)
  {
    $this->db->select('leads.*');
    $this->db->from('leads');
    if ($clr_id != null) {
      $this->db->join('asigned_leads', 'asigned_leads.std_id = leads.id');
      if ($mode == 'Include') {
        $this->db->where('asigned_leads.clr_id', $clr_id);
      } else {
        $this->db->where('asigned_leads.clr_id !=', $clr_id);
      }
    }
    $this->db->group_start();
    foreach ($wd2 as $key => $value) {
      $this->db->where('leads.' . $key, $value);
    }
    $this->db->group_end();
    if ($wd != null) {
      $this->db->group_start();
      foreach ($wd as $key => $value) {
        if ($mode == 'Include') {
          $this->db->where('leads.' . $key, $value);
        } else {
          $this->db->where('leads.' . $key . ' !=', $value);
        }
      }
      $this->db->group_end();
    }
    $this->db->where('leads.trash', 0);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }

  // export leads
  public function exportLeadByFilter($oc, $ov, $wd2, $mode, $clr_id = null, $wd = null)
  {
    $this->db->select('leads.*');
    $this->db->from('leads');
    if ($clr_id != null) {
      $this->db->join('asigned_leads', 'asigned_leads.std_id = leads.id');
      if ($mode == 'Include') {
        $this->db->where('asigned_leads.clr_id', $clr_id);
      } else {
        $this->db->where('asigned_leads.clr_id !=', $clr_id);
      }
    }
    $this->db->order_by('leads.' . $oc, $ov);
    $this->db->group_start();
    foreach ($wd2 as $key => $value) {
      $this->db->where('leads.' . $key, $value);
    }
    $this->db->group_end();
    if ($wd != null) {
      $this->db->group_start();
      foreach ($wd as $key => $value) {
        if ($mode == 'Include') {
          $this->db->where('leads.' . $key, $value);
        } else {
          $this->db->where('leads.' . $key . ' !=', $value);
        }
      }
      $this->db->group_end();
    }
    $this->db->group_start();
    $this->db->where('leads.trash', 0);
    $this->db->group_end();
    $query = $this->db->get();
    $response = $query->result_array();
    return $response;
  }
}
