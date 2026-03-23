<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Attendance extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
        $this->load->model(['Attendance_model', 'Student_model', 'Course_model']);
    }

    public function index() {
        $data['title']      = 'Attendance';
        $data['records']    = $this->Attendance_model->get_all_with_details();
        $data['courses']    = $this->Course_model->get_active();
        $this->load->view('layouts/header', $data);
        $this->load->view('attendance/index', $data);
        $this->load->view('layouts/footer');
    }

    public function mark() {
        $data['title']    = 'Mark Attendance';
        $data['courses']  = $this->Course_model->get_active();
        $data['students'] = [];

        $course_id = $this->input->get_post('course_id');
        $date      = $this->input->get_post('date') ?: date('Y-m-d');

        if ($course_id) {
            $data['students']        = $this->Student_model->get_by_course($course_id);
            $data['existing']        = $this->Attendance_model->get_by_course_date($course_id, $date);
            $data['selected_course'] = $course_id;
            $data['selected_date']   = $date;
        }

        if ($this->input->post('save_attendance')) {
            $attendance_data = $this->input->post('attendance');
            $save_course = $this->input->post('course_id');
            $save_date   = $this->input->post('date');

            $this->Attendance_model->delete_by_course_date($save_course, $save_date);

            if ($attendance_data) {
                foreach ($attendance_data as $student_id => $status) {
                    $this->Attendance_model->insert([
                        'student_id' => $student_id,
                        'course_id'  => $save_course,
                        'date'       => $save_date,
                        'status'     => $status,
                    ]);
                }
            }
            $this->session->set_flashdata('success', 'Attendance saved successfully!');
            redirect('attendance/mark?course_id='.$save_course.'&date='.$save_date);
        }

        $this->load->view('layouts/header', $data);
        $this->load->view('attendance/mark', $data);
        $this->load->view('layouts/footer');
    }

    public function report() {
        $data['title']    = 'Attendance Report';
        $data['students'] = $this->Student_model->get_all_with_course();
        $data['courses']  = $this->Course_model->get_active();

        $student_id = $this->input->get('student_id');
        $course_id  = $this->input->get('course_id');
        $from       = $this->input->get('from') ?: date('Y-m-01');
        $to         = $this->input->get('to')   ?: date('Y-m-d');

        $data['report']      = $this->Attendance_model->get_report($student_id, $course_id, $from, $to);
        $data['filter']      = compact('student_id','course_id','from','to');

        $this->load->view('layouts/header', $data);
        $this->load->view('attendance/report', $data);
        $this->load->view('layouts/footer');
    }
}
