<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function index() {
        $this->load->view('login');
    }

    public function login() {
    $username = $this->input->post('username');
    $password_input = $this->input->post('password');

    if (!$username || !$password_input) {
        echo "Username atau Password kosong!";
        return;
    }

    $password = md5($password_input);

    $user = $this->db->get_where('users', [
        'username' => $username,
        'password' => $password
    ])->row();

    if ($user) {
        $this->session->set_userdata('login', true);
        redirect('index.php/dashboard');
    } else {
        echo "Login gagal!";
    }
}
    public function logout() {
        $this->session->sess_destroy();
        redirect('index.php/auth');
    }
}