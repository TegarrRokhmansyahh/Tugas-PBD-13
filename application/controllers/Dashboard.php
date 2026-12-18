<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

  public function __construct() {
    parent::__construct();

    // Cegah browser menyimpan cache halaman terlindungi (tombol Back setelah logout)
    $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate');

    // Pengguna belum login -> paksa ke halaman login
    if (!$this->session->userdata('is_logged_in')) {
      redirect('login');
    }
  }

  public function index() {
    // Tampilkan data dari session
    $data['nama']  = $this->session->userdata('user_name');
    $data['email'] = $this->session->userdata('user_email');
    $this->load->view('dashboard', $data);
  }
}
