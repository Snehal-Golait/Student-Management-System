<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Courses extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
        $this->load->model('Course_model');
    }

    public function index() {
        $data['title']   = 'Courses';
        $data['courses'] = $this->Course_model->get_with_student_count();
        $this->load->view('layouts/header', $data);
        $this->load->view('courses/index', $data);
        $this->load->view('layouts/footer');
    }

    public function add() {
        $data['title'] = 'Add Course';
        if ($this->input->post()) {
            $this->form_validation->set_rules('course_code', 'Course Code', 'required|is_unique[courses.course_code]');
            $this->form_validation->set_rules('course_name', 'Course Name', 'required');
            $this->form_validation->set_rules('credits',     'Credits',     'required|integer');
            if ($this->form_validation->run() == FALSE) {
                $data['error'] = validation_errors();
            } else {
                $this->Course_model->insert([
                    'course_code' => $this->input->post('course_code'),
                    'course_name' => $this->input->post('course_name'),
                    'description' => $this->input->post('description'),
                    'credits'     => $this->input->post('credits'),
                    'status'      => $this->input->post('status') ?: 'active',
                ]);
                $this->session->set_flashdata('success', 'Course added successfully!');
                redirect('courses');
            }
        }
        $this->load->view('layouts/header', $data);
        $this->load->view('courses/form', $data);
        $this->load->view('layouts/footer');
    }

    public function edit($id) {
        $course = $this->Course_model->get_by_id($id);
        if (!$course) { show_404(); }
        $data['title']  = 'Edit Course';
        $data['course'] = $course;
        if ($this->input->post()) {
            $this->form_validation->set_rules('course_code', 'Course Code', "required|is_unique[courses.course_code.id.{$id}]");
            $this->form_validation->set_rules('course_name', 'Course Name', 'required');
            $this->form_validation->set_rules('credits',     'Credits',     'required|integer');
            if ($this->form_validation->run() == FALSE) {
                $data['error'] = validation_errors();
            } else {
                $this->Course_model->update($id, [
                    'course_code' => $this->input->post('course_code'),
                    'course_name' => $this->input->post('course_name'),
                    'description' => $this->input->post('description'),
                    'credits'     => $this->input->post('credits'),
                    'status'      => $this->input->post('status'),
                ]);
                $this->session->set_flashdata('success', 'Course updated successfully!');
                redirect('courses');
            }
        }
        $this->load->view('layouts/header', $data);
        $this->load->view('courses/form', $data);
        $this->load->view('layouts/footer');
    }

    public function delete($id) {
        $this->Course_model->delete($id);
        $this->session->set_flashdata('success', 'Course deleted!');
        redirect('courses');
    }
}
