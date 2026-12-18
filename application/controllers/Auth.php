<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller Auth
 *
 * Fitur: register, login, logout, forgot password, reset password.
 * Status login disimpan dengan Session Library CodeIgniter 3.
 */
class Auth extends CI_Controller {

  public function __construct() {
    parent::__construct();
    $this->load->helper(array('form', 'url'));
    $this->load->library('form_validation');
  }

  /* ------------------------------------------------------------------
   * HALAMAN AWAL (default controller): arahkan sesuai status login
   * ---------------------------------------------------------------- */
  public function index() {
    if ($this->session->userdata('is_logged_in')) {
      redirect('dashboard');
    }
    redirect('login');
  }

  /* ------------------------------------------------------------------
   * REGISTER
   * ---------------------------------------------------------------- */
  public function register() {
    $this->form_validation->set_rules('name', 'Nama', 'required|trim|min_length[3]');
    $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
    $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[6]');
    $this->form_validation->set_rules('passconf', 'Konf. Password', 'required|trim|matches[password]');

    if ($this->form_validation->run() === FALSE) {
      $this->load->view('auth/register');
      return;
    }

    // Cek email duplikat via Query Builder
    $email = $this->input->post('email', TRUE);
    if ($this->db->get_where('users', array('email' => $email))->row()) {
      $this->session->set_flashdata('error', 'Email sudah terdaftar!');
      redirect('register');
    }

    $data = array(
      'name'     => $this->input->post('name', TRUE),
      'email'    => $email,
      'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
    );

    $this->db->insert('users', $data);

    // Flashdata pesan sukses
    $this->session->set_flashdata(
      'success', 'Registrasi berhasil. Silakan login.'
    );
    redirect('auth/login');
  }

  /* ------------------------------------------------------------------
   * LOGIN
   * ---------------------------------------------------------------- */
  public function login() {
    $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
    $this->form_validation->set_rules('password', 'Password', 'required|trim');

    if ($this->form_validation->run() === FALSE) {
      $this->load->view('auth/login');
      return;
    }

    $email = $this->input->post('email', TRUE);
    $user  = $this->db->get_where('users', array('email' => $email))->row();

    if ($user && password_verify($this->input->post('password'), $user->password)) {
      // Session hanya menyimpan id, nama, email, dan flag (bukan password)
      $this->session->set_userdata(array(
        'user_id'      => $user->id,
        'user_name'    => $user->name,
        'user_email'   => $user->email,
        'is_logged_in' => TRUE,
      ));
      redirect('dashboard');
    }

    $this->session->set_flashdata('error', 'Email atau password salah!');
    redirect('login');
  }

  /* ------------------------------------------------------------------
   * FORGOT PASSWORD
   * ---------------------------------------------------------------- */
  public function forgot_password() {
    $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
    if ($this->form_validation->run() === FALSE) {
      $this->load->view('auth/forgot_password');
      return;
    }

    $email = $this->input->post('email', TRUE);
    $user  = $this->db->get_where('users', array('email' => $email))->row();
    if (!$user) {
      $this->session->set_flashdata('error', 'Email tidak terdaftar!');
      redirect('forgot-password');
    }

    // Token 64 karakter acak + kedaluwarsa 1 jam
    $token = bin2hex(random_bytes(32));
    $this->db->where('id', $user->id);
    $this->db->update('users', array(
      'reset_token'      => $token,
      'reset_expires_at' => date('Y-m-d H:i:s', time() + 3600),
    ));

    // Simulasi praktikum: tampilkan link via flashdata (tanpa email eksternal)
    $this->session->set_flashdata('reset_link', site_url('reset-password/' . $token));
    redirect('forgot-password');
  }

  /* ------------------------------------------------------------------
   * RESET PASSWORD
   * ---------------------------------------------------------------- */
  public function reset_password($token) {
    $user = $this->db->get_where('users', array('reset_token' => $token))->row();

    // Token tidak ada ATAU sudah kedaluwarsa -> tolak
    if (!$user || $user->reset_expires_at < date('Y-m-d H:i:s')) {
      $this->session->set_flashdata('error', 'Token tidak valid atau kedaluwarsa!');
      redirect('forgot-password');
    }

    $this->form_validation->set_rules('password', 'Password Baru', 'required|trim|min_length[6]');
    $this->form_validation->set_rules('passconf', 'Konfirmasi', 'required|trim|matches[password]');

    if ($this->form_validation->run() === FALSE) {
      $this->load->view('auth/reset_password', array('token' => $token));
      return;
    }

    // Update password + hapus token setelah berhasil dipakai
    $this->db->where('id', $user->id);
    $this->db->update('users', array(
      'password'         => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
      'reset_token'      => NULL,
      'reset_expires_at' => NULL,
    ));

    $this->session->set_flashdata('success', 'Password berhasil diubah, silakan login.');
    redirect('login');
  }

  /* ------------------------------------------------------------------
   * LOGOUT
   * ---------------------------------------------------------------- */
  public function logout() {
    // Hapus seluruh data session pengguna
    $this->session->sess_destroy();

    // Kembali ke halaman login
    redirect('login');
  }
}
