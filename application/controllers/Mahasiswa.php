<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

  public function __construct() {
    parent::__construct();
    $this->load->model('Mahasiswa_model');
    $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate');

    // Halaman dan endpoint hanya untuk user yang sudah login
    if (!$this->session->userdata('is_logged_in')) {
      if ($this->input->is_ajax_request()) {
        $this->_json(array('error' => 'Sesi habis, silakan login ulang'), 401);
        $this->output->_display();   // kirim respons sekarang, lalu hentikan
        exit;
      }
      redirect('login');
    }
  }

  // Halaman utama: form pencarian dan update
  public function index() {
    $this->load->view('mahasiswa/index');
  }

  // Endpoint pencarian: GET /mahasiswa/get_mahasiswa/<id> -> JSON
  public function get_mahasiswa($id = NULL) {
    $data = NULL;
    if ($id !== NULL && ctype_digit((string) $id)) {
      $data = $this->Mahasiswa_model->get_by_id($id);
    }
    if (!$data) {
      $data = array('error' => 'Data tidak ditemukan');
    }
    $this->_json($data);
  }

  // Endpoint update: POST /mahasiswa/update -> JSON
  public function update() {
    $this->form_validation->set_rules('id', 'ID', 'required|is_natural_no_zero');
    $this->form_validation->set_rules('nim', 'NIM', 'required|trim|max_length[20]');
    $this->form_validation->set_rules('nama', 'Nama', 'required|trim|max_length[100]');
    $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|max_length[100]');

    if ($this->form_validation->run() === FALSE) {
      $status = array(
        'status' => FALSE,
        'pesan'  => trim(strip_tags(validation_errors(' ', ' '))),
      );
    } elseif (!$this->Mahasiswa_model->get_by_id($this->input->post('id'))) {
      $status = array('status' => FALSE, 'pesan' => 'Data tidak ditemukan');
    } else {
      $this->Mahasiswa_model->update_data($this->input->post('id'), array(
        'nim'   => $this->input->post('nim', TRUE),
        'nama'  => $this->input->post('nama', TRUE),
        'email' => $this->input->post('email', TRUE),
      ));
      $status = array('status' => TRUE, 'pesan' => 'Data berhasil diperbarui');
    }

    // csrf_regenerate = TRUE: token berubah setiap POST, kirim token baru ke JS
    $status['csrf_hash'] = $this->security->get_csrf_hash();
    $this->_json($status);
  }

  // Helper: kirim respons JSON
  private function _json($data, $code = 200) {
    $this->output
      ->set_status_header($code)
      ->set_content_type('application/json', 'utf-8')
      ->set_output(json_encode($data));
  }
}
