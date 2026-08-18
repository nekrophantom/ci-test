<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('template/header', $this->data); ?>

<div class="card">
	<div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
		<span>Daftar Barang <span class="badge bg-secondary"><?php echo $total; ?></span></span>
		<div class="d-flex gap-2">
			<?php if ($logged_in['role'] === 'admin'): ?>
				<a href="<?php echo site_url('product/form'); ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Tambah Barang</a>
			<?php endif; ?>
		</div>
	</div>
	<div class="card-body">
		<?php echo form_open('product', array('method' => 'get', 'class' => 'row g-2 align-items-end search-form mb-3')); ?>
			<div class="col-12 col-md-4">
				<label class="form-label small text-muted">Cari Kode / Nama</label>
				<input type="text" name="q" class="form-control form-control-sm" placeholder="Ketik untuk mencari..." value="<?php echo htmlspecialchars((string) $keyword); ?>">
			</div>
			<div class="col-6 col-md-3">
				<label class="form-label small text-muted">Kategori</label>
				<select name="category" class="form-select form-select-sm">
					<option value="">Semua Kategori</option>
					<?php foreach ($categories as $cid => $cname): ?>
						<option value="<?php echo $cid; ?>" <?php echo (int) $filter_category === $cid ? 'selected' : ''; ?>><?php echo $cname; ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-6 col-md-3">
				<label class="form-label small text-muted">Status</label>
				<select name="status" class="form-select form-select-sm">
					<option value="semua" <?php echo $filter_status === 'semua' ? 'selected' : ''; ?>>Semua Status</option>
					<option value="aktif" <?php echo $filter_status === 'aktif' ? 'selected' : ''; ?>>Aktif</option>
					<option value="nonaktif" <?php echo $filter_status === 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
				</select>
			</div>
			<div class="col-12 col-md-2 d-flex gap-2">
				<button type="submit" class="btn btn-primary btn-sm flex-fill"><i class="bi bi-search me-1"></i>Cari</button>
				<a href="<?php echo site_url('product'); ?>" class="btn btn-outline-secondary btn-sm" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
			</div>
		<?php echo form_close(); ?>

		<div class="table-responsive">
			<table class="table table-hover table-striped align-middle">
				<thead>
					<tr>
						<th>Kode</th>
						<th>Nama Barang</th>
						<th>Kategori</th>
						<th class="text-end">Harga</th>
						<th class="text-center">Stok</th>
						<th class="text-center">Satuan</th>
						<th class="text-center">Status</th>
						<th class="text-center">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($products)): ?>
						<tr>
							<td colspan="8" class="text-center text-muted py-4">
								<i class="bi bi-inbox fs-3 d-block mb-2"></i>Tidak ada data barang.
							</td>
						</tr>
					<?php else: ?>
						<?php foreach ($products as $p): ?>
							<tr>
								<td><span class="fw-semibold"><?php echo $p->code; ?></span></td>
								<td><?php echo $p->name; ?></td>
								<td><?php echo $p->category_name ? $p->category_name : '<span class="text-muted">&mdash;</span>'; ?></td>
								<td class="text-end text-price"><?php echo rupiah($p->price); ?></td>
								<td class="text-center">
									<?php if ($p->stock <= 5): ?>
										<span class="badge rounded-pill bg-danger"><?php echo $p->stock; ?></span>
									<?php elseif ($p->stock <= 10): ?>
										<span class="badge rounded-pill bg-warning text-dark"><?php echo $p->stock; ?></span>
									<?php else: ?>
										<span class="badge rounded-pill bg-success"><?php echo $p->stock; ?></span>
									<?php endif; ?>
								</td>
								<td class="text-center"><?php echo $p->unit; ?></td>
								<td class="text-center">
									<?php if ($p->status === 'aktif'): ?>
										<span class="badge bg-success-subtle text-success">Aktif</span>
									<?php else: ?>
										<span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>
									<?php endif; ?>
								</td>
								<td class="text-center">
									<div class="btn-group btn-group-sm">
										<a href="<?php echo site_url('product/stock_history/' . $p->id); ?>" class="btn btn-outline-secondary" title="Riwayat Stok"><i class="bi bi-clock-history"></i></a>
										<a href="<?php echo site_url('transaction/create'); ?>" class="btn btn-outline-primary" title="Jual"><i class="bi bi-cart-plus"></i></a>
										<?php if ($logged_in['role'] === 'admin'): ?>
											<a href="<?php echo site_url('product/form/' . $p->id); ?>" class="btn btn-outline-warning" title="Edit"><i class="bi bi-pencil-square"></i></a>
											<a href="#" class="btn btn-outline-danger btn-delete" data-url="<?php echo site_url('product/delete/' . $p->id); ?>" data-name="<?php echo $p->name; ?>" title="Hapus"><i class="bi bi-trash"></i></a>
										<?php endif; ?>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>

		<div class="d-flex justify-content-between align-items-center mt-3">
			<small class="text-muted">Menampilkan <?php echo count($products); ?> dari <?php echo $total; ?> data</small>
			<?php echo $pagination; ?>
		</div>
	</div>
</div>

<form id="deleteForm" method="post" action="" style="display:none;">
	<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
</form>

<?php $this->load->view('template/footer', $this->data); ?>
