<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Attendance_model extends CI_Model {
    
    public function get_student_summary($student_id) {
        $total = $this->db->where('student_id', $student_id)->count_all_results('attendance');
        $present = $this->db->where('student_id', $student_id)
                           ->where('status', 'Present')
                           ->count_all_results('attendance');
        
        return [
            'total' => $total,
            'present' => $present,
            'absent' => $total - $present,
            'percentage' => $total > 0 ? round(($present / $total) * 100, 2) : 0
        ];
    }
}