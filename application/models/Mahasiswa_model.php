<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model {

  // Ambil satu mahasiswa berdasarkan id (object, atau NULL jika tidak ada)
  public function get_by_id($id) {
    $this->db->where('id', $id);
    return $this->db->get('mahasiswa')->row();
  }

  // Perbarui data mahasiswa; $data hanya berisi nim, nama, email
  public function update_data($id, $data) {
    $this->db->where('id', $id);
    return $this->db->update('mahasiswa', $data);
  }
}
