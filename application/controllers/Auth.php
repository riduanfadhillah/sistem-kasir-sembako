<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_Sembako');
    }

    public function index() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }

    public function login() {
        // Jika form belum disubmit (GET request), pastikan user dilogout
        if ($this->input->server('REQUEST_METHOD') === 'GET') {
            $this->session->unset_userdata('admin_logged');
            $this->session->unset_userdata('id_admin');
            $this->session->unset_userdata('nama_admin');
            $this->session->unset_userdata('username');
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Login | Toko Sembako';
            $this->load->view('login', $data);
        } else {
            $username = $this->input->post('username', TRUE);
            $password = $this->input->post('password');

            // Coba login sebagai Admin
            $admin = $this->M_Sembako->login_admin($username, $password);
            if ($admin) {
                $session_data = array(
                    'id_admin'     => $admin['id_admin'],
                    'nama_admin'   => $admin['nama_admin'],
                    'username'     => $admin['username'],
                    'email'        => $admin['email'],
                    'admin_logged' => TRUE
                );
                $this->session->set_userdata($session_data);
                $this->session->set_flashdata('success', 'Selamat datang Administrator, Anda berhasil login!');
                redirect('admin');
            }

            // Login Gagal
            $this->session->set_flashdata('error', 'Username atau password salah!');
            redirect('auth/login');
        }
    }


    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
