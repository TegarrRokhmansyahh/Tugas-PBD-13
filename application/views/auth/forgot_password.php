<?php $this->load->view('templates/header', array('title' => 'Lupa Password')); ?>
<div class="container mt-4" style="max-width:480px">
<h3>Lupa Password</h3>

<?php if ($this->session->flashdata('error')): ?>
<div class="alert alert-danger">
<?= html_escape($this->session->flashdata('error')) ?>
</div>
<?php endif; ?>

<?php if ($this->session->flashdata('reset_link')): ?>
<div class="alert alert-info">
Simulasi praktikum (tanpa email): gunakan link berikut untuk mengatur ulang password
(berlaku 1 jam).<br>
<a href="<?= html_escape($this->session->flashdata('reset_link')) ?>">
<?= html_escape($this->session->flashdata('reset_link')) ?>
</a>
</div>
<?php endif; ?>

<?php echo validation_errors('<div class="text-danger small mb-1">', '</div>'); ?>

<?php echo form_open('forgot-password'); ?>
<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" value="<?= set_value('email'); ?>">
</div>
<button class="btn btn-primary w-100">Buat Link Reset</button>
<?php echo form_close(); ?>
<p class="mt-2"><a href="<?= site_url('login') ?>">Kembali ke login</a></p>
</div>
<?php $this->load->view('templates/footer'); ?>
