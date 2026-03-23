<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function index() {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }
        redirect('login');
    }

    public function login() {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        $data = ['title' => 'Login - Student Management System'];

        if ($this->input->post()) {
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

            if ($this->form_validation->run() == FALSE) {
                $data['error'] = 'Please fill in all fields correctly.';
            } else {
                $email = $this->input->post('email');
                $password = $this->input->post('password');
                $user = $this->User_model->login($email, $password);

                if ($user) {
                    $this->session->set_userdata([
                        'logged_in' => TRUE,
                        'user_id'   => $user->id,
                        'user_name' => $user->name,
                        'user_email'=> $user->email,
                        'user_role' => $user->role,
                    ]);
                    redirect('dashboard');
                } else {
                    $data['error'] = 'Invalid email or password.';
                }
            }
        }

        $this->load->view('auth/login', $data);
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('login');
    }
}
