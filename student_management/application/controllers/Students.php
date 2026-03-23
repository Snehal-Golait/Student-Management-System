<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Students extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
        $this->load->model(['Student_model', 'Course_model']);
    }

    public function index() {
        $data['title']    = 'Students';
        $data['students'] = $this->Student_model->get_all_with_course();
        $this->load->view('layouts/header', $data);
        $this->load->view('students/index', $data);
        $this->load->view('layouts/footer');
    }

    public function view($id) {
        $student = $this->Student_model->get_by_id($id);
        if (!$student) { show_404(); }
        $data['title']   = 'View Student';
        $data['student'] = $student;
        $data['attendance'] = $this->Student_model->get_attendance_summary($id);
        $this->load->view('layouts/header', $data);
        $this->load->view('students/view', $data);
        $this->load->view('layouts/footer');
    }

    public function add() {
        $data['title']   = 'Add Student';
        $data['courses'] = $this->Course_model->get_active();

        if ($this->input->post()) {
            $this->_set_validation_rules();
            if ($this->form_validation->run() == FALSE) {
                $data['error'] = validation_errors();
            } else {
                $student_data = $this->_get_post_data();
                // Handle photo upload
                $photo = $this->_upload_photo();
                if ($photo !== FALSE) {
                    $student_data['photo'] = $photo;
                }
                if ($this->Student_model->insert($student_data)) {
                    $this->session->set_flashdata('success', 'Student added successfully!');
                    redirect('students');
                } else {
                    $data['error'] = 'Failed to add student. Email or Student ID may already exist.';
                }
            }
        }
        $this->load->view('layouts/header', $data);
        $this->load->view('students/form', $data);
        $this->load->view('layouts/footer');
    }

    public function edit($id) {
        $student = $this->Student_model->get_by_id($id);
        if (!$student) { show_404(); }

        $data['title']   = 'Edit Student';
        $data['student'] = $student;
        $data['courses'] = $this->Course_model->get_active();

        if ($this->input->post()) {
            $this->_set_validation_rules($id);
            if ($this->form_validation->run() == FALSE) {
                $data['error'] = validation_errors();
            } else {
                $student_data = $this->_get_post_data();
                $photo = $this->_upload_photo();
                if ($photo !== FALSE) {
                    $student_data['photo'] = $photo;
                }
                if ($this->Student_model->update($id, $student_data)) {
                    $this->session->set_flashdata('success', 'Student updated successfully!');
                    redirect('students');
                } else {
                    $data['error'] = 'Failed to update student.';
                }
            }
        }
        $this->load->view('layouts/header', $data);
        $this->load->view('students/form', $data);
        $this->load->view('layouts/footer');
    }

    public function delete($id) {
        $student = $this->Student_model->get_by_id($id);
        if (!$student) { show_404(); }
        $this->Student_model->delete($id);
        $this->session->set_flashdata('success', 'Student deleted successfully!');
        redirect('students');
    }

    private function _set_validation_rules($id = NULL) {
        $email_rule = 'required|valid_email|is_unique[students.email]';
        $sid_rule   = 'required|is_unique[students.student_id]';
        if ($id) {
            $email_rule = "required|valid_email|is_unique[students.email.id.{$id}]";
            $sid_rule   = "required|is_unique[students.student_id.id.{$id}]";
        }
        $this->form_validation->set_rules('student_id',  'Student ID',    $sid_rule);
        $this->form_validation->set_rules('first_name',  'First Name',    'required|min_length[2]');
        $this->form_validation->set_rules('last_name',   'Last Name',     'required|min_length[2]');
        $this->form_validation->set_rules('email',       'Email',         $email_rule);
        $this->form_validation->set_rules('phone',       'Phone',         'required');
        $this->form_validation->set_rules('course_id',   'Course',        'required');
    }

    private function _get_post_data() {
        return [
            'student_id'      => $this->input->post('student_id'),
            'first_name'      => $this->input->post('first_name'),
            'last_name'       => $this->input->post('last_name'),
            'email'           => $this->input->post('email'),
            'phone'           => $this->input->post('phone'),
            'dob'             => $this->input->post('dob'),
            'gender'          => $this->input->post('gender'),
            'address'         => $this->input->post('address'),
            'course_id'       => $this->input->post('course_id'),
            'enrollment_date' => $this->input->post('enrollment_date') ?: date('Y-m-d'),
            'status'          => $this->input->post('status') ?: 'active',
        ];
    }

    private function _upload_photo() {
        if (!empty($_FILES['photo']['name'])) {
            $config = [
                'upload_path'   => './assets/uploads/',
                'allowed_types' => 'jpg|jpeg|png|gif',
                'max_size'      => 2048,
                'encrypt_name'  => TRUE,
            ];
            if (!is_dir('./assets/uploads/')) {
                mkdir('./assets/uploads/', 0777, TRUE);
            }
            $this->load->library('upload', $config);
            if ($this->upload->do_upload('photo')) {
                return $this->upload->data('file_name');
            }
        }
        return FALSE;
    }
}
