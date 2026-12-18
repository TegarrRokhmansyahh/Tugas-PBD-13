<?php $this->load->view('templates/header', array('title' => 'Reset Password')); ?>
<div class="container mt-4" style="max-width:480px">
<h3>Reset Password</h3>

<?php echo validation_errors('<div class="text-danger small mb-1">', '</div>'); ?>

<?php echo form_open('reset-password/' . $token); ?>
<div class="mb-3">
<label>Password Baru</label>
<input type="password" name="password" class="form-control">
</div>
<div class="mb-3">
<label>Konfirmasi Password</label>
<input type="password" name="passconf" class="form-control">
</div>
<button class="btn btn-primary w-100">Simpan Password Baru</button>
<?php echo form_close(); ?>
</div>
<?php $this->load->view('templates/footer'); ?>
