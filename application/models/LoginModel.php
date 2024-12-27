<?php
class LoginModel extends CI_Model
{

  public function getUserByUsername($username)
  {
    $this->db->select('*');
    $this->db->from('users');
    $this->db->where('loginid', $username);
    $this->db->where_in('role', ['admin', 'sub-admin']);
    $res = $this->db->get();

    if ($res->num_rows() > 0) {
      return $res->row(); // Return user details
    } else {
      return false;
    }
  }


  public function validateLogin2($username)
  {
    $this->db->select('*');
    $this->db->from('users');

    // Check loginid or email
    $where = '(loginid = "' . $username . '" OR email = "' . $username . '")';
    $this->db->where($where);

    // Check user status
    $this->db->where('status', 1);

    // Check user roles
    $where2 = '(role = "counsellor" OR role = "employee" OR role = "other")';
    $this->db->where($where2);

    $res = $this->db->get();

    if ($res->num_rows() > 0) {
      return $res->row(); // Return user details
    } else {
      return false;
    }
  }

  public function validatefranchiseLogin($username)
  {
    $this->db->select('*');
    $this->db->from('users');
    $where = '(loginid="' . $username . '" OR email = "' . $username . '" OR mobile = "' . $username . '")';
    $this->db->where($where);
    $this->db->where('role', 'franchise');
    $this->db->where('status', '1');
    $res = $this->db->get();

    if ($res->num_rows() > 0) {
      return $res->row(); // Return user details
    }
    return false;
  }
}
