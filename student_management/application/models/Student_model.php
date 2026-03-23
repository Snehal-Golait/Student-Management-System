<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Student_model extends CI_Model {

    protected $table = 'students';

    public function get_all_with_course() {
        return $this->db
            ->select('students.*, courses.course_name, courses.course_code')
            ->from($this->table)
            ->join('courses', 'courses.id = students.course_id', 'left')
            ->order_by('students.created_at', 'DESC')
            ->get()->result();
    }

    public function get_by_id($id) {
        return $this->db
            ->select('students.*, courses.course_name, courses.course_code')
            ->from($this->table)
            ->join('courses', 'courses.id = students.course_id', 'left')
            ->where('students.id', $id)
            ->get()->row();
    }

    public function get_by_course($course_id) {
        return $this->db
            ->get_where($this->table, ['course_id' => $course_id, 'status' => 'active'])
            ->result();
    }

    public function get_recent($limit = 5) {
        return $this->db
            ->select('students.*, courses.course_name')
            ->from($this->table)
            ->join('courses', 'courses.id = students.course_id', 'left')
            ->order_by('students.created_at', 'DESC')
            ->limit($limit)
            ->get()->result();
    }

    public function insert($data) {
        return $this->db->insert($this->table, $data) ? $this->db->insert_id() : FALSE;
    }

    public function update($id, $data) {
        return $this->db->update($this->table, $data, ['id' => $id]);
    }

    public function delete($id) {
        return $this->db->delete($this->table, ['id' => $id]);
    }

    public function count_all() {
        return $this->db->count_all($this->table);
    }

    public function count_by_status($status) {
        return $this->db->where('status', $status)->count_all_results($this->table);
    }

    public function get_attendance_summary($student_id) {
        return $this->db
            ->select('status, COUNT(*) as count')
            ->where('student_id', $student_id)
            ->group_by('status')
            ->get('attendance')->result();
    }
}
