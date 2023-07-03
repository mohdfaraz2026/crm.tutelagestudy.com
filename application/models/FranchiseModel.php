<?php

defined('BASEPATH') or exit('No direct script access allowed');

class FranchiseModel extends CI_Model
{
  public function getUserDepartment($user_id)
  {
    $this->db->select('asign_departments.id,lead_departments.name,lead_departments.position,asign_departments.status,asign_departments.department_id');
    $this->db->from('asign_departments');
    $this->db->join('lead_departments', 'lead_departments.id = asign_departments.department_id');
    $this->db->where('lead_departments.status', '1');
    $this->db->where('asign_departments.user_id', $user_id);
    $this->db->order_by('lead_departments.position', 'ASC');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function getStaffLeadsByCondition($oc, $ov, $limit, $start, $wd, $staff_id, $clr_id = null)
  {
    $this->db->select('leads.*,asigned_leads.created_at as asign_at,asigned_leads.called as l_called,asigned_leads.wapp as l_wapp');
    $this->db->from('leads');
    $this->db->join('asigned_leads', 'asigned_leads.std_id = leads.id');
    $this->db->where('asigned_leads.clr_id', $staff_id);
    if ($clr_id != null) {
      $this->db->where('asigned_leads.clr_id', $clr_id);
    }
    $this->db->order_by('leads.' . $oc, $ov);
    foreach ($wd as $key => $value) {
      $this->db->where('leads.' . $key, $value);
    }
    $this->db->limit($limit, $start);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function CountStaffLeadsByCondition($wd, $staff_id, $clr_id = null)
  {
    $this->db->from('leads');
    $this->db->join('asigned_leads', 'asigned_leads.std_id = leads.id');
    $this->db->where('asigned_leads.clr_id', $staff_id);
    if ($clr_id != null) {
      $this->db->where('asigned_leads.clr_id', $clr_id);
    }
    foreach ($wd as $key => $value) {
      $this->db->where('leads.' . $key, $value);
    }
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }
  public function getStaffLeadsBySearch($oc, $ov, $limit, $start, $department_id, $key, $staff_id)
  {
    $this->db->select('leads.*,asigned_leads.created_at as asign_at,asigned_leads.called as l_called,asigned_leads.wapp as l_wapp');
    $this->db->from('asigned_leads');
    $this->db->join('leads', 'leads.id = asigned_leads.std_id');
    $this->db->join('lead_types', 'lead_types.slug = leads.lead_type');
    $this->db->where('asigned_leads.clr_id', $staff_id);
    $this->db->where('lead_types.department_id', $department_id);
    $this->db->like('leads.name', $key);
    $this->db->or_like('leads.email', $key);
    $this->db->or_like('leads.mobile', $key);
    $this->db->or_like('leads.id', $key);
    $this->db->limit($limit, $start);
    $this->db->group_by('asigned_leads.std_id');
    $this->db->order_by('leads.' . $oc, $ov);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function CountStaffLeadsBySearch($department_id, $key, $staff_id)
  {
    $this->db->from('asigned_leads');
    $this->db->join('leads', 'leads.id = asigned_leads.std_id');
    $this->db->join('lead_types', 'lead_types.slug = leads.lead_type');
    $this->db->where('asigned_leads.clr_id', $staff_id);
    $this->db->where('lead_types.department_id', $department_id);
    $this->db->like('leads.name', $key);
    $this->db->or_like('leads.email', $key);
    $this->db->or_like('leads.mobile', $key);
    $this->db->or_like('leads.id', $key);
    $this->db->group_by('asigned_leads.std_id');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }

  public function getFilterProgramStaff($staff_id)
  {
    $this->db->select('leads.intrested_subject');
    $this->db->from('leads');
    $this->db->join('asigned_leads', 'asigned_leads.std_id = leads.id');
    $this->db->where('asigned_leads.clr_id', $staff_id);
    $this->db->where('leads.intrested_subject !=', '');
    $this->db->order_by('leads.intrested_subject', 'ASC');
    $this->db->group_by('leads.intrested_subject');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getFilterFieldStaff($field, $staff_id, $department_id)
  {
    $this->db->select('leads.' . $field);
    $this->db->from('leads');
    $this->db->join('asigned_leads', 'asigned_leads.std_id = leads.id');
    $this->db->where('asigned_leads.clr_id', $staff_id);
    // $this->db->join('lead_types', 'lead_types.slug = leads.lead_type');
    // $this->db->where('lead_types.department_id', $department_id);
    $this->db->where('leads.' . $field . ' !=', '');
    $this->db->order_by('leads.' . $field, 'ASC');
    $this->db->group_by('leads.' . $field);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
}
