<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {
    
    protected $data = array();
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper('url');
        
        // Check user authentication
        $this->check_login();
        
        // Set user data
        $this->data['user'] = $this->session->userdata('user');
        $this->data['user_type'] = $this->session->userdata('user_type');
        $this->data['site_name'] = "Student Portal";
    }
    
    protected function check_login() {
        $allowed = array('auth/login', 'auth/register', 'auth/forgot_password', '', 'auth');
        $current = $this->uri->segment(1) . '/' . $this->uri->segment(2);
        
        if(!$this->session->userdata('logged_in') && !in_array($current, $allowed)) {
            redirect('auth/login');
        }
    }
    
    protected function is_student() {
        return $this->session->userdata('user_type') == 'student';
    }
    
    protected function is_teacher() {
        return $this->session->userdata('user_type') == 'teacher';
    }
    
    protected function is_admin() {
        return $this->session->userdata('user_type') == 'admin';
    }
    
    protected function render($view, $template = 'template') {
        $this->data['content'] = $this->load->view($view, $this->data, TRUE);
        $this->load->view('templates/' . $template, $this->data);
    }
    
    protected function json_response($data, $status = TRUE, $message = '') {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => $status,
            'message' => $message,
            'data' => $data
        ]);
        exit();
    }
}