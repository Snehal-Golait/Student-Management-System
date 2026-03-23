<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    protected $table = 'users';

    public function login($email, $password) {
        $user = $this->db->get_where($this->table, ['email' => $email])->row();
        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        return FALSE;
    }

    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }
}
