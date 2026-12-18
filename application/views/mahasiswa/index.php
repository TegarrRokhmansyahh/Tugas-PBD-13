<?php $this->load->view('templates/header', array('title' => 'Data Mahasiswa')); ?>
<div class="container mt-4" style="max-width:620px">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Data Mahasiswa</h3>
    <a href="<?= site_url('dashboard') ?>" class="btn btn-outline-secondary btn-sm">&larr; Dashboard</a>
  </div>

  <!-- Form pencarian -->
  <div class="card p-3 mb-3">
    <label for="cari_id" class="form-label">Cari berdasarkan ID</label>
    <div class="input-group">
      <input type="text" id="cari_id" class="form-control" placeholder="Masukkan ID mahasiswa" inputmode="numeric" autocomplete="off">
      <button type="button" id="btn_cari" class="btn btn-primary">Cari</button>
    </div>
  </div>

  <!-- Area pesan (hasil pencarian / status simpan) -->
  <div id="info_mahasiswa"></div>

  <!-- Form update (muncul setelah data ditemukan) -->
  <div class="card p-3 d-none" id="form_update">
    <h5>Update Data</h5>
    <input type="hidden" id="id">
    <div class="mb-3">
      <label for="nim" class="form-label">NIM</label>
      <input type="text" id="nim" class="form-control" maxlength="20">
    </div>
    <div class="mb-3">
      <label for="nama" class="form-label">Nama</label>
      <input type="text" id="nama" class="form-control" maxlength="100">
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input type="text" id="email" class="form-control" maxlength="100">
    </div>
    <button type="button" id="btn_simpan" class="btn btn-success">Simpan Perubahan</button>
  </div>
</div>

<script src="<?= base_url('assets/js/jquery.min.js'); ?>"></script>
<script>
$(document).ready(function() {

  // Token CSRF (csrf_protection = TRUE) wajib dikirim pada setiap POST
  var csrf = {
    name: <?= json_encode($this->security->get_csrf_token_name()) ?>,
    hash: <?= json_encode($this->security->get_csrf_hash()) ?>
  };

  // Tampilkan pesan pada #info_mahasiswa (type: success | danger | warning)
  function tampilPesan(teks, type) {
    $('#info_mahasiswa').html(
      $('<div class="alert alert-' + type + '" role="alert"></div>').text(teks)
    );
  }

  // ---------- Cari data (AJAX GET) ----------
  function cariData() {
    var id = $.trim($('#cari_id').val());

    // 1. Validasi ID sebelum request dikirim
    if (id === '' || !/^[0-9]+$/.test(id)) {
      tampilPesan('ID harus berupa angka', 'warning');
      return;
    }

    $('#btn_cari').prop('disabled', true);

    $.ajax({
      url: '<?= site_url('mahasiswa/get_mahasiswa'); ?>/' + encodeURIComponent(id),
      method: 'GET',
      dataType: 'json',
      success: function(data) {
        // 2. Data tidak ditemukan (respons JSON berisi properti error)
        if (!data || data.error) {
          $('#form_update').addClass('d-none');
          tampilPesan((data && data.error) || 'Data tidak ditemukan', 'danger');
          return;
        }
        // Isi form dari respons JSON, tanpa reload halaman
        $('#id').val(data.id);
        $('#nim').val(data.nim);
        $('#nama').val(data.nama);
        $('#email').val(data.email);
        $('#form_update').removeClass('d-none');
        tampilPesan('Data ditemukan: ' + data.nama, 'info');
      },
      // 3. Kesalahan request (server mati, URL salah, sesi habis, bukan JSON)
      error: function(xhr) {
        $('#form_update').addClass('d-none');
        if (xhr.status === 401) {
          tampilPesan('Sesi habis, silakan login ulang', 'danger');
        } else {
          tampilPesan('Terjadi kesalahan request', 'danger');
        }
      },
      complete: function() {
        $('#btn_cari').prop('disabled', false);
      }
    });
  }

  $('#btn_cari').click(cariData);
  $('#cari_id').keypress(function(e) {
    if (e.which === 13) { cariData(); }   // tombol Enter
  });

  // ---------- Simpan perubahan (AJAX POST) ----------
  $('#btn_simpan').click(function() {
    var payload = {
      id: $('#id').val(),
      nim: $.trim($('#nim').val()),
      nama: $.trim($('#nama').val()),
      email: $.trim($('#email').val())
    };
    payload[csrf.name] = csrf.hash;

    $('#btn_simpan').prop('disabled', true);

    $.ajax({
      url: '<?= site_url('mahasiswa/update'); ?>',
      method: 'POST',
      dataType: 'json',
      data: payload,
      success: function(res) {
        tampilPesan(res.pesan, res.status ? 'success' : 'danger');
        if (res.status) {
          // data terbaru tampil di form
          $('#nim').val(payload.nim);
          $('#nama').val(payload.nama);
          $('#email').val(payload.email);
        }
        // Token CSRF diganti server setiap POST: simpan yang baru
        if (res.csrf_hash) { csrf.hash = res.csrf_hash; }
      },
      error: function(xhr) {
        if (xhr.status === 401) {
          tampilPesan('Sesi habis, silakan login ulang', 'danger');
        } else if (xhr.status === 403) {
          tampilPesan('Token keamanan kedaluwarsa, muat ulang halaman lalu coba lagi', 'danger');
        } else {
          tampilPesan('Request gagal', 'danger');
        }
      },
      complete: function() {
        $('#btn_simpan').prop('disabled', false);
      }
    });
  });

});
</script>
<?php $this->load->view('templates/footer'); ?>
