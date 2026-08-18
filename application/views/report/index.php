<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('template/header', $this->data); ?>

<div class="row g-3 mb-3">
	<div class="col-6 col-md-3">
		<div class="card">
			<div class="card-body text-center">
				<div class="text-muted small">Total Transaksi</div>
				<div class="fs-4 fw-bold"><?php echo number_format($summary->total_transaksi); ?></div>
			</div>
		</div>
	</div>
	<div class="col-6 col-md-3">
		<div class="card">
			<div class="card-body text-center">
				<div class="text-muted small">Total Penjualan</div>
				<div class="fs-4 fw-bold text-primary"><?php echo rupiah($summary->total_penjualan); ?></div>
			</div>
		</div>
	</div>
</div>

<div class="card">
	<div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
		<span>Laporan Penjualan</span>
		<a href="<?php echo site_url('report/export_excel?invoice=' . urlencode((string) $invoice) . '&start_date=' . urlencode((string) $start_date) . '&end_date=' . urlencode((string) $end_date)); ?>" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel me-1"></i>Export Excel</a>
	</div>
	<div class="card-body">
		<?php echo form_open('report', array('method' => 'get', 'class' => 'row g-2 align-items-end search-form mb-3')); ?>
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
				<a href="<?php echo site_url('report'); ?>" class="btn btn-outline-secondary btn-sm" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
			</div>
		<?php echo form_close(); ?>

		<div class="table-responsive">
			<table class="table table-hover table-striped align-middle">
				<thead>
					<tr>
						<th>No. Transaksi</th>
						<th>Tanggal</th>
						<th>Kasir</th>
						<th class="text-end">Total Transaksi</th>
						<th class="text-center">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($transactions)): ?>
						<tr>
							<td colspan="5" class="text-center text-muted py-4">
								<i class="bi bi-inbox fs-3 d-block mb-2"></i>Tidak ada data sesuai filter.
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
									<a href="<?php echo site_url('transaction/detail/' . $t->id); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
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
