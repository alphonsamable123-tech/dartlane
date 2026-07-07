<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Solution_model extends CO_Core_Model
{
    protected $tableName = 'solution';

    public function __construct()
    {
        parent::__construct($this->tableName);
    }

    public function add($data)
    {
        return $this->insert($data);
    }

    /**
     * FIXED: Uses standard CI update logic
     */
    public function update($data, $id)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->tableName, $data);
    }

    public function get_all_solution($filter = array())
    {
        $this->db->select('p.*');
        $this->db->from($this->tableName . ' as p');
        $this->db->where('p.id >', 0);

        if (!empty($filter['id'])) {
            $this->db->where_in('p.id', explode(',', $filter['id']));
        }
        if (!empty($filter['category_id'])) {
            $this->db->where('p.category_id', $filter['category_id']);
        }
        if (!empty($filter['title'])) {
            $this->db->like('p.title', $filter['title']);
        }
        if (!empty($filter['language_id'])) {
            $this->db->where('p.language', $filter['language_id']);
        }
        if (isset($filter['active']) && $filter['active'] !== 'all') {
            $this->db->where('p.active', $filter['active']);
        }

        $this->db->order_by('created_at', 'asc');

        if (isset($filter['limit'])) {
            $this->db->limit($filter['limit']);
        }

        $query = $this->db->get();
        return $query->result();
    }

    public function get($id, $lang = '', $active = TRUE)
    {
        $where = array('id' => $id);
        if ($active === TRUE) {
            $where['active'] = '1';
        }
        if ($lang != '') {
            $where['language'] = $lang;
        }
        return $this->select("*", $where, TRUE);
    }

    public function disable($id = '')
    {
        if (!$id) return FALSE;
        
        $this->db->group_start()
                 ->where('id', $id)
                 ->or_where('language_parent', $id)
                 ->group_end();
        
        return $this->db->update($this->tableName, ['active' => '0']);
    }

    public function enable($id = '')
    {
        if (!$id) return FALSE;

        $this->db->group_start()
                 ->where('id', $id)
                 ->or_where('language_parent', $id)
                 ->group_end();

        return $this->db->update($this->tableName, ['active' => '1']);
    }

  public function get_by_slug($slug, $lang = '', $active = TRUE)
{
    $this->db->where('title_slug', $slug);
    if ($active) $this->db->where('active', '1');
    
    // row() returns a single object, exactly what your controller expects
    return $this->db->get($this->tableName)->row(); 
}

    public function delete_solution($id)
    {
        return $this->db->delete($this->tableName, array('id' => (int)$id));
    }

    public function get_solution_without_status($id)
    {
        return $this->db->get_where($this->tableName, array('id' => (int)$id))->result();
    }

    public function get_solution_by_category($category_id, $lang = 1, $active = TRUE)
    {
        $where = array(
            'category_id' => $category_id,
            'language'    => $lang
        );
        if ($active === TRUE) {
            $where['active'] = '1';
        }
        return $this->select("*", $where, FALSE);
    }
}