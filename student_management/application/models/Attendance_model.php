<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Attendance_model extends CI_Model {

    protected $table = 'attendance';

    public function get_all_with_details() {
        return $this->db
            ->select('attendance.*, CONCAT(students.first_name," ",students.last_name) as student_name, students.student_id as student_code, courses.course_name')
            ->from($this->table)
            ->join('students', 'students.id = attendance.student_id')
            ->join('courses', 'courses.id = attendance.course_id')
            ->order_by('attendance.date', 'DESC')
            ->limit(100)
            ->get()->result();
    }

    public function get_by_course_date($course_id, $date) {
        $rows = $this->db->get_where($this->table, ['course_id' => $course_id, 'date' => $date])->result();
        $map = [];
        foreach ($rows as $r) {
            $map[$r->student_id] = $r->status;
        }
        return $map;
    }

    public function get_report($student_id, $course_id, $from, $to) {
        $this->db->select('attendance.*, CONCAT(students.first_name," ",students.last_name) as student_name, courses.course_name');
        $this->db->from($this->table);
        $this->db->join('students', 'students.id = attendance.student_id');
        $this->db->join('courses', 'courses.id = attendance.course_id');
        if ($student_id) $this->db->where('attendance.student_id', $student_id);
        if ($course_id)  $this->db->where('attendance.course_id', $course_id);
        if ($from) $this->db->where('attendance.date >=', $from);
        if ($to)   $this->db->where('attendance.date <=', $to);
        $this->db->order_by('attendance.date', 'DESC');
        return $this->db->get()->result();
    }

    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    public function delete_by_course_date($course_id, $date) {
        return $this->db->delete($this->table, ['course_id' => $course_id, 'date' => $date]);
    }

    public function count_today($status) {
        return $this->db->where(['status' => $status, 'date' => date('Y-m-d')])->count_all_results($this->table);
    }

    public function get_weekly_stats() {
        $results = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $present = $this->db->where(['status'=>'present','date'=>$date])->count_all_results($this->table);
            $absent  = $this->db->where(['status'=>'absent','date'=>$date])->count_all_results($this->table);
            $results[] = ['date'=>date('D', strtotime($date)), 'present'=>$present, 'absent'=>$absent];
        }
        return $results;
    }
}
