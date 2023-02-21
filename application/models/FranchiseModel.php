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
    $this->db->select('tbl_users.*,asigned_leads.created_on as asign_at,asigned_leads.called as l_called,asigned_leads.wapp as l_wapp');
    $this->db->from('tbl_users');
    $this->db->join('asigned_leads', 'asigned_leads.std_id = tbl_users.id');
    $this->db->where('asigned_leads.clr_id', $staff_id);
    if ($clr_id != null) {
      $this->db->where('asigned_leads.clr_id', $clr_id);
    }
    $this->db->order_by('tbl_users.' . $oc, $ov);
    foreach ($wd as $key => $value) {
      $this->db->where('tbl_users.' . $key, $value);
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
    $this->db->from('tbl_users');
    $this->db->join('asigned_leads', 'asigned_leads.std_id = tbl_users.id');
    $this->db->where('asigned_leads.clr_id', $staff_id);
    if ($clr_id != null) {
      $this->db->where('asigned_leads.clr_id', $clr_id);
    }
    foreach ($wd as $key => $value) {
      $this->db->where('tbl_users.' . $key, $value);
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
    $this->db->select('tbl_users.*,asigned_leads.created_on as asign_at,asigned_leads.called as l_called,asigned_leads.wapp as l_wapp');
    $this->db->from('asigned_leads');
    $this->db->join('tbl_users', 'tbl_users.id = asigned_leads.std_id');
    $this->db->join('tbl_leadtype', 'tbl_leadtype.slug = tbl_users.lead_type');
    $this->db->where('asigned_leads.clr_id', $staff_id);
    $this->db->where('tbl_leadtype.department_id', $department_id);
    $this->db->like('tbl_users.name', $key);
    $this->db->or_like('tbl_users.email', $key);
    $this->db->or_like('tbl_users.mobile', $key);
    $this->db->or_like('tbl_users.id', $key);
    $this->db->limit($limit, $start);
    $this->db->group_by('asigned_leads.std_id');
    $this->db->order_by('tbl_users.' . $oc, $ov);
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
    $this->db->join('tbl_users', 'tbl_users.id = asigned_leads.std_id');
    $this->db->join('tbl_leadtype', 'tbl_leadtype.slug = tbl_users.lead_type');
    $this->db->where('asigned_leads.clr_id', $staff_id);
    $this->db->where('tbl_leadtype.department_id', $department_id);
    $this->db->like('tbl_users.name', $key);
    $this->db->or_like('tbl_users.email', $key);
    $this->db->or_like('tbl_users.mobile', $key);
    $this->db->or_like('tbl_users.id', $key);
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
    $this->db->select('tbl_users.intrested_subject');
    $this->db->from('tbl_users');
    $this->db->join('asigned_leads', 'asigned_leads.std_id = tbl_users.id');
    $this->db->where('asigned_leads.clr_id', $staff_id);
    $this->db->where('tbl_users.intrested_subject !=', '');
    $this->db->order_by('tbl_users.intrested_subject', 'ASC');
    $this->db->group_by('tbl_users.intrested_subject');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getFilterFieldStaff($field, $staff_id, $department_id)
  {
    $this->db->select('tbl_users.' . $field);
    $this->db->from('tbl_users');
    $this->db->join('asigned_leads', 'asigned_leads.std_id = tbl_users.id');
    $this->db->where('asigned_leads.clr_id', $staff_id);
    // $this->db->join('tbl_leadtype', 'tbl_leadtype.slug = tbl_users.lead_type');
    // $this->db->where('tbl_leadtype.department_id', $department_id);
    $this->db->where('tbl_users.' . $field . ' !=', '');
    $this->db->order_by('tbl_users.' . $field, 'ASC');
    $this->db->group_by('tbl_users.' . $field);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
}
