<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notice_model extends CI_Model {
    
    public function get_recent_notices($limit = 5) {
        return $this->db->where('target', 'All')
                       ->or_where('target', 'Student')
                       ->where('status', 'active')
                       ->order_by('created_at', 'DESC')
                       ->limit($limit)
                       ->get('notices')
                       ->result_array();
    }
}