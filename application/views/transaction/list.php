<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('template/header', $this->data); ?>

<div class="card">
	<div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
		<span>Riwayat Transaksi <span class="badge bg-secondary"><?php echo $total; ?></span></span>
		<a href="<?php echo site_url('transaction/create'); ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Transaksi Baru</a>
	</div>
	<div class="card-body">
		<?php echo form_open('transaction', array('method' => 'get', 'class' => 'row g-2 align-items-end search-form mb-3')); ?>
			<div class="col-12 col-md-4">
				<label class="form-label small text-muted">Cari No. Transaksi</label>
				<input type="text" name="invoice" class="form-control form-control-sm" placeholder="Contoh: TRX-00001" value="<?php echo htmlspecialchars((string) $invoice); ?>">
			</div>
			<div class="col-6 col-md-3">
				<label class="form-label small text-muted">Dari Tanggal</label>
				<input type="date" name="start_date" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string) $start_date); ?>">
			</div>
			<div class="col-6 col-md-3">
				<label class="form-label small text-muted">Sampai Tanggal</label>
				<input type="date" name="end_date" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string) $end_date); ?>">
			</div>
			<div class="col-12 col-md-2 d-flex gap-2">
				<button type="submit" class="btn btn-primary btn-sm flex-fill"><i class="bi bi-search me-1"></i>Filter</button>
				<a href="<?php echo site_url('transaction'); ?>" class="btn btn-outline-secondary btn-sm" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
			</div>
		<?php echo form_close(); ?>

		<div class="table-responsive">
			<table class="table table-hover table-striped align-middle">
				<thead>
					<tr>
						<th>No. Transaksi</th>
						<th>Tanggal</th>
						<th>Kasir</th>
						<th class="text-end">Total</th>
						<th class="text-center">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($transactions)): ?>
						<tr>
							<td colspan="5" class="text-center text-muted py-4">
								<i class="bi bi-inbox fs-3 d-block mb-2"></i>Tidak ada transaksi.
							</td>
						</tr>
					<?php else: ?>
						<?php foreach ($transactions as $t): ?>
							<tr>
								<td><span class="fw-semibold"><?php echo $t->invoice_no; ?></span></td>
								<td><?php echo date('d-m-Y H:i', strtotime($t->transaction_date)); ?></td>
								<td><?php echo $t->full_name; ?></td>
								<td class="text-end text-price fw-semibold"><?php echo rupiah($t->total); ?></td>
								<td class="text-center">
									<div class="btn-group btn-group-sm">
										<a href="<?php echo site_url('transaction/detail/' . $t->id); ?>" class="btn btn-outline-primary" title="Detail"><i class="bi bi-eye"></i></a>
										<a href="<?php echo site_url('transaction/nota/' . $t->id); ?>" class="btn btn-outline-secondary" target="_blank" title="Cetak Nota"><i class="bi bi-printer"></i></a>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>

		<div class="d-flex justify-content-between align-items-center mt-3">
			<small class="text-muted">Menampilkan <?php echo count($transactions); ?> dari <?php echo $total; ?> data</small>
			<?php echo $pagination; ?>
		</div>
	</div>
</div>

<?php $this->load->view('template/footer', $this->data); ?>
