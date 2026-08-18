<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('template/header', $this->data); ?>

<div class="card">
	<div class="card-header">Laporan Barang Terlaris</div>
	<div class="card-body">
		<?php echo form_open('transaction/best', array('method' => 'get', 'class' => 'row g-2 align-items-end mb-3')); ?>
			<div class="col-6 col-md-3">
				<label class="form-label small text-muted">Dari Tanggal</label>
				<input type="date" name="start_date" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string) $start_date); ?>">
			</div>
			<div class="col-6 col-md-3">
				<label class="form-label small text-muted">Sampai Tanggal</label>
				<input type="date" name="end_date" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string) $end_date); ?>">
			</div>
			<div class="col-6 col-md-2">
				<label class="form-label small text-muted">Limit</label>
				<input type="number" name="limit" class="form-control form-control-sm" value="<?php echo $limit; ?>" min="1" max="100">
			</div>
			<div class="col-6 col-md-2 d-flex gap-2">
				<button type="submit" class="btn btn-primary btn-sm flex-fill"><i class="bi bi-funnel me-1"></i>Filter</button>
				<a href="<?php echo site_url('transaction/best'); ?>" class="btn btn-outline-secondary btn-sm" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
			</div>
		<?php echo form_close(); ?>

		<div class="table-responsive">
			<table class="table table-hover table-striped">
				<thead>
					<tr>
						<th class="text-center" style="width:50px;">Rank</th>
						<th style="width:110px;">Kode</th>
						<th>Nama Barang</th>
						<th class="text-center">Satuan</th>
						<th class="text-center">Total Qty Terjual</th>
						<th class="text-end">Total Omzet</th>
					</tr>
				</thead>
				<tbody>
					<?php if (empty($items)): ?>
						<tr><td colspan="6" class="text-center text-muted py-4">Belum ada data penjualan.</td></tr>
					<?php else: ?>
						<?php $no = 1; ?>
						<?php foreach ($items as $item): ?>
							<tr>
								<td class="text-center">
									<?php if ($no === 1): ?><i class="bi bi-trophy-fill text-warning"></i>
									<?php elseif ($no === 2): ?><i class="bi bi-trophy-fill text-secondary"></i>
									<?php elseif ($no === 3): ?><i class="bi bi-trophy-fill text-danger"></i>
									<?php else: ?><?php echo $no; ?><?php endif; ?>
								</td>
								<td><span class="fw-semibold"><?php echo $item->code; ?></span></td>
								<td><?php echo $item->name; ?></td>
								<td class="text-center"><?php echo $item->unit; ?></td>
								<td class="text-center fw-semibold"><?php echo number_format($item->total_qty); ?></td>
								<td class="text-end text-price"><?php echo rupiah($item->total_omzet); ?></td>
							</tr>
							<?php $no++; ?>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<?php $this->load->view('template/footer', $this->data); ?>
