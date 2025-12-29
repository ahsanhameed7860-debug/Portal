<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        
        // Check if user is logged in
        if(!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        
        // Check if user is student
        if($this->session->userdata('user_type') != 'student') {
            redirect('auth/login');
        }
        
        $this->load->model('Student_model');
        $this->load->model('Attendance_model');
        $this->load->model('Notice_model');
        $this->load->database();
    }
    
    public function index() {
        $student_id = $this->session->userdata('user_id');
        
        // Get student data
        $data['student'] = $this->Student_model->get_profile($student_id);
        
        // Get attendance summary
        $data['attendance_summary'] = $this->get_attendance_summary($student_id);
        
        // Get recent marks
        $data['recent_marks'] = $this->get_recent_marks($student_id, 5);
        
        // Get notices
        $data['notices'] = $this->Notice_model->get_recent_notices(5);
        
        // Get upcoming assignments
        $data['upcoming_assignments'] = $this->get_upcoming_assignments($student_id);
        
        // Get fees summary
        $data['fees_summary'] = $this->get_fees_summary($student_id);
        
        // Get library summary
        $data['library_summary'] = $this->get_library_summary($student_id);
        
        $data['title'] = 'Student Dashboard';
        $this->load->view('templates/header', $data);
        $this->load->view('student/dashboard', $data);
        $this->load->view('templates/footer');
    }
    
    public function profile() {
        $student_id = $this->session->userdata('user_id');
        
        if($this->input->post()) {
            $update_data = array(
                'first_name' => $this->input->post('first_name'),
                'last_name' => $this->input->post('last_name'),
                'mobile' => $this->input->post('mobile'),
                'dob' => $this->input->post('dob'),
                'gender' => $this->input->post('gender'),
                'father_name' => $this->input->post('father_name'),
                'mother_name' => $this->input->post('mother_name'),
                'address' => $this->input->post('address'),
                'city' => $this->input->post('city'),
                'state' => $this->input->post('state'),
                'pincode' => $this->input->post('pincode'),
                'updated_at' => date('Y-m-d H:i:s')
            );
            
            // Handle photo upload
            if(!empty($_FILES['photo']['name'])) {
                $config['upload_path'] = './assets/uploads/profile/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size'] = 2048;
                $config['file_name'] = 'student_' . $student_id . '_' . time();
                
                $this->load->library('upload', $config);
                
                if($this->upload->do_upload('photo')) {
                    $upload_data = $this->upload->data();
                    $update_data['photo'] = 'assets/uploads/profile/' . $upload_data['file_name'];
                }
            }
            
            $this->db->where('id', $student_id)->update('students', $update_data);
            $this->session->set_flashdata('success', 'Profile updated successfully');
            redirect('student/profile');
        }
        
        $data['student'] = $this->Student_model->get_profile($student_id);
        $data['title'] = 'My Profile';
        $this->load->view('templates/header', $data);
        $this->load->view('student/profile', $data);
        $this->load->view('templates/footer');
    }
    
    public function attendance() {
        $student_id = $this->session->userdata('user_id');
        $month = $this->input->get('month') ?: date('m');
        $year = $this->input->get('year') ?: date('Y');
        
        $data['attendance'] = $this->get_monthly_attendance($student_id, $month, $year);
        $data['summary'] = $this->get_attendance_summary($student_id);
        $data['title'] = 'Attendance Record';
        
        $this->load->view('templates/header', $data);
        $this->load->view('student/attendance', $data);
        $this->load->view('templates/footer');
    }
    
    public function marks() {
        $student_id = $this->session->userdata('user_id');
        
        $data['marks'] = $this->get_all_marks($student_id);
        $data['gpa'] = $this->calculate_gpa($student_id);
        $data['title'] = 'Marks & Grades';
        
        $this->load->view('templates/header', $data);
        $this->load->view('student/marks', $data);
        $this->load->view('templates/footer');
    }
    
    public function assignments() {
        $student_id = $this->session->userdata('user_id');
        
        $data['assignments'] = $this->get_assignments($student_id);
        $data['submissions'] = $this->get_my_submissions($student_id);
        $data['title'] = 'Assignments';
        
        $this->load->view('templates/header', $data);
        $this->load->view('student/assignments', $data);
        $this->load->view('templates/footer');
    }
    
    public function submit_assignment($assignment_id) {
        if($this->input->post()) {
            $config['upload_path'] = './assets/uploads/assignments/';
            $config['allowed_types'] = 'pdf|doc|docx|txt|zip|rar';
            $config['max_size'] = 10240;
            $config['file_name'] = 'assignment_' . $assignment_id . '_' . $this->session->userdata('student_id') . '_' . time();
            
            $this->load->library('upload', $config);
            
            if($this->upload->do_upload('assignment_file')) {
                $upload_data = $this->upload->data();
                
                $submission_data = array(
                    'assignment_id' => $assignment_id,
                    'student_id' => $this->session->userdata('user_id'),
                    'submission_file' => 'assets/uploads/assignments/' . $upload_data['file_name'],
                    'submitted_at' => date('Y-m-d H:i:s'),
                    'status' => 'submitted'
                );
                
                $this->db->insert('assignment_submissions', $submission_data);
                $this->session->set_flashdata('success', 'Assignment submitted successfully');
                redirect('student/assignments');
            } else {
                $data['error'] = $this->upload->display_errors();
            }
        }
        
        $data['assignment'] = $this->db->where('id', $assignment_id)->get('assignments')->row_array();
        $data['title'] = 'Submit Assignment';
        
        $this->load->view('templates/header', $data);
        $this->load->view('student/submit_assignment', $data);
        $this->load->view('templates/footer');
    }
    
    public function timetable() {
        $student_id = $this->session->userdata('user_id');
        $student = $this->Student_model->get_profile($student_id);
        
        $data['timetable'] = $this->db->where('course_id', $student['course_id'])
                                     ->where('semester', $student['semester'])
                                     ->where('section', $student['section'])
                                     ->order_by('day', 'ASC')
                                     ->order_by('start_time', 'ASC')
                                     ->get('timetable')
                                     ->result_array();
        $data['title'] = 'Class Timetable';
        
        $this->load->view('templates/header', $data);
        $this->load->view('student/timetable', $data);
        $this->load->view('templates/footer');
    }
    
    public function fees() {
        $student_id = $this->session->userdata('user_id');
        
        $data['fees'] = $this->db->where('student_id', $student_id)
                                ->order_by('due_date', 'DESC')
                                ->get('fees')
                                ->result_array();
        $data['summary'] = $this->get_fees_summary($student_id);
        $data['title'] = 'Fee Details';
        
        $this->load->view('templates/header', $data);
        $this->load->view('student/fees', $data);
        $this->load->view('templates/footer');
    }
    
    public function library() {
        $student_id = $this->session->userdata('user_id');
        
        $data['issued_books'] = $this->get_issued_books($student_id);
        $data['available_books'] = $this->db->where('available >', 0)->limit(20)->get('books')->result_array();
        $data['title'] = 'Library';
        
        $this->load->view('templates/header', $data);
        $this->load->view('student/library', $data);
        $this->load->view('templates/footer');
    }
    
    public function notices() {
        $data['notices'] = $this->db->where('target', 'All')->or_where('target', 'Student')
                                   ->order_by('created_at', 'DESC')
                                   ->get('notices')
                                   ->result_array();
        $data['title'] = 'Notices';
        
        $this->load->view('templates/header', $data);
        $this->load->view('student/notices', $data);
        $this->load->view('templates/footer');
    }
    
    // Helper methods
    private function get_attendance_summary($student_id) {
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
    
    private function get_monthly_attendance($student_id, $month, $year) {
        $start_date = date("$year-$month-01");
        $end_date = date("$year-$month-t", strtotime($start_date));
        
        return $this->db->select('a.*, s.subject_code, s.subject_name')
                       ->from('attendance a')
                       ->join('subjects s', 'a.subject_id = s.id', 'left')
                       ->where('a.student_id', $student_id)
                       ->where("DATE(a.date) BETWEEN '$start_date' AND '$end_date'")
                       ->order_by('a.date', 'DESC')
                       ->get()
                       ->result_array();
    }
    
    private function get_recent_marks($student_id, $limit = 5) {
        return $this->db->select('m.*, s.subject_code, s.subject_name')
                       ->from('marks m')
                       ->join('subjects s', 'm.subject_id = s.id')
                       ->where('m.student_id', $student_id)
                       ->order_by('m.created_at', 'DESC')
                       ->limit($limit)
                       ->get()
                       ->result_array();
    }
    
    private function get_all_marks($student_id) {
        return $this->db->select('m.*, s.subject_code, s.subject_name, s.credit_hours')
                       ->from('marks m')
                       ->join('subjects s', 'm.subject_id = s.id')
                       ->where('m.student_id', $student_id)
                       ->order_by('s.semester', 'ASC')
                       ->order_by('s.subject_code', 'ASC')
                       ->get()
                       ->result_array();
    }
    
    private function get_upcoming_assignments($student_id) {
        $student = $this->Student_model->get_profile($student_id);
        
        if(!$student) return [];
        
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
    
    private function get_assignments($student_id) {
        $student = $this->Student_model->get_profile($student_id);
        
        if(!$student) return [];
        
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
    
    private function get_my_submissions($student_id) {
        return $this->db->select('as.*, a.title, a.deadline, s.subject_name')
                       ->from('assignment_submissions as')
                       ->join('assignments a', 'as.assignment_id = a.id')
                       ->join('subjects s', 'a.subject_id = s.id')
                       ->where('as.student_id', $student_id)
                       ->order_by('as.submitted_at', 'DESC')
                       ->get()
                       ->result_array();
    }
    
    private function get_fees_summary($student_id) {
        $total_due = $this->db->select_sum('amount')
                            ->where('student_id', $student_id)
                            ->where('status', 'unpaid')
                            ->get('fees')
                            ->row()->amount;
        
        $total_paid = $this->db->select_sum('paid_amount')
                             ->where('student_id', $student_id)
                             ->where('status', 'paid')
                             ->get('fees')
                             ->row()->paid_amount;
        
        return [
            'total_due' => $total_due ?: 0,
            'total_paid' => $total_paid ?: 0
        ];
    }
    
    private function get_library_summary($student_id) {
        $issued_books = $this->db->where('student_id', $student_id)
                                ->where('status', 'issued')
                                ->count_all_results('book_issues');
        
        $overdue_books = $this->db->where('student_id', $student_id)
                                 ->where('status', 'overdue')
                                 ->count_all_results('book_issues');
        
        return [
            'issued' => $issued_books,
            'overdue' => $overdue_books
        ];
    }
    
    private function get_issued_books($student_id) {
        return $this->db->select('bi.*, b.title, b.author, b.isbn')
                       ->from('book_issues bi')
                       ->join('books b', 'bi.book_id = b.id')
                       ->where('bi.student_id', $student_id)
                       ->where('bi.status', 'issued')
                       ->order_by('bi.issue_date', 'DESC')
                       ->get()
                       ->result_array();
    }
    
    private function calculate_gpa($student_id) {
        $marks = $this->get_all_marks($student_id);
        
        $total_credits = 0;
        $total_points = 0;
        
        foreach($marks as $mark) {
            $grade_point = $this->get_grade_point($mark['grade']);
            $total_points += $grade_point * $mark['credit_hours'];
            $total_credits += $mark['credit_hours'];
        }
        
        return $total_credits > 0 ? round($total_points / $total_credits, 2) : 0;
    }
    
    private function get_grade_point($grade) {
        $grade_points = [
            'A+' => 4.0, 'A' => 4.0, 'A-' => 3.7,
            'B+' => 3.3, 'B' => 3.0, 'B-' => 2.7,
            'C+' => 2.3, 'C' => 2.0, 'C-' => 1.7,
            'D' => 1.0, 'F' => 0.0
        ];
        
        return isset($grade_points[$grade]) ? $grade_points[$grade] : 0;
    }
}