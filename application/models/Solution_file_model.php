<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Solution_file_model extends CO_Core_Model {

    protected $tableName = 'solution_files';

    public function __construct() {
        parent::__construct($this->tableName);
    }

    public function add($data) {
        return $this->insert($data);
    }

   public function update($data, $id) {
    $this->db->where('id', (int)$id);
    return $this->db->update($this->tableName, $data);
}

    public function get_all_files($where = '') {
        return $this->select("*", $where);
    }

    public function get_solution_files($id, $active = FALSE) {
        $where = "id='$id'";
        if ($active == TRUE) {
            $where .= " AND active='1'";
        }
        return $this->select("*", $where, TRUE);
    }

    public function get_file($filter = array()) {
        $query = "select f.*,fd.id as description_id, fd.title as title, fd.description as description from solution_files as f 
		left join solution_file_description as fd on fd.file_id= f.id where f.id>0";
        if (!empty($filter['file_id'])) {
            $query .= " AND f.id='" . $filter['file_id'] . "'";
        }
        if (!empty($filter['solution_id'])) {
            $query .= " AND f.solution_id='" . $filter['solution_id'] . "'";
        }
        if (!empty($filter['active'])) {
            $query .= " AND f.active='" . $filter['active'] . "'";
        }
        if (!empty($filter['language'])) {
            $query .= " AND fd.language='" . $filter['language'] . "'";
        }
        return $this->full_query($query, false);
    }

    public function get_files($filter = array()) {
        $query = "select f.*,fd.id as description_id, fd.title as title, fd.description as description from solution_files as f 
		left join solution_file_description as fd on fd.file_id= f.id where f.id>0";
        if (!empty($filter['solution_id'])) {
            $query .= " AND f.solution_id='" . $filter['solution_id'] . "'";
        }
        if (!empty($filter['file_id'])) {
            $query .= " AND f.id='" . $filter['file_id'] . "'";
        }
        if (!empty($filter['file_for'])) {
            $query .= " AND f.file_for='" . $filter['file_for'] . "'";
        }
        if (!empty($filter['file_type'])) {
            $query .= " AND f.file_type='" . $filter['file_type'] . "'";
        }
        if (!empty($filter['active'])) {
            $query .= " AND f.active='" . $filter['active'] . "'";
        }
        if (!empty($filter['language'])) {
            $query .= " AND fd.language='" . $filter['language'] . "'";
        }
        return $this->full_query($query);
    }

    public function delete_file($file_id) {
        if ($file_id > 0) {
            $query = "delete from solution_files where id='$file_id'";
            return $this->full_query($query);
        }
    }
public function get_video($solution_id) {
    // IMPORTANT: No ->where('active', 1) here so we can find records to update
    return $this->db
        ->where('solution_id', (int)$solution_id)
        ->where('file_for', 'VG')
        ->where('file_type', 'V')
        ->order_by('id', 'DESC')
        ->limit(1)
        ->get('solution_files')
        ->row();
}

public function update_video($id, $file, $user_id) {
    return $this->db->where('id', (int)$id)->update('solution_files', [
        'file'       => $file,
        'active'     => 1, // Make sure it's active again
        'created_at' => time(), // Or use updated_at if you have that column
        'created_by' => (int)$user_id
    ]);
}


}
