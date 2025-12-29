<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Student_model');
        $this->load->library('form_validation');
        $this->load->database();
        $this->load->helper('url');
    }
    
    // Login Page
    public function login() {
        // If already logged in, redirect to dashboard
        if($this->session->userdata('logged_in')) {
            redirect('student/dashboard');
        }
        
        $data['site_name'] = "Student Portal";
        
        if($this->input->post()) {
            $this->form_validation->set_rules('username', 'Username/Email', 'required');
            $this->form_validation->set_rules('password', 'Password', 'required');
            
            if($this->form_validation->run() == TRUE) {
                $username = $this->input->post('username');
                $password = $this->input->post('password');
                
                // Check student authentication
                $student = $this->Student_model->authenticate($username, $password);
                
                if($student) {
                    // Set session data
                    $session_data = array(
                        'user_id' => $student['id'],
                        'student_id' => $student['student_id'],
                        'roll_no' => $student['roll_no'],
                        'username' => $student['email'],
                        'name' => $student['first_name'] . ' ' . $student['last_name'],
                        'email' => $student['email'],
                        'course_id' => $student['course_id'],
                        'semester' => $student['semester'],
                        'section' => $student['section'],
                        'user_type' => 'student',
                        'profile_pic' => $student['photo'] ?? '',
                        'logged_in' => TRUE
                    );
                    
                    $this->session->set_userdata($session_data);
                    
                  
                    
                    // Redirect to dashboard
                    redirect('student/dashboard');
                } else {
                    $data['error'] = 'Invalid username or password';
                }
            }
        }
        
        $this->load->view('auth/login', $data);
    }
    
    // Registration Page
    public function student_register() {
        // If already logged in, redirect to dashboard
        if($this->session->userdata('logged_in')) {
            redirect('student/dashboard');
        }
        
        $data['site_name'] = "Student Portal";
        $data['courses'] = $this->db->get('courses')->result_array();
        
        if($this->input->post()) {
            // Set validation rules
            $this->form_validation->set_rules('student_id', 'Student ID', 'required|is_unique[students.student_id]');
            $this->form_validation->set_rules('roll_no', 'Roll Number', 'required|is_unique[students.roll_no]');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[students.email]');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');
            $this->form_validation->set_rules('first_name', 'First Name', 'required');
            $this->form_validation->set_rules('last_name', 'Last Name', 'required');
            $this->form_validation->set_rules('course_id', 'Course', 'required|numeric');
            
            if($this->form_validation->run() == TRUE) {
                // Prepare student data for database
                $student_data = array(
                    'student_id' => $this->input->post('student_id'),
                    'roll_no' => $this->input->post('roll_no'),
                    'first_name' => $this->input->post('first_name'),
                    'last_name' => $this->input->post('last_name'),
                    'email' => $this->input->post('email'),
                    'mobile' => $this->input->post('mobile'),
                    'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                    'dob' => $this->input->post('dob'),
                    'gender' => $this->input->post('gender'),
                    'father_name' => $this->input->post('father_name'),
                    'mother_name' => $this->input->post('mother_name'),
                    'address' => $this->input->post('address'),
                    'city' => $this->input->post('city'),
                    'state' => $this->input->post('state'),
                    'pincode' => $this->input->post('pincode'),
                    'course_id' => $this->input->post('course_id'),
                    'semester' => $this->input->post('semester'),
                    'section' => $this->input->post('section'),
                    'admission_date' => $this->input->post('admission_date') ?: date('Y-m-d'),
                    'status' => 'active',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                );
                
                // Handle photo upload if provided
                if(!empty($_FILES['photo']['name'])) {
                    $config['upload_path'] = './assets/uploads/profile/';
                    $config['allowed_types'] = 'jpg|jpeg|png|gif';
                    $config['max_size'] = 2048;
                    $config['file_name'] = 'student_' . time() . '_' . rand(1000, 9999);
                    
                    $this->load->library('upload', $config);
                    
                    if($this->upload->do_upload('photo')) {
                        $upload_data = $this->upload->data();
                        $student_data['photo'] = 'assets/uploads/profile/' . $upload_data['file_name'];
                    }
                }
                
                // Insert into database
                $student_id = $this->Student_model->insert($student_data);
                
                if($student_id) {
                    // Auto login after registration
                    $student = $this->Student_model->get_by_id($student_id);
                    
                    $session_data = array(
                        'user_id' => $student['id'],
                        'student_id' => $student['student_id'],
                        'roll_no' => $student['roll_no'],
                        'username' => $student['email'],
                        'name' => $student['first_name'] . ' ' . $student['last_name'],
                        'email' => $student['email'],
                        'course_id' => $student['course_id'],
                        'semester' => $student['semester'],
                        'section' => $student['section'],
                        'user_type' => 'student',
                        'profile_pic' => $student['photo'] ?? '',
                        'logged_in' => TRUE
                    );
                    
                    $this->session->set_userdata($session_data);
                    
                    // Redirect to dashboard
                    redirect('student/dashboard');
                } else {
                    $data['error'] = 'Registration failed. Please try again.';
                }
            }
        }
        
        $this->load->view('auth/student_register', $data);
    }
    
    // Logout
    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
    
    // Forgot Password
    public function forgot_password() {
        $data['site_name'] = "Student Portal";
        $this->load->view('auth/forgot_password', $data);
    }
}