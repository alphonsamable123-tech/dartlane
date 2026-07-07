<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Booking_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_available($car_type) {
        $this->db->select('*');
        $this->db->from('car_master');
        $this->db->where('active', 1); // Only fetch active cars

        if (!empty($car_type)) {
            // Matches the 'product_group' column in your database
            $this->db->where('product_group', $car_type);
        }

        return $this->db->get()->result();
    }
}