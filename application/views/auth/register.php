<?php $this->load->view('templates/header', array('title' => 'Register')); ?>
<div class="container mt-4" style="max-width:480px">
<h3>Registrasi Akun</h3>

<?php if ($this->session->flashdata('error')): ?>
<div class="alert alert-danger">
<?= html_escape($this->session->flashdata('error')) ?>
</div>
<?php endif; ?>

<?php echo validation_errors('<div class="text-danger small mb-1">', '</div>'); ?>

<?php echo form_open('register'); ?>
<div class="mb-3">
<label>Nama</label>
<input type="text" name="name" class="form-control" value="<?= set_value('name'); ?>">
</div>
<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" value="<?= set_value('email'); ?>">
</div>
<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control">
</div>
<div class="mb-3">
<label>Konfirmasi Password</label>
<input type="password" name="passconf" class="form-control">
</div>
<button class="btn btn-primary w-100">Daftar</button>
<?php echo form_close(); ?>
<p class="mt-2"><a href="<?= site_url('login') ?>">Sudah punya akun? Login</a></p>
</div>
<?php $this->load->view('templates/footer'); ?>
