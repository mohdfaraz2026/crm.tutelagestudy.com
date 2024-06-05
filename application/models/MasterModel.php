<?php

defined('BASEPATH') or exit('No direct script access allowed');

class MasterModel extends CI_Model
{
  public function deleteStdDoc($id, $img, $tbl, $path)
  {
    $this->db->where('id', $id);
    $this->db->delete($tbl);
    if ($this->db->affected_rows() > 0) {
      if ($img != 'noname') {
        unlink($path . $img);
      }
      return true;
    } else {
      return false;
    }
  }
  public function test($ids)
  {
    $this->db->limit('100');
    $this->db->where_in('id', $ids);
    $query = $this->db->get('leads');
    return $query->result();
  }
  public function getStdLeadSts($lsp, $limit)
  {
    $this->db->order_by('priority', 'ASC');
    $this->db->where('priority >=', $lsp);
    $this->db->limit($limit);
    $query = $this->db->get('lead_statuses');
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function getUserDetails3($where, $tbl)
  {
    $this->db->where($where);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->row();
    } else {
      return false;
    }
  }
  public function getDataByOW($oc, $ov, $where, $tbl)
  {
    $this->db->order_by($oc, $ov);
    $this->db->where($where);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getDataByOWG($oc, $ov, $where, $groupby, $tbl)
  {
    $this->db->order_by($oc, $ov);
    $this->db->where($where);
    $this->db->group_by($groupby);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getUserDetails($id)
  {
    $this->db->where('id', $id);
    $query = $this->db->get('users');
    if ($query->num_rows() > 0) {
      return $query->row();
    } else {
      return false;
    }
  }
  public function getUserDetails2($id)
  {
    $this->db->where('loginid', $id);
    $query = $this->db->get('users');
    if ($query->num_rows() > 0) {
      return $query->row();
    } else {
      return false;
    }
  }
  public function ChangeStatus($id, $sts, $tbl)
  {
    $this->db->where('id', $id);
    $this->db->update($tbl, array('status' => $sts));
    return true;
  }

  public function countOtherLead($wherenotin, $where, $tbl)
  {
    $this->db->where_not_in('event', $wherenotin);
    $this->db->where($where);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }

  public function getCount($where, $tbl)
  {
    $this->db->where($where);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      //return false;
      return $query->num_rows();
    }
  }
  public function getCount3($ids, $where, $tbl)
  {
    $this->db->where($where);
    $this->db->where_in('id', $ids);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      //return false;
      return $query->num_rows();
    }
  }
  public function getCount4($ids, $tbl)
  {
    $this->db->where_in('id', $ids);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      //return false;
      return $query->num_rows();
    }
  }
  public function getTotalCount($tbl)
  {
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }

  public function getAllData($tbl)
  {
    //$this->db->order_by('id', 'desc');
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function fetchEvent($tbl)
  {
    $this->db->order_by('id', 'ASC');
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function getLeads(array $where = null, $limit, $start)
  {
    if ($where != null) {
      $this->db->where($where);
    }
    $this->db->limit($limit, $start);
    $this->db->select("id,created_at");
    $this->db->from('leads');
    $query = $this->db->get();
    return $query->result();
  }
  public function getLeadtype()
  {
    $this->db->order_by('order_weight', 'ASC');
    $this->db->select("title,slug");
    $this->db->from('lead_types');
    $query = $this->db->get();
    return $query->result();
  }

  function getXLData($tbl)
  {
    $response = array();
    $this->db->select('name,father,mother,email,mobile,city,state,country,intrested_course,event,lead_type');
    $q = $this->db->get($tbl);
    $response = $q->result_array();
    return $response;
  }
  function getXLDataW($whr, $tbl)
  {
    $response = array();
    $this->db->select('name,father,mother,email,mobile,city,state,country,intrested_course,event,lead_type');
    $this->db->where($whr);
    $q = $this->db->get($tbl);
    $response = $q->result_array();
    return $response;
  }

  function getXLData2($whr, $tbl)
  {
    $response = array();
    $this->db->select('name,father,mother,email,mobile,city,state,country,intrested_course,event,lead_type');
    $this->db->where($whr);
    $q = $this->db->get($tbl);
    $response = $q->result_array();
    return $response;
  }

  public function getAllDataByOrder($order, $tbl)
  {
    $this->db->order_by($order);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function getDataByjoin($w1, $w2)
  {
    $this->db->select('*')
      ->from('universities')
      ->where('tbl_ucourses.level', $w1)
      ->where('tbl_ucourses.subject', $w2)
      ->join('tbl_ucourses', 'tbl_ucourses.u_id = universities.id');
    $this->db->group_by('universities.name');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getDataByGroup($w1, $w2)
  {
    $this->db->order_by('uname', 'ASC');
    $this->db->where('level', $w1);
    $this->db->where('sub_slug', $w2);
    $this->db->group_by('uname');
    $query = $this->db->get('tbl_ucourses');
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getDataByGroupPerPage($limit, $start, $w1, $w2)
  {
    $this->db->limit($limit, $start);
    $this->db->order_by('uname', 'ASC');
    $this->db->where('level', $w1);
    $this->db->where('sub_slug', $w2);
    $this->db->group_by('uname');
    $query = $this->db->get('tbl_ucourses');
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getDataByGroup2($where, $order, $tbl, $groupby)
  {
    $this->db->order_by('id', 'ASC');
    $this->db->where($where);
    $this->db->group_by($groupby);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getByWO($where, $oc, $ov, $tbl)
  {
    $this->db->order_by($oc, $ov);
    $this->db->where($where);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getByWOG($where, $oc, $ov, $tbl, $groupby)
  {
    $this->db->order_by($oc, $ov);
    $this->db->where($where);
    $this->db->group_by($groupby);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getByWOGWI($where, $ids, $oc, $ov, $tbl, $groupby)
  {
    $this->db->order_by($oc, $ov);
    $this->db->where($where);
    $this->db->where_in('id', $ids);
    $this->db->group_by($groupby);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getDataByGroupOrder($where, $oc, $ov, $tbl, $groupby)
  {
    $this->db->order_by($oc, $ov);
    $this->db->where($where);
    $this->db->group_by($groupby);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function getDataByGroup3($oc, $ov, $tbl, $groupby)
  {
    $this->db->order_by($oc, $ov);
    //$this->db->where($where);
    $this->db->group_by($groupby);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }


  public function getAllData2($uid, $tbl)
  {
    $this->db->where('u_id', $uid);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getAllDataByWhere($where, $tbl)
  {
    $this->db->where($where);
    $this->db->order_by('course_name', 'ASC');
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getAllDataByWherePerPage($limit, $start, $where, $tbl)
  {
    $this->db->limit($limit, $start);
    $this->db->where($where);
    $this->db->order_by('course_name', 'ASC');
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function getAllData3($col, $val, $tbl)
  {
    $this->db->where($col, $val);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->row();
    } else {
      return false;
    }
  }
  public function getAllData4($uid, $tbl)
  {
    $this->db->where('uname', $uid);
    $this->db->order_by('id', 'ASC');
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getAllData5($col, $val, $tbl, $oc, $ov)
  {
    $this->db->where($col, $val);
    $this->db->order_by($oc, $ov);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function getAllDataPerPage5($limit, $start, $col, $val, $tbl, $oc, $ov)
  {
    $this->db->limit($limit, $start);
    $this->db->where($col, $val);
    $this->db->order_by($oc, $ov);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getAllData6($where, $order, $tbl)
  {
    $this->db->where($where);
    $this->db->order_by($order);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getAllDupData($where, $col, $tbl)
  {
    $this->db->where($where);
    $this->db->order_by($col, 'ASC');
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }



  public function getAllData9($where, $tbl)
  {
    $this->db->where($where);
    //$this->db->order_by($oc,$ov); 
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getAllData9PerPage($limit, $start, $wd, $tbl)
  {
    $this->db->limit($limit, $start);
    $this->db->where($wd);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getAllData9PerPageByO($limit, $start, $wd, $tbl, $oc, $ov)
  {
    $this->db->limit($limit, $start);
    $this->db->order_by($oc, $ov);
    $this->db->where($wd);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getAllData7($where, $tbl)
  {
    $this->db->order_by('id', 'desc');
    $this->db->where($where);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getAllDataBywhereOrder($where, $oc, $ov, $tbl)
  {
    $this->db->where($where);
    $this->db->order_by($oc, $ov);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getAllDataByWOG($where, $oc, $ov, $tbl, $grp)
  {
    $this->db->where($where);
    $this->db->group_by($grp);
    $this->db->order_by($oc, $ov);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getAllDataByWO($oc, $ov, $where,  $tbl)
  {
    $this->db->where($where);
    $this->db->order_by($oc, $ov);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function getAllData10($where, $tbl)
  {
    $this->db->where($where);
    $this->db->order_by('id', 'desc');
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->row();
    } else {
      return false;
    }
  }
  public function getRow($where, $oc, $ov, $tbl)
  {
    $this->db->where($where);
    $this->db->order_by($oc, $ov);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->row();
    } else {
      return false;
    }
  }
  public function getRowByWhere($where, $tbl)
  {
    $this->db->where($where);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->row();
    } else {
      return false;
    }
  }
  public function getAllData11($where, $order, $tbl)
  {
    $this->db->where($where);
    $this->db->order_by($order);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }


  public function getAllData8($ids)
  {
    $this->db->select("*");
    $this->db->from('leads');
    $this->db->where_not_in('id', $ids);
    $query = $this->db->get();
    return $query->result();
  }
  public function getAllAsignLead($ids, $wd, $tbl)
  {
    $this->db->select("*");
    $this->db->from($tbl);
    $this->db->where($wd);
    $this->db->where_in('id', $ids);
    $query = $this->db->get();
    return $query->result();
  }
  public function getAsignLead($clr_id)
  {
    $this->db->select("std_id");
    $this->db->from('asigned_leads');
    $this->db->where('clr_id', $clr_id);
    $query = $this->db->get();
    return $query->result();
  }
  public function getAllAsignLeadPerPage($limit, $start, $ids, $wd, $tbl)
  {
    $this->db->limit($limit, $start);
    $this->db->select("*");
    $this->db->from($tbl);
    $this->db->where($wd);
    $this->db->order_by('id', 'desc');
    $this->db->where_in('id', $ids);
    $query = $this->db->get();
    return $query->result();
  }
  public function getTeamIdsByWhr($whr)
  {
    $this->db->select('id');
    $this->db->from('users');
    $this->db->where($whr);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getAllAsignLeadBylo($limit, $start, $ids, $wd, $tbl, $oc, $ov)
  {
    $this->db->limit($limit, $start);
    $this->db->select("*");
    $this->db->from($tbl);
    $this->db->where($wd);
    $this->db->order_by($oc, $ov);
    $this->db->where_in('id', $ids);
    $query = $this->db->get();
    return $query->result();
  }
  public function getAllAsignLead2($ids, $tbl)
  {
    $this->db->select("*");
    $this->db->from($tbl);
    $this->db->where_in('id', $ids);
    $query = $this->db->get();
    return $query->result();
  }
  public function getAllAsignLead2PerPage($limit, $start, $ids, $tbl)
  {
    $this->db->limit($limit, $start);
    $this->db->select("*");
    $this->db->from($tbl);
    $this->db->where_in('id', $ids);
    $this->db->order_by('id', 'desc');
    $query = $this->db->get();
    return $query->result();
  }
  public function getWhereIn($col, $ids, $tbl)
  {
    $this->db->select("*");
    $this->db->from($tbl);
    $this->db->where_in($col, $ids);
    $query = $this->db->get();
    return $query->result();
  }
  public function getAllDataByLimit($tbl, $lmt)
  {
    $this->db->order_by('created_at', 'desc');
    $this->db->limit($lmt);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getAllDataByLimit2($where, $tbl, $lmt)
  {
    $this->db->where($where);
    $this->db->order_by('name', 'ASC');
    $this->db->limit($lmt);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getAllDataByLimit3($where, $tbl, $lmt, $oc, $ov)
  {
    $this->db->where($where);
    $this->db->order_by($oc, $ov);
    $this->db->limit($lmt);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function getDataById($id, $tbl)
  {
    $this->db->where('id', $id);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->row();
    } else {
      return false;
    }
  }


  public function addData($arr, $tbl)
  {
    $this->db->insert($tbl, $arr);
    return true;
  }
  public function insert2($data, $tbl)
  {
    $insert = $this->db->insert_batch($tbl, $data);
    return $insert ? true : false;
  }
  public function updateData($arr, $id, $tbl)
  {
    $this->db->where('id', $id);
    $this->db->update($tbl, $arr);
    return true;
  }
  public function updateData2($arr, $id, $tbl)
  {
    $this->db->where('std_id', $id);
    $this->db->update($tbl, $arr);
    return true;
  }
  public function updateDataWhere($where, $arr, $tbl)
  {
    $this->db->where($where);
    $this->db->update($tbl, $arr);
    return true;
  }
  public function updateLeadStatus($where, $arr, $tbl)
  {
    $this->db->where($where);
    $this->db->update($tbl, $arr);
    return $this->db->affected_rows();
  }
  public function updateTable($arr, $tbl)
  {
    $this->db->update($tbl, $arr);
    return true;
  }
  public function deleteData($id, $tbl)
  {
    $this->db->where('id', $id);
    $this->db->delete($tbl);
    if ($this->db->affected_rows() > 0) {
      return true;
    } else {
      return false;
    }
  }
  public function deleteByWhere($where, $tbl)
  {
    $this->db->where($where);
    $this->db->delete($tbl);
    if ($this->db->affected_rows() > 0) {
      return true;
    } else {
      return false;
    }
  }

  public function deleteBulk($id, $tbl)
  {
    $this->db->where_in('id', $id);
    $this->db->delete($tbl);
    if ($this->db->affected_rows() > 0) {
      return true;
    } else {
      return false;
    }
  }
  public function emptyTable($tbl)
  {
    $this->db->truncate($tbl);
    if ($this->db->affected_rows() > 0) {
      return true;
    } else {
      return false;
    }
  }

  public function deleteSubjectGroup($id, $img)
  {
    $this->db->where('id', $id);
    $this->db->delete('tbl_subjectgroup');
    if ($this->db->affected_rows() > 0) {
      unlink("assets/uploadFiles/study/" . $img);
      return true;
    } else {
      return false;
    }
  }
  public function deleteSubject($id, $img)
  {
    $this->db->where('id', $id);
    $this->db->delete('tbl_subject');
    if ($this->db->affected_rows() > 0) {
      unlink("assets/uploadFiles/study/" . $img);
      return true;
    } else {
      return false;
    }
  }
  public function deleteUniversities($id, $img)
  {
    $this->db->where('id', $id);
    $this->db->delete('universities');
    if ($this->db->affected_rows() > 0) {
      unlink("assets/uploadFiles/study/" . $img);
      return true;
    } else {
      return false;
    }
  }
  public function deleteDataImg($id, $img, $tbl)
  {
    $this->db->where('id', $id);
    $this->db->delete($tbl);
    if ($this->db->affected_rows() > 0) {
      unlink("assets/uploadFiles/document/" . $img);
      return true;
    } else {
      return false;
    }
  }
  public function deleteDataImg2($id, $img, $tbl)
  {
    $this->db->where('id', $id);
    $this->db->delete($tbl);
    if ($this->db->affected_rows() > 0) {
      if ($img != 'noname') {
        unlink("assets/uploadFiles/document/" . $img);
      }
      return true;
    } else {
      return false;
    }
  }
  public function deleteBrochure($id, $img, $tbl)
  {
    $this->db->where('id', $id);
    $this->db->delete($tbl);
    if ($this->db->affected_rows() > 0) {
      unlink("assets/uploadFiles/brochure/" . $img);
      return true;
    } else {
      return false;
    }
  }

  public function deleteGallery($id, $img)
  {
    $this->db->where('id', $id);
    $this->db->delete('tbl_gallery');
    if ($this->db->affected_rows() > 0) {
      unlink("assets/uploadFiles/gallery/" . $img);
      return true;
    } else {
      return false;
    }
  }

  public function getAllSubject($sg)
  {
    $this->db->order_by('created_at', 'desc');
    $this->db->where('sg', $sg);
    //$this->db->limit('3');
    $query = $this->db->get('tbl_subject');
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function fetch_subject($sgid)
  {
    $this->db->where('sgid', $sgid);
    $this->db->order_by('name', 'ASC');
    $query = $this->db->get('tbl_subject');
    if ($query->num_rows() > 0) {
      $output = '<option value="">Select Specialization</option>';
      foreach ($query->result() as $row) {
        $output .= '<option value="' . $row->id . '">' . $row->name . '</option>';
      }
    } else {
      $output = '<option value="empty">Empty</option>';
    }
    return $output;
  }

  public function fetch_course($sid)
  {
    $this->db->where('subjectid', $sid);
    $this->db->order_by('coursename', 'ASC');
    $query = $this->db->get('tbl_courses');
    if ($query->num_rows() > 0) {
      $output = '<option value="">Select Course</option>';
      foreach ($query->result() as $row) {
        $output .= '<option value="' . $row->id . '">' . $row->coursename . '</option><option value="empty">Add New</option>';
      }
    } else {
      $output = '<option value="">Empty</option>';
      $output .= '<option value="empty">Add New</option>';
    }
    return $output;
  }



  // Get cities
  function getCity()
  {

    $response = array();

    // Select record
    $this->db->select('*');
    $q = $this->db->get('city');
    $response = $q->result_array();

    return $response;
  }

  // Get City departments
  function getCityDepartment($postData)
  {
    $response = array();

    // Select record
    $this->db->select('id,depart_name');
    $this->db->where('city', $postData['city']);
    $q = $this->db->get('department');
    $response = $q->result_array();

    return $response;
  }

  // Get Department user
  function getDepartmentUsers($postData)
  {
    $response = array();

    // Select record
    $this->db->select('id,name,email');
    $this->db->where('department', $postData['department']);
    $q = $this->db->get('user_depart');
    $response = $q->result_array();

    return $response;
  }

  public function checkEmailAvailability($sgid)
  {
    $this->db->where('email', $sgid);
    $query = $this->db->get('leads');
    if ($query->num_rows() > 0) {
      $output = "<div class='ttp'><span class='tooltiptext'>This Email already exist.</span></div><div class='input-field s12'><input name='email' id='email' required type='email' class='validate' placeholder='" . $sgid . "' onBlur='checkemailAvailability()'><span style='color:red'> Email Already Exist .</span></div>";
    } else {
      $output = "<div class='input-field s12'><input name='email' id='email' required type='email' class='validate' placeholder='Email id' onBlur='checkemailAvailability()' value='" . $sgid . "' ><span style='color:green'> Email available.</span></div>";
    }
    return $output;
  }
  public function checkMobileAvailability($sgid)
  {
    $this->db->where('mobile', $sgid);
    $query = $this->db->get('leads');
    if ($query->num_rows() > 0) {
      $output = "<div class='ttp'><span class='tooltiptext'>This Contact no already exist.</span></div><div class='input-field s12'><input name='mobile' id='mobile' required type='number' class='validate' placeholder='" . $sgid . "' onBlur='checkMobileAvailability()'><span style='color:red'> Mobile Already Exist .</span></div>";
    } else {
      $output = "<div class='input-field s12'><input name='mobile' id='mobile' required type='number' class='validate' placeholder='Phone number' onBlur='checkMobileAvailability()' value='" . $sgid . "'><span style='color:green'> Mobile available.</span></div>";
    }
    return $output;
  }
  public function checkEmailAvailability2($sgid)
  {
    $this->db->where('email', $sgid);
    $query = $this->db->get('leads');
    if ($query->num_rows() > 0) {
      $output = "<div class='ttp'><span class='tooltiptext'>This Email already exist.</span></div><div class='input-field s12'><input name='email' id='riemail' required type='email' class='validate' placeholder='" . $sgid . "' onBlur='checkemailAvailability2()'><span style='color:red'> Email Already Exist .</span></div>";
    } else {
      $output = "<div class='input-field s12'><input name='email' id='riemail' required type='email' class='validate' placeholder='Email id' onBlur='checkemailAvailability2()' value='" . $sgid . "' ><span style='color:green'> Email available.</span></div>";
    }
    return $output;
  }
  public function checkMobileAvailability2($sgid)
  {
    $this->db->where('mobile', $sgid);
    $query = $this->db->get('leads');
    if ($query->num_rows() > 0) {
      $output = "<div class='ttp'><span class='tooltiptext'>This Contact no already exist.</span></div><div class='input-field s12'><input name='mobile' id='rimobile' required type='number' class='validate' placeholder='" . $sgid . "' onBlur='checkMobileAvailability2()'><span style='color:red'> Mobile Already Exist .</span></div>";
    } else {
      $output = "<div class='input-field s12'><input name='mobile' id='rimobile' required type='number' class='validate' placeholder='Phone number' onBlur='checkMobileAvailability2()' value='" . $sgid . "'><span style='color:green'> Mobile available.</span></div>";
    }
    return $output;
  }

  public function validateLogin($username, $password)
  {
    $this->db->select('*');
    $this->db->from('leads');
    $this->db->where('email', $username);
    $this->db->where('password', $password);
    $res = $this->db->get();
    if ($res->num_rows() > 0) {
      return $res->row();
    }
  }
  public function fetch_template($sgid)
  {
    $this->db->where('program', $sgid);
    $query = $this->db->get('mail_templates');
    if ($query->num_rows() > 0) {
      $templt = $query->row();

      //$output = $templt->template;
      $output = '<textarea rows="8" class="form-control mb-2 mr-sm-2 p" id="p" name="p" placeholder="Enter Paragraph" required>' . $templt->template . '</textarea><script>
		    CKEDITOR.replace("p");
			</script>';
    } else {
      $output = '<textarea rows="8" class="form-control mb-2 mr-sm-2 p" id="p" name="p" placeholder="Enter Paragraph" required></textarea><script>
		    CKEDITOR.replace("p");
			</script>';
    }
    return $output;
  }
  public function fetch_template2($sgid)
  {
    $this->db->where('program', $sgid);
    $query = $this->db->get('mail_templates');
    if ($query->num_rows() > 0) {
      $templt = $query->row();
      // $this->db->where('id', $templt->signature);
      // $query2 = $this->db->get('signatures');
      // if($query2->num_rows() > 0){
      // 	$sign = $query2->row();
      // }
      $output = $templt->greeting;
    }
    return $output;
  }
  public function fetch_template3($sgid)
  {
    $this->db->where('program', $sgid);
    $query = $this->db->get('mail_templates');
    if ($query->num_rows() > 0) {
      $templt = $query->row();
      $this->db->where('id', $templt->signature);
      $query2 = $this->db->get('signatures');
      if ($query2->num_rows() > 0) {
        $sign = $query2->row();
      }
      $output = '<div class="border p-2 mt-1" id="signdatadiv">' . $sign->signature . '</div>';
    }
    return $output;
  }

  public function fetch_signature($sgid)
  {
    $this->db->where('id', $sgid);
    $query = $this->db->get('signatures');
    if ($query->num_rows() > 0) {
      $signData = $query->row();
      $output = $signData->signature;
    }
    return $output;
  }

  public function insert($data)
  {
    $this->db->insert_batch('leads', $data);
  }
  public function flagList($std_id)
  {
    $this->db->where('std_id', $std_id);
    $this->db->order_by('id', 'DESC');
    $query = $this->db->get('tbl_flagmsg');
    if ($query->num_rows() > 0) {
      $output = '';
      foreach ($query->result() as $row) {
        $user = $this->getDataById($row->userid, 'users');
        $output .= '<li class="timeline-item"><strong>' . $user->name . '</strong><br><small data-toggle="tooltip" title="Created on ' . $row->userid . '">' . date("d M , Y h:i A", strtotime($row->created_at)) . '</small><br><p>' . $row->comment . '</p></li>';
      }
    } else {
      $output = '';
    }
    return $output;
  }
  public function fetchTemplate($id)
  {
    $this->db->where('id', $id);
    $query = $this->db->get('mail_templates');
    if ($query->num_rows() > 0) {
      $templt = $query->row();
      //$output = $templt->template;
      $output = '<textarea rows="8" class="form-control mb-2 mr-sm-2 p" id="p" name="p" placeholder="Enter Paragraph" required>' . $templt->template . '</textarea><script>
		    CKEDITOR.replace("p");
			</script>';
    } else {
      $output = '<textarea rows="8" class="form-control mb-2 mr-sm-2 p" id="p" name="p" placeholder="Enter Paragraph" required>No template found...</textarea><script>
		    CKEDITOR.replace("p");
			</script>';
    }
    return $output;
  }
  public function fetchSign($signid)
  {
    $this->db->where('id', $signid);
    $query = $this->db->get('signatures');
    if ($query->num_rows() > 0) {
      $templt = $query->row();
      $output = $templt->signature;
    }
    return $output;
  }
  public function fetchUByWeb($country)
  {
    $this->db->where('country', $country);
    $query = $this->db->get('universities');
    if ($query->num_rows() > 0) {
      $output = '<option value="">Select...</option>';
      foreach ($query->result() as $row) {
        $output .= '<option value="' . $row->uname . '">' . $row->name . '</option>';
      }
    }
    return $output;
  }
  public function fetchCrsByU($u_id)
  {
    $this->db->where('uname', $u_id);
    $query = $this->db->get('tbl_ucourses');
    if ($query->num_rows() > 0) {
      $output = '<option value="">Select...</option>';
      foreach ($query->result() as $row) {
        $output .= '<option value="' . $row->id . '">' . $row->course_name . '</option>';
      }
    }
    return $output;
  }
  public function insertBatch($data, $tbl)
  {
    $insert = $this->db->insert_batch($tbl, $data);
    return $insert ? true : false;
  }
  public function getLeadSubStatus()
  {
    $this->db->select('lead_sub_statuses.id,lead_sub_statuses.sub_status, lead_statuses.title, lead_sub_statuses.department_id,lead_departments.name as department_name, lead_sub_statuses.status_lead_type_id,lead_department_leadtypes.name as lead_type_name');
    $this->db->from('lead_sub_statuses');
    $this->db->join('lead_statuses', 'lead_sub_statuses.status_id = lead_statuses.id');
    $this->db->join('lead_departments', 'lead_sub_statuses.department_id = lead_departments.id', 'left');
    $this->db->join('lead_department_leadtypes', 'lead_sub_statuses.status_lead_type_id = lead_department_leadtypes.id', 'left');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getAppBylpp($limit, $start, $wd, $tbl, $oc, $ov)
  {
    $this->db->limit($limit, $start);
    $this->db->order_by($oc, $ov);
    $this->db->select('tbl_shortlist.id,tbl_shortlist.sub_status, lead_statuses.title');
    $this->db->join('lead_statuses', 'tbl_shortlist.status_id = lead_statuses.id');
    $this->db->where('tbl_shortlist.where', $wd);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function getAppStatus($where = array())
  {
    $this->db->where('app_status !=', '');
    $this->db->group_by('app_status');
    $this->db->select('app_status')
      ->from('university_mails');
    if ($where != null) {
      $this->db->where($where);
    }
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getAppStage($where = array())
  {
    $this->db->where('stage !=', '');
    $this->db->group_by('stage');
    $this->db->select('stage')
      ->from('university_mails');
    if ($where != null) {
      $this->db->where($where);
    }
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getAllCommentByUserByDate($limit, $start, $date, $user_id = null)
  {
    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $start);
    $this->db->like('created_at', $date);
    if ($user_id != null) {
      $this->db->where('userid', $user_id);
    }
    $this->db->from('lead_followups');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getAllCommentByUserByDateCount($date, $user_id = null)
  {
    $this->db->order_by('id', 'DESC');
    $this->db->like('created_at', $date);
    if ($user_id != null) {
      $this->db->where('userid', $user_id);
    }
    $this->db->from('lead_followups');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }
  public function getAllCommentByUser($limit, $start, $user_id)
  {
    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $start);
    $this->db->where('lead_followups.userid', $user_id);
    $this->db->from('lead_followups');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getAllCommentByUserCount($user_id)
  {
    $this->db->order_by('id', 'DESC');
    $this->db->where('userid', $user_id);
    $this->db->from('lead_followups');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }
  public function unlock($id, $password)
  {
    $this->db->where('id', $id);
    $this->db->where('msg_hash', $password);
    $this->db->from('users');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }
  public function getAllCF()
  {
    $this->db->order_by('id', 'ASC');
    $this->db->where('role', 'franchise');
    $this->db->or_where('role', 'counsellor');
    $this->db->where('status', '1');
    $this->db->from('users');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getTodayCountLead($user_id)
  {
    $this->db->order_by('id', 'DESC');
    $this->db->like('created_at', date('Y-m-d'));
    $this->db->where('userid', $user_id);
    $this->db->group_by('std_id');
    $this->db->from('lead_followups');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }
  public function getAllCountLead($user_id)
  {
    $this->db->order_by('id', 'DESC');
    $this->db->where('userid', $user_id);
    $this->db->group_by('std_id');
    $this->db->from('lead_followups');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }
  public function getTodayCountCmnt($user_id)
  {
    $this->db->order_by('id', 'DESC');
    $this->db->like('created_at', date('Y-m-d'));
    $this->db->where('userid', $user_id);
    $this->db->from('lead_followups');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }
  public function getAllCountCmnt($user_id)
  {
    $this->db->order_by('id', 'DESC');
    $this->db->where('userid', $user_id);
    $this->db->from('lead_followups');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }
  public function leadAsignedTo($std_id, $clr_id = null)
  {
    $this->db->select('users.name');
    $this->db->from('asigned_leads');
    $this->db->join('users', 'asigned_leads.clr_id = users.id');
    $this->db->where('asigned_leads.std_id', $std_id);
    if ($clr_id != null) {
      $this->db->where('asigned_leads.clr_id !=', $clr_id);
    }
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getTotalLeadCount($whr, $wc)
  {
    $this->db->select('*');
    $this->db->from('asigned_leads');
    $this->db->join('leads', 'asigned_leads.std_id = leads.id');

    foreach ($whr as $key => $value) {
      $this->db->where('asigned_leads.' . $key, $value);
    }
    foreach ($wc as $key => $value) {
      $this->db->where('leads.' . $key, $value);
    }

    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }
  public function getTotalLeadWithJoin($limit, $start, $whr, $wd, $oc, $ov)
  {
    $this->db->limit($limit, $start);

    $this->db->select('leads.*,asigned_leads.called as c_called,asigned_leads.wapp as c_wapp,asigned_leads.created_at as lead_asigned_at');
    $this->db->from('asigned_leads');
    $this->db->join('leads', 'asigned_leads.std_id = leads.id');

    foreach ($whr as $key => $value) {
      $this->db->where('asigned_leads.' . $key, $value);
    }
    foreach ($wd as $key => $value) {
      $this->db->where('leads.' . $key, $value);
    }

    $this->db->order_by('leads.' . $oc, $ov);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getTotalLeadCountBySearch($whr, $wc)
  {
    $this->db->select('*');
    $this->db->from('asigned_leads');
    $this->db->join('leads', 'asigned_leads.std_id = leads.id');

    foreach ($whr as $key => $value) {
      $this->db->where('asigned_leads.' . $key, $value);
    }

    $this->db->where($wc);
    $this->db->where('leads.lead_type !=', 'trash');


    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }
  public function getTotalLeadWithJoinBySearch($limit, $start, $whr, $wd, $oc, $ov)
  {
    $this->db->limit($limit, $start);

    $this->db->select('leads.*,asigned_leads.called as c_called,asigned_leads.wapp as c_wapp,asigned_leads.created_at as lead_asigned_at');
    $this->db->from('asigned_leads');
    $this->db->join('leads', 'asigned_leads.std_id = leads.id');

    foreach ($whr as $key => $value) {
      $this->db->where('asigned_leads.' . $key, $value);
    }
    $this->db->where($wd);
    $this->db->where('leads.lead_type !=', 'trash');

    $this->db->order_by('leads.' . $oc, $ov);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function getCountWithJoin($user_id, $today)
  {
    $this->db->select('*');
    $this->db->from('asigned_leads');
    $this->db->join('leads', 'asigned_leads.std_id = leads.id');

    $this->db->where('asigned_leads.clr_id', $user_id);

    $this->db->where('leads.followup_date', $today);
    $this->db->where('leads.trash', 0);


    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }
  function getXLDataW2($whr)
  {
    $response = array();
    $this->db->select('name,father,mother,email,mobile,city,state,country,intrested_course,event,lead_type', 'lead_status', 'lead_sub_status');
    $this->db->where($whr);
    $q = $this->db->get('leads');
    $response = $q->result_array();
    return $response;
  }

  public function getLeadsByCondition($oc, $ov, $limit, $start, $wd, $clr_id = null)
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
  public function CountLeadsByCondition($wd, $clr_id = null)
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
  public function getUserBranches($user_id)
  {
    $this->db->select('asign_branches.id,branches.branch_name,asign_branches.status,asign_branches.office_branch_id');
    $this->db->from('asign_branches');
    $this->db->join('branches', 'branches.id = asign_branches.office_branch_id');
    $this->db->where('asign_branches.user_id', $user_id);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function getAdminLastFollowUp($id)
  {
    $this->db->select('lead_followups.userid as counsellor_id, lead_followups.comment as lf_comment,lead_followups.type as lf_type,lead_followups.f_status as lf_status,lead_followups.description as lf_description,lead_followups.followup_date as lf_next_follow_up_date,lead_followups.created_at as lf_created_at,users.name as counsellor_name');
    $this->db->from('lead_followups');
    $this->db->join('users', 'users.id = lead_followups.userid');
    $this->db->where('lead_followups.std_id', $id);
    $this->db->order_by('lead_followups.id', 'DESC');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->row();
    } else {
      return false;
    }
  }
  public function getStaffLeadsByCondition__new($oc, $ov, $limit, $start, $wd, $staff_id)
  {
    $this->db->select('leads.*,asigned_leads.created_at as asign_at,asigned_leads.called as l_called,asigned_leads.wapp as l_wapp,lead_followups.userid as counsellor_id, lead_followups.comment as lf_comment,lead_followups.type as lf_type,lead_followups.f_status as lf_status,lead_followups.description as lf_description,lead_followups.followup_date as lf_next_follow_up_date,lead_followups.created_at as lf_created_at,users.name as counsellor_name');
    $this->db->from('leads');
    $this->db->join('asigned_leads', 'asigned_leads.std_id = leads.id');

    $this->db->join('lead_followups', 'lead_followups.std_id = leads.id')->order_by('lead_followups.id', 'DESC');


    $this->db->join('users', 'users.id = lead_followups.userid');
    $this->db->where('asigned_leads.clr_id', $staff_id);

    //$this->db->order_by('lead_followups.id', 'DESC');
    $this->db->order_by('leads.' . $oc, $ov);
    $this->db->group_by('leads.id');
    foreach ($wd as $key => $value) {
      $this->db->where('leads.' . $key, $value);
    }
    $this->db->limit($limit, $start);
    //$this->db->group_by('asigned_leads.std_id');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getStaffLeadsByCondition($oc, $ov, $limit, $start, $wd, $staff_id)
  {
    $this->db->select('leads.*,asigned_leads.created_at as asign_at,asigned_leads.called as l_called,asigned_leads.wapp as l_wapp,lead_followup_statuses.status as lf_status');
    $this->db->from('leads');
    $this->db->join('asigned_leads', 'asigned_leads.std_id = leads.id');
    $this->db->join('lead_followup_statuses', 'lead_followup_statuses.id = leads.lead_follow_status', 'left');
    $this->db->order_by('leads.' . $oc, $ov);
    $this->db->where('asigned_leads.clr_id', $staff_id);
    foreach ($wd as $key => $value) {
      $this->db->where('leads.' . $key, $value);
    }
    $this->db->limit($limit, $start);
    //$this->db->group_by('asigned_leads.std_id');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function CountStaffLeadsByCondition($wd, $staff_id)
  {
    $this->db->select('leads.*,asigned_leads.created_at as asign_at,asigned_leads.called as l_called,asigned_leads.wapp as l_wapp');
    $this->db->from('leads');
    $this->db->join('asigned_leads', 'asigned_leads.std_id = leads.id');
    $this->db->where('asigned_leads.clr_id', $staff_id);

    foreach ($wd as $key => $value) {
      $this->db->where('leads.' . $key, $value);
    }
    //$this->db->group_by('asigned_leads.std_id');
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
    $this->db->join('leads', 'asigned_leads.std_id = leads.id');
    $this->db->join('lead_types', 'lead_types.slug = leads.lead_type');
    $this->db->where('lead_types.department_id', $department_id);
    $this->db->where('name like "%' . $key . '%" or email like "%' . $key . '%" or mobile like "%' . $key . '%"');
    $this->db->order_by('leads.' . $oc, $ov);
    // $this->db->like('leads.name', $key);
    // $this->db->or_like('leads.email', $key);
    // $this->db->or_like('leads.mobile', $key);
    // $this->db->or_like('leads.id', $key);
    $this->db->limit($limit, $start);
    $this->db->group_by('asigned_leads.std_id');
    $this->db->where('asigned_leads.clr_id', $staff_id);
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
    $this->db->join('leads', 'asigned_leads.std_id = leads.id');
    $this->db->join('lead_types', 'lead_types.slug = leads.lead_type');
    $this->db->where('asigned_leads.clr_id', $staff_id);
    $this->db->where('lead_types.department_id', $department_id);
    $this->db->where('name like "%' . $key . '%" or email like "%' . $key . '%" or mobile like "%' . $key . '%"');
    // $this->db->like('leads.name', $key);
    // $this->db->or_like('leads.email', $key);
    // $this->db->or_like('leads.mobile', $key);
    // $this->db->or_like('leads.id', $key);
    $this->db->group_by('asigned_leads.std_id');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }

  public function getStaffLeadsByConditionNew($oc, $ov, $limit, $start, $wd, $staff_id)
  {
    $this->db->select('leads.*,asigned_leads.created_at as asign_at,asigned_leads.called as l_called,asigned_leads.wapp as l_wapp,asigned_leads.lead_status_id as c_status_id,asigned_leads.lead_sub_status_id as c_sub_status_id,lead_statuses.title as c_lead_status,lead_sub_statuses.sub_status as c_sub_status,lead_followup_statuses.status as lf_status');
    $this->db->from('leads');
    $this->db->join('asigned_leads', 'asigned_leads.std_id = leads.id');
    $this->db->join('lead_followup_statuses', 'lead_followup_statuses.id = leads.lead_follow_status', 'left');
    $this->db->join('lead_statuses', 'lead_statuses.id = asigned_leads.lead_status_id', 'left');
    $this->db->join('lead_sub_statuses', 'lead_sub_statuses.id = asigned_leads.lead_sub_status_id', 'left');
    $this->db->group_start();
    $this->db->where('asigned_leads.clr_id', $staff_id);
    $this->db->group_end();
    $this->db->group_start();
    foreach ($wd as $key => $value) {
      $this->db->where('leads.' . $key, $value);
    }
    $this->db->order_by('leads.' . $oc, $ov);
    $this->db->group_end();
    $this->db->limit($limit, $start);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function CountStaffLeadsByConditionNew($wd, $staff_id)
  {
    $this->db->select('leads.*,asigned_leads.created_at as asign_at,asigned_leads.called as l_called,asigned_leads.wapp as l_wapp');
    $this->db->from('leads');
    $this->db->join('asigned_leads', 'asigned_leads.std_id = leads.id');
    $this->db->where('asigned_leads.clr_id', $staff_id);

    foreach ($wd as $key => $value) {
      $this->db->where('leads.' . $key, $value);
    }
    //$this->db->group_by('asigned_leads.std_id');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }
  public function getStaffLeadsBySearchNew($oc, $ov, $limit, $start, $department_id, $key, $staff_id)
  {
    $this->db->select('leads.*,asigned_leads.created_at as asign_at,asigned_leads.called as l_called,asigned_leads.wapp as l_wapp,asigned_leads.lead_status_id as c_status_id,asigned_leads.lead_sub_status_id as c_sub_status_id,lead_statuses.title as c_lead_status,lead_sub_statuses.sub_status as c_sub_status');
    $this->db->from('asigned_leads');
    $this->db->join('leads', 'asigned_leads.std_id = leads.id');
    //$this->db->join('lead_types', 'lead_types.slug = leads.lead_type');
    $this->db->join('lead_statuses', 'lead_statuses.id = asigned_leads.lead_status_id', 'left');
    $this->db->join('lead_sub_statuses', 'lead_sub_statuses.id = asigned_leads.lead_sub_status_id', 'left');
    $this->db->where('leads.department_id', $department_id);
    $this->db->where('name like "%' . $key . '%" or email like "%' . $key . '%" or mobile like "%' . $key . '%"');
    $this->db->order_by('leads.' . $oc, $ov);

    $this->db->limit($limit, $start);
    $this->db->group_by('asigned_leads.std_id');
    $this->db->where('asigned_leads.clr_id', $staff_id);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function CountStaffLeadsBySearchNew($department_id, $key, $staff_id)
  {
    $this->db->from('asigned_leads');
    $this->db->join('leads', 'asigned_leads.std_id = leads.id');
    //$this->db->join('lead_types', 'lead_types.slug = leads.lead_type');
    $this->db->where('asigned_leads.clr_id', $staff_id);
    //$this->db->where('lead_types.department_id', $department_id);
    $this->db->where('name like "%' . $key . '%" or email like "%' . $key . '%" or mobile like "%' . $key . '%"');
    $this->db->group_by('asigned_leads.std_id');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }

  public function getFrLeadsByCondition($oc, $ov, $limit, $start, $wd, $staff_id, $clr_id)
  {
    $this->db->select('leads.*,asigned_leads.created_at as asign_at,asigned_leads.called as l_called,asigned_leads.wapp as l_wapp,asigned_leads.lead_status_id as c_status_id,asigned_leads.lead_sub_status_id as c_sub_status_id,lead_statuses.title as c_lead_status,lead_sub_statuses.sub_status as c_sub_status,lead_followup_statuses.status as lf_status');
    $this->db->from('leads');
    $this->db->join('asigned_leads', 'asigned_leads.std_id = leads.id');
    $this->db->join('lead_followup_statuses', 'lead_followup_statuses.id = leads.lead_follow_status', 'left');
    $this->db->join('lead_statuses', 'lead_statuses.id = asigned_leads.lead_status_id', 'left');
    $this->db->join('lead_sub_statuses', 'lead_sub_statuses.id = asigned_leads.lead_sub_status_id', 'left');
    $this->db->group_start();
    $this->db->where('asigned_leads.clr_id', $staff_id);
    $this->db->group_end();
    $this->db->group_start();
    foreach ($wd as $key => $value) {
      $this->db->where('leads.' . $key, $value);
    }
    $this->db->order_by('leads.' . $oc, $ov);
    $this->db->group_end();
    $this->db->limit($limit, $start);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function CountFrLeadsByCondition($wd, $staff_id, $clr_id)
  {
    $this->db->select('leads.*,asigned_leads.created_at as asign_at,asigned_leads.called as l_called,asigned_leads.wapp as l_wapp');
    $this->db->from('leads');
    $this->db->join('asigned_leads', 'asigned_leads.std_id = leads.id');
    $this->db->where('asigned_leads.clr_id', $staff_id);

    foreach ($wd as $key => $value) {
      $this->db->where('leads.' . $key, $value);
    }
    //$this->db->group_by('asigned_leads.std_id');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }

  public function getLead($where)
  {
    $this->db->where($where);
    $this->db->from('leads');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
      //return $query->num_rows();
    } else {
      return false;
    }
  }
  public function getFrnchCnslr($user_id)
  {
    $this->db->select('asign_branches.id,asign_branches.office_branch_id,users.id,users.name,users.email');
    $this->db->from('asign_branches');
    $this->db->join('users', 'users.branch_id = asign_branches.office_branch_id');
    $this->db->where('asign_branches.user_id', $user_id);
    $this->db->where('users.role', 'counsellor');
    $this->db->where('users.status', '1');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getAsignBranchesByUser($user_id)
  {
    $this->db->select('branches.id,branches.branch_name');
    $this->db->from('asign_branches');
    $this->db->join('branches', 'branches.id = asign_branches.office_branch_id');
    $this->db->where('asign_branches.user_id', $user_id);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getLtFromLeads()
  {
    $this->db->select('leads.lead_type,lead_types.id,,lead_types.title,lead_types.slug');
    $this->db->from('leads');
    $this->db->join('lead_types', 'lead_types.slug = leads.lead_type');
    $this->db->group_by('leads.lead_type');
    //$this->db->where('lead_types.status', '1');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function getStdFollowuplist($userIds, $std_id)
  {
    //$this->db->where('std_id', $std_id);
    //$query = $this->db->get('lead_followups');

    $this->db->select('lead_followups.*,lead_statuses.title as c_lead_status,lead_sub_statuses.sub_status as c_sub_status,users.name as user_name');
    $this->db->from('lead_followups');
    $this->db->join('lead_statuses', 'lead_statuses.id = lead_followups.lead_status_id', 'left');
    $this->db->join('lead_sub_statuses', 'lead_sub_statuses.id = lead_followups.lead_sub_status_id', 'left');
    $this->db->join('users', 'users.id = lead_followups.userid');
    // $this->db->where('users.branch_id', $branch_id,);
    $this->db->where('lead_followups.std_id', $std_id);
    //$this->db->where('lead_followups.userid', $this->session->userdata('userid'));
    $this->db->where_in('lead_followups.userid', $userIds);

    $this->db->order_by('lead_followups.id', 'desc');
    $query = $this->db->get();

    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getAdminStdFollowuplist($std_id)
  {
    $this->db->select('lead_followups.*,lead_statuses.title as c_lead_status,lead_sub_statuses.sub_status as c_sub_status,users.name as user_name');
    $this->db->from('lead_followups');
    $this->db->join('lead_statuses', 'lead_statuses.id = lead_followups.lead_status_id', 'left');
    $this->db->join('lead_sub_statuses', 'lead_sub_statuses.id = lead_followups.lead_sub_status_id', 'left');
    $this->db->join('users', 'users.id = lead_followups.userid');
    $this->db->where('lead_followups.std_id', $std_id);
    $this->db->order_by('lead_followups.id', 'desc');
    $query = $this->db->get();

    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function getAllDataByO($oc, $ov, $tbl)
  {
    $this->db->order_by($oc, $ov);
    $query = $this->db->get($tbl);
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function get_default_department_ids()
  {
    // Select only the 'id' column where 'asign_default' is 1
    $this->db->select('id');
    $this->db->where('asign_default', 1);
    $query = $this->db->get('lead_departments');

    // Check if there are any rows returned
    if ($query->num_rows() > 0) {
      // Fetch the result as an array of objects
      $result = $query->result();

      // Initialize an array to store IDs
      $ids = array();

      // Loop through the results and extract IDs
      foreach ($result as $row) {
        $ids[] = $row->id;
      }

      return $ids;
    } else {
      // If no rows found, return an empty array
      return array();
    }
  }

  function exportSelectedLeads($ids)
  {
    $response = array();
    $this->db->select('name,father,mother,email,mobile,city,state,country,intrested_course,event');
    $this->db->where('trash', 0);
    $this->db->where_in('id', $ids);
    $q = $this->db->get('leads');
    $response = $q->result_array();
    return $response;
  }
  function exportLeads($where)
  {
    $response = array();
    $this->db->select('name,father,mother,email,mobile,city,state,country,intrested_course,event');
    //$this->db->where('trash', 0);
    foreach ($where as $key => $value) {
      $this->db->where($key, $value);
    }
    $q = $this->db->get('leads');
    $response = $q->result_array();
    return $response;
  }
  public function getAdmin()
  {
    $this->db->where_in('role', ['admin', 'sub-admin']);
    $query = $this->db->get('users');
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }

  public function getLastFollowUpAdmin($id)
  {
    $this->db->select('lead_followups.userid as counsellor_id, lead_followups.comment as lf_comment,lead_followups.type as lf_type,lead_followups.f_status as lf_status,lead_followups.description as lf_description,lead_followups.followup_date as lf_next_follow_up_date,lead_followups.created_at as lf_created_at,users.name as counsellor_name,ls.title as last_lead_status,lss.sub_status as last_lead_sub_status');
    $this->db->from('lead_followups');
    $this->db->join('users', 'users.id = lead_followups.userid');
    $this->db->join('lead_statuses ls', 'ls.id = lead_followups.lead_status_id');
    $this->db->join('lead_sub_statuses lss', 'lss.id = lead_followups.lead_sub_status_id');
    $this->db->where('lead_followups.std_id', $id);
    $this->db->order_by('lead_followups.id', 'DESC');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->row();
    } else {
      return false;
    }
  }
  public function getLastFollowUp($branch_id, $id)
  {
    $this->db->select('lead_followups.userid as counsellor_id, lead_followups.comment as lf_comment,lead_followups.type as lf_type,lead_followups.f_status as lf_status,lead_followups.description as lf_description,lead_followups.followup_date as lf_next_follow_up_date,lead_followups.created_at as lf_created_at,users.name as counsellor_name,ls.title as last_lead_status,lss.sub_status as last_lead_sub_status');
    $this->db->from('lead_followups');
    $this->db->join('users', 'users.id = lead_followups.userid');
    $this->db->join('lead_statuses ls', 'ls.id = lead_followups.lead_status_id', 'left');
    $this->db->join('lead_sub_statuses lss', 'lss.id = lead_followups.lead_sub_status_id', 'left');
    $this->db->group_start();
    $this->db->where('users.branch_id', $branch_id);
    $this->db->or_where('users.role', 'admin');
    $this->db->or_where('users.role', 'sub-admin');
    $this->db->group_end();
    $this->db->group_start();
    $this->db->where('lead_followups.std_id', $id);
    $this->db->order_by('lead_followups.id', 'DESC');
    $this->db->group_end();
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->row();
    } else {
      return false;
    }
  }
  public function get_student_last_followup_by_branch($branch_id, $student_id)
  {
    $this->db->select('lf.*');
    $this->db->from('lead_followups lf');
    $this->db->join('users u', 'u.id = lf.userid');
    $this->db->where('u.branch_id', $branch_id);
    $this->db->where('lf.std_id', $student_id);
    $this->db->order_by('lf.id', 'DESC');
    $this->db->limit(1);

    $query = $this->db->get();
    return $query->row();  // Return a single row
  }
  public function get_student_last_followup($student_id)
  {
    $this->db->select('lf.*');
    $this->db->from('lead_followups lf');
    $this->db->where('lf.std_id', $student_id);
    $this->db->order_by('lf.id', 'DESC');
    $this->db->limit(1);

    $query = $this->db->get();
    return $query->row();  // Return a single row
  }
  public function CountUserLeadsByLeadType($wd, $staff_id, $status_lead_type_id)
  {
    $this->db->select('leads.*,asigned_leads.created_at as asign_at,asigned_leads.called as l_called,asigned_leads.wapp as l_wapp');
    $this->db->from('leads');
    $this->db->join('asigned_leads', 'asigned_leads.std_id = leads.id');
    $this->db->group_start();
    $this->db->where('asigned_leads.clr_id', $staff_id);
    $this->db->where('asigned_leads.status_lead_type_id', $status_lead_type_id);
    $this->db->group_end();
    if ($wd != null) {
      $this->db->group_start();
      foreach ($wd as $key => $value) {
        $this->db->where('leads.' . $key, $value);
      }
      $this->db->group_end();
    }
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }
  public function getUserAllLeads($oc, $ov, $limit, $start, $wd, $staff_id, $awd)
  {
    $this->db->select('leads.*,asigned_leads.created_at as asign_at,asigned_leads.called as l_called,asigned_leads.wapp as l_wapp,asigned_leads.lead_status_id as c_status_id,asigned_leads.lead_sub_status_id as c_sub_status_id,lead_statuses.title as c_lead_status,lead_sub_statuses.sub_status as c_sub_status,lead_followup_statuses.status as lf_status');
    $this->db->from('leads');
    $this->db->join('asigned_leads', 'asigned_leads.std_id = leads.id');
    $this->db->join('lead_followup_statuses', 'lead_followup_statuses.id = leads.lead_follow_status', 'left');
    $this->db->join('lead_statuses', 'lead_statuses.id = asigned_leads.lead_status_id', 'left');
    $this->db->join('lead_sub_statuses', 'lead_sub_statuses.id = asigned_leads.lead_sub_status_id', 'left');
    $this->db->group_start();
    $this->db->where('asigned_leads.clr_id', $staff_id);
    foreach ($awd as $key => $value) {
      $this->db->where('asigned_leads.' . $key, $value);
    }
    $this->db->group_end();
    $this->db->group_start();
    foreach ($wd as $key => $value) {
      $this->db->where('leads.' . $key, $value);
    }
    $this->db->order_by('leads.' . $oc, $ov);
    $this->db->group_end();
    $this->db->limit($limit, $start);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function CountUserAllLeads($wd, $staff_id, $awd)
  {
    $this->db->select('leads.*,asigned_leads.created_at as asign_at,asigned_leads.called as l_called,asigned_leads.wapp as l_wapp');
    $this->db->from('leads');
    $this->db->group_start();
    $this->db->join('asigned_leads', 'asigned_leads.std_id = leads.id');
    $this->db->where('asigned_leads.clr_id', $staff_id);
    foreach ($awd as $key => $value) {
      $this->db->where('asigned_leads.' . $key, $value);
    }
    $this->db->group_end();
    $this->db->group_start();
    foreach ($wd as $key => $value) {
      $this->db->where('leads.' . $key, $value);
    }
    $this->db->group_end();
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }
  public function getUserSearchLeads($oc, $ov, $limit, $start, $department_id, $key, $staff_id)
  {
    $this->db->select('leads.*,asigned_leads.created_at as asign_at,asigned_leads.called as l_called,asigned_leads.wapp as l_wapp,asigned_leads.lead_status_id as c_status_id,asigned_leads.lead_sub_status_id as c_sub_status_id,lead_statuses.title as c_lead_status,lead_sub_statuses.sub_status as c_sub_status');
    $this->db->from('asigned_leads');
    $this->db->group_start();
    $this->db->join('leads', 'asigned_leads.std_id = leads.id');
    $this->db->join('lead_statuses', 'lead_statuses.id = asigned_leads.lead_status_id', 'left');
    $this->db->join('lead_sub_statuses', 'lead_sub_statuses.id = asigned_leads.lead_sub_status_id', 'left');
    $this->db->where('name like "%' . $key . '%" or email like "%' . $key . '%" or mobile like "%' . $key . '%"');
    $this->db->order_by('leads.' . $oc, $ov);
    $this->db->group_end();
    $this->db->group_start();
    $this->db->group_by('asigned_leads.std_id');
    $this->db->where('asigned_leads.clr_id', $staff_id);
    $this->db->where('asigned_leads.department_id', $department_id);
    $this->db->group_end();
    $this->db->limit($limit, $start);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->result();
    } else {
      return false;
    }
  }
  public function CountUserSearchLeads($department_id, $key, $staff_id)
  {
    $this->db->from('asigned_leads');
    $this->db->join('leads', 'asigned_leads.std_id = leads.id');
    $this->db->group_start();
    $this->db->where('name like "%' . $key . '%" or email like "%' . $key . '%" or mobile like "%' . $key . '%"');
    $this->db->group_end();
    $this->db->group_start();
    $this->db->where('asigned_leads.clr_id', $staff_id);
    $this->db->group_by('asigned_leads.std_id');
    $this->db->group_end();
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
      return $query->num_rows();
    } else {
      return $query->num_rows();
    }
  }
}
