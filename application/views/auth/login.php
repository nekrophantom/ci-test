<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="login-page">
	<div class="card login-card">
		<div class="card-body p-4">
			<div class="text-center mb-4">
				<div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3" style="width:64px;height:64px;">
					<i class="bi bi-cart4 fs-3"></i>
				</div>
				<h4 class="fw-bold mb-1">Sistem Penjualan</h4>
				<p class="text-muted small mb-0">Silakan masuk untuk melanjutkan</p>
			</div>

			<?php if (isset($error)): ?>
				<div class="alert alert-danger py-2 small"><?php echo $error; ?></div>
			<?php endif; ?>

			<?php $flash = $this->session->flashdata('flash'); ?>
			<?php if ($flash): ?>
				<div class="alert alert-<?php echo $flash['type'] === 'error' ? 'danger' : $flash['type']; ?> py-2 small"><?php echo $flash['message']; ?></div>
			<?php endif; ?>

			<?php echo form_open('auth/login', array('autocomplete' => 'off')); ?>
				<div class="mb-3">
					<label class="form-label" for="username">Username</label>
					<div class="input-group">
						<span class="input-group-text"><i class="bi bi-person"></i></span>
						<input type="text" class="form-control" id="username" name="username" value="<?php echo set_value('username'); ?>" placeholder="Username" required autofocus>
					</div>
					<?php echo form_error('username', '<div class="text-danger small mt-1">', '</div>'); ?>
				</div>

				<div class="mb-3">
					<label class="form-label" for="password">Password</label>
					<div class="input-group">
						<span class="input-group-text"><i class="bi bi-lock"></i></span>
						<input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
					</div>
					<?php echo form_error('password', '<div class="text-danger small mt-1">', '</div>'); ?>
				</div>

				<div class="d-grid">
					<button type="submit" class="btn btn-primary btn-lg">
						<i class="bi bi-box-arrow-in-right me-2"></i>Login
					</button>
				</div>
			<?php echo form_close(); ?>

			<div class="text-center mt-3 small text-muted">
				Akun demo &mdash; admin / admin123 &nbsp;|&nbsp; kasir / kasir123
			</div>
		</div>
	</div>
</div>
