<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Fktp_model extends CI_Model
{
    protected $table = 'fktp';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get all FKTP records ordered by name
     */
    public function get_all($order_by = 'nama_fktp', $order = 'ASC')
    {
        $this->db->order_by($order_by, $order);
        return $this->db->get($this->table)->result_array();
    }

    /**
     * Get single FKTP by ID
     */
    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row_array();
    }

    /**
     * Insert new FKTP
     */
    public function insert($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->insert($this->table, $data);
    }

    /**
     * Update FKTP by ID
     */
    public function update($id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    /**
     * Delete FKTP by ID
     */
    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }
}
