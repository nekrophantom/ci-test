<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo isset($title) ? $title . ' - ' : ''; ?><?php echo $site_name; ?></title>
	<link rel="stylesheet" href="<?php echo base_url('assets/vendor/bootstrap/css/bootstrap.min.css'); ?>">
	<link rel="stylesheet" href="<?php echo base_url('assets/vendor/bootstrap-icons/font/bootstrap-icons.min.css'); ?>">
	<link rel="stylesheet" href="<?php echo base_url('assets/css/app.css'); ?>">
</head>
<body>

<?php if (empty($logged_in)): ?>
	<!-- Halaman publik (login) -->
	<div class="app">
<?php else: ?>
	<div class="app">
		<div class="app-sidebar">
			<div class="app-sidebar-brand">
				<a href="<?php echo site_url('dashboard'); ?>" class="d-flex align-items-center gap-2 text-decoration-none">
					<i class="bi bi-cart4 fs-4"></i>
					<span class="fw-bold">Sistem Penjualan</span>
				</a>
			</div>
			<ul class="nav nav-pills flex-column app-sidebar-nav">
				<li class="nav-item">
					<a class="nav-link <?php echo ($module === 'dashboard') ? 'active' : ''; ?>" href="<?php echo site_url('dashboard'); ?>">
						<i class="bi bi-speedometer2 me-2"></i>Dashboard
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link <?php echo ($module === 'product') ? 'active' : ''; ?>" href="<?php echo site_url('product'); ?>">
						<i class="bi bi-box-seam me-2"></i>Master Barang
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link <?php echo ($module === 'transaction' && $this->uri->segment(2) !== 'best') ? 'active' : ''; ?>" href="<?php echo site_url('transaction'); ?>">
						<i class="bi bi-receipt me-2"></i>Transaksi
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link <?php echo ($module === 'transaction' && $this->uri->segment(2) === 'best') ? 'active' : ''; ?>" href="<?php echo site_url('transaction/best'); ?>">
						<i class="bi bi-trophy me-2"></i>Barang Terlaris
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link <?php echo ($module === 'report') ? 'active' : ''; ?>" href="<?php echo site_url('report'); ?>">
						<i class="bi bi-graph-up me-2"></i>Laporan
					</a>
				</li>
			</ul>
		</div>

		<div class="app-main">
			<header class="app-topbar">
				<button class="btn btn-light d-lg-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
				<div class="flex-grow-1"></div>
				<div class="dropdown">
					<a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
						<div class="me-2 text-end d-none d-sm-block">
							<div class="fw-semibold small lh-1"><?php echo $logged_in['full_name']; ?></div>
							<small class="text-muted"><?php echo ucfirst($logged_in['role']); ?></small>
						</div>
						<span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:36px;height:36px;">
							<?php echo strtoupper(substr($logged_in['full_name'], 0, 1)); ?>
						</span>
					</a>
					<ul class="dropdown-menu dropdown-menu-end">
						<li><span class="dropdown-item-text small text-muted">@<?php echo $logged_in['username']; ?></span></li>
						<li><hr class="dropdown-divider"></li>
						<li><a class="dropdown-item text-danger" href="<?php echo site_url('auth/logout'); ?>"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
					</ul>
				</div>
			</header>

			<main class="app-content">
				<div class="page-header">
					<h1 class="h4 fw-semibold mb-0"><?php echo isset($title) ? $title : $site_name; ?></h1>
					<?php if (isset($page_action) && $page_action): ?>
						<?php echo $page_action; ?>
					<?php endif; ?>
				</div>

				<?php $flash = $this->session->flashdata('flash'); ?>
				<?php if ($flash): ?>
					<div class="alert alert-<?php echo $flash['type'] === 'error' ? 'danger' : $flash['type']; ?> alert-dismissible fade show" role="alert">
						<?php echo $flash['message']; ?>
						<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
					</div>
				<?php endif; ?>
<?php endif; ?>
