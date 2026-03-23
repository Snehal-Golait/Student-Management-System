<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Student_model', 'Course_model', 'Attendance_model']);
        $this->output->set_content_type('application/json');
    }

    public function students() {
        $method = $this->input->server('REQUEST_METHOD');

        if ($method === 'GET') {
            $students = $this->Student_model->get_all_with_course();
            $this->output->set_output(json_encode([
                'status' => 'success',
                'data'   => $students,
                'count'  => count($students),
            ]));
        } elseif ($method === 'POST') {
            $data = json_decode(file_get_contents('php://input'), TRUE);
            if (!$data) {
                $this->output->set_status_header(400)->set_output(json_encode(['status'=>'error','message'=>'Invalid JSON']));
                return;
            }
            $id = $this->Student_model->insert($data);
            $this->output->set_status_header(201)->set_output(json_encode(['status'=>'success','id'=>$id]));
        }
    }

    public function student($id) {
        $method  = $this->input->server('REQUEST_METHOD');
        $student = $this->Student_model->get_by_id($id);

        if (!$student) {
            $this->output->set_status_header(404)->set_output(json_encode(['status'=>'error','message'=>'Student not found']));
            return;
        }

        if ($method === 'GET') {
            $this->output->set_output(json_encode(['status'=>'success','data'=>$student]));
        } elseif ($method === 'PUT') {
            $data = json_decode(file_get_contents('php://input'), TRUE);
            $this->Student_model->update($id, $data);
            $this->output->set_output(json_encode(['status'=>'success','message'=>'Updated']));
        } elseif ($method === 'DELETE') {
            $this->Student_model->delete($id);
            $this->output->set_output(json_encode(['status'=>'success','message'=>'Deleted']));
        }
    }

    public function dashboard_stats() {
        $stats = [
            'total_students'  => $this->Student_model->count_all(),
            'active_students' => $this->Student_model->count_by_status('active'),
            'total_courses'   => $this->Course_model->count_all(),
            'today_present'   => $this->Attendance_model->count_today('present'),
            'today_absent'    => $this->Attendance_model->count_today('absent'),
        ];
        $this->output->set_output(json_encode(['status'=>'success','data'=>$stats]));
    }
}
