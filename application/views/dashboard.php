<?php $this->load->view('templates/header', array('title' => 'Dashboard')); ?>
<div class="container mt-4">
<div class="card p-4" style="max-width:520px">
<h3>Dashboard</h3>
<p>Selamat datang,
<b><?= html_escape($nama) ?></b></p>
<p>Email: <?= html_escape($email) ?></p>
<div class="d-flex gap-2">
  <a href="<?= site_url('mahasiswa') ?>" class="btn btn-primary">Data Mahasiswa</a>
  <a href="<?= site_url('logout') ?>" class="btn btn-danger">Logout</a>
</div>
</div>
</div>
<?php $this->load->view('templates/footer'); ?>
