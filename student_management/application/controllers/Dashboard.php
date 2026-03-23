<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
        $this->load->model(['Student_model', 'Course_model', 'Attendance_model']);
    }

    public function index() {
        $data['title'] = 'Dashboard';
        $data['total_students']  = $this->Student_model->count_all();
        $data['total_courses']   = $this->Course_model->count_all();
        $data['active_students'] = $this->Student_model->count_by_status('active');
        $data['today_present']   = $this->Attendance_model->count_today('present');
        $data['today_absent']    = $this->Attendance_model->count_today('absent');
        $data['recent_students'] = $this->Student_model->get_recent(5);
        $data['course_stats']    = $this->Course_model->get_with_student_count();
        $data['attendance_chart']= $this->Attendance_model->get_weekly_stats();
        $this->load->view('layouts/header', $data);
        $this->load->view('dashboard', $data);
        $this->load->view('layouts/footer');
    }
}
