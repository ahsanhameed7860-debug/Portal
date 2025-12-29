<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Student_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
    }
 
    
 
    // Update last login
    public function update_last_login($student_id) {
        return $this->db->where('id', $student_id)
                       ->update('students', array('last_login' => date('Y-m-d H:i:s')));
    }
    
    // Check if email exists
    public function email_exists($email) {
        return $this->db->where('email', $email)->count_all_results('students') > 0;
    }
    
    // Check if student_id exists
    public function student_id_exists($student_id) {
        return $this->db->where('student_id', $student_id)->count_all_results('students') > 0;
    }
    
    // Check if roll_no exists
    public function roll_no_exists($roll_no) {
        return $this->db->where('roll_no', $roll_no)->count_all_results('students') > 0;
    }

    public function authenticate($username, $password) {
        $this->db->where('email', $username)
                ->or_where('student_id', $username)
                ->or_where('roll_no', $username);
        $student = $this->db->get('students')->row_array();
        
        if($student && password_verify($password, $student['password'])) {
            if($student['status'] == 'active') {
                return $student;
            }
        }
        return FALSE;
    }
    
    public function get_profile($student_id) {
        $this->db->select('s.*, c.course_name, c.course_code');
        $this->db->from('students s');
        $this->db->join('courses c', 's.course_id = c.id', 'left');
        $this->db->where('s.id', $student_id);
        return $this->db->get()->row_array();
    }
    
    public function get_by_id($student_id) {
        return $this->db->where('id', $student_id)->get('students')->row_array();
    }
    
    public function insert($data) {
        $this->db->insert('students', $data);
        return $this->db->insert_id();
    }
    
    public function update($student_id, $data) {
        return $this->db->where('id', $student_id)->update('students', $data);
    }
    
    public function get_attendance_summary($student_id) {
        $total = $this->db->where('student_id', $student_id)->count_all_results('attendance');
        $present = $this->db->where('student_id', $student_id)
                           ->where('status', 'Present')
                           ->count_all_results('attendance');
        $absent = $this->db->where('student_id', $student_id)
                          ->where('status', 'Absent')
                          ->count_all_results('attendance');
        $leave = $this->db->where('student_id', $student_id)
                         ->where('status', 'Leave')
                         ->count_all_results('attendance');
        
        return [
            'total' => $total,
            'present' => $present,
            'absent' => $absent,
            'leave' => $leave,
            'percentage' => $total > 0 ? round(($present / $total) * 100, 2) : 0
        ];
    }
    
    public function get_monthly_attendance($student_id, $month, $year) {
        $start_date = date("$year-$month-01");
        $end_date = date("$year-$month-t", strtotime($start_date));
        
        return $this->db->select('a.*, s.subject_code, s.subject_name, t.first_name as teacher_fname, t.last_name as teacher_lname')
                       ->from('attendance a')
                       ->join('subjects s', 'a.subject_id = s.id', 'left')
                       ->join('teachers t', 'a.marked_by = t.id', 'left')
                       ->where('a.student_id', $student_id)
                       ->where("DATE(a.date) BETWEEN '$start_date' AND '$end_date'")
                       ->order_by('a.date', 'DESC')
                       ->get()
                       ->result_array();
    }
    
    public function get_recent_marks($student_id, $limit = 5) {
        return $this->db->select('m.*, s.subject_code, s.subject_name, s.credit_hours')
                       ->from('marks m')
                       ->join('subjects s', 'm.subject_id = s.id')
                       ->where('m.student_id', $student_id)
                       ->order_by('m.created_at', 'DESC')
                       ->limit($limit)
                       ->get()
                       ->result_array();
    }
    
    public function get_all_marks($student_id) {
        return $this->db->select('m.*, s.subject_code, s.subject_name, s.credit_hours')
                       ->from('marks m')
                       ->join('subjects s', 'm.subject_id = s.id')
                       ->where('m.student_id', $student_id)
                       ->order_by('s.semester', 'ASC')
                       ->order_by('s.subject_code', 'ASC')
                       ->get()
                       ->result_array();
    }
    
    public function get_upcoming_assignments($student_id) {
        $student = $this->get_profile($student_id);
        
        return $this->db->select('a.*, s.subject_name')
                       ->from('assignments a')
                       ->join('subjects s', 'a.subject_id = s.id')
                       ->where('s.course_id', $student['course_id'])
                       ->where('s.semester', $student['semester'])
                       ->where('a.deadline >', date('Y-m-d H:i:s'))
                       ->order_by('a.deadline', 'ASC')
                       ->limit(5)
                       ->get()
                       ->result_array();
    }
    
    public function get_assignments($student_id) {
        $student = $this->get_profile($student_id);
        
        return $this->db->select('a.*, s.subject_name, t.first_name as teacher_fname, t.last_name as teacher_lname')
                       ->from('assignments a')
                       ->join('subjects s', 'a.subject_id = s.id')
                       ->join('teachers t', 'a.teacher_id = t.id')
                       ->where('s.course_id', $student['course_id'])
                       ->where('s.semester', $student['semester'])
                       ->order_by('a.deadline', 'ASC')
                       ->get()
                       ->result_array();
    }
    
    public function get_my_submissions($student_id) {
        return $this->db->select('as.*, a.title, a.deadline, s.subject_name')
                       ->from('assignment_submissions as')
                       ->join('assignments a', 'as.assignment_id = a.id')
                       ->join('subjects s', 'a.subject_id = s.id')
                       ->where('as.student_id', $student_id)
                       ->order_by('as.submitted_at', 'DESC')
                       ->get()
                       ->result_array();
    }
    
    public function get_issued_books($student_id) {
        return $this->db->select('bi.*, b.title, b.author, b.isbn')
                       ->from('book_issues bi')
                       ->join('books b', 'bi.book_id = b.id')
                       ->where('bi.student_id', $student_id)
                       ->where('bi.status', 'issued')
                       ->order_by('bi.issue_date', 'DESC')
                       ->get()
                       ->result_array();
    }
    
}