<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Course_model extends CI_Model {

    protected $table = 'courses';

    public function get_all() {
        return $this->db->order_by('course_name')->get($this->table)->result();
    }

    public function get_active() {
        return $this->db->get_where($this->table, ['status' => 'active'])->result();
    }

    public function get_with_student_count() {
        return $this->db
            ->select('courses.*, COUNT(students.id) as student_count')
            ->from($this->table)
            ->join('students', 'students.course_id = courses.id AND students.status = "active"', 'left')
            ->group_by('courses.id')
            ->order_by('courses.course_name')
            ->get()->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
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
}
