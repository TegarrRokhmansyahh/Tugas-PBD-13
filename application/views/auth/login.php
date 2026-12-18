<?php $this->load->view('templates/header', array('title' => 'Login')); ?>
<div class="container mt-4" style="max-width:420px">
<h3>Login</h3>
<?php if ($this->session->flashdata('success')): ?>
<div class="alert alert-success">
<?= html_escape($this->session->flashdata('success')) ?>
</div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
<div class="alert alert-danger">
<?= html_escape($this->session->flashdata('error')) ?>
</div>
<?php endif; ?>
<?php echo validation_errors('<div class="text-danger small mb-1">', '</div>'); ?>
<?php echo form_open('login'); ?>
<input type="email" name="email" class="form-control mb-3" placeholder="Email" value="<?= set_value('email'); ?>">
<input type="password" name="password" class="form-control mb-3" placeholder="Password">
<button class="btn btn-primary w-100">Masuk</button>
<?php echo form_close(); ?>
<p class="mt-2"><a href="<?= site_url('forgot-password') ?>">Lupa password?</a></p>
<p class="mt-1"><a href="<?= site_url('register') ?>">Belum punya akun? Daftar</a></p>
</div>
<?php $this->load->view('templates/footer'); ?>
