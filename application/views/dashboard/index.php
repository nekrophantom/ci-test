<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('template/header', $this->data); ?>

<div class="row g-3 mb-3">
	<div class="col-6 col-xl-3">
		<div class="card stat-card h-100">
			<div class="card-body d-flex align-items-center gap-3">
				<div class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-box-seam"></i></div>
				<div>
					<div class="text-muted small">Total Barang</div>
					<div class="fs-4 fw-bold"><?php echo number_format($total_barang); ?></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col-6 col-xl-3">
		<div class="card stat-card h-100">
			<div class="card-body d-flex align-items-center gap-3">
				<div class="stat-icon bg-success-subtle text-success"><i class="bi bi-boxes"></i></div>
				<div>
					<div class="text-muted small">Total Stok</div>
					<div class="fs-4 fw-bold"><?php echo number_format($total_stok); ?></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col-6 col-xl-3">
		<div class="card stat-card h-100">
			<div class="card-body d-flex align-items-center gap-3">
				<div class="stat-icon bg-warning-subtle text-warning"><i class="bi bi-receipt"></i></div>
				<div>
					<div class="text-muted small">Transaksi Hari Ini</div>
					<div class="fs-4 fw-bold"><?php echo number_format($jumlah_transaksi_hari_ini); ?></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col-6 col-xl-3">
		<div class="card stat-card h-100">
			<div class="card-body d-flex align-items-center gap-3">
				<div class="stat-icon bg-info-subtle text-info"><i class="bi bi-cash-stack"></i></div>
				<div>
					<div class="text-muted small">Penjualan Hari Ini</div>
					<div class="fs-4 fw-bold"><?php echo rupiah($penjualan_hari_ini); ?></div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="row g-3">
	<div class="col-lg-7">
		<div class="card h-100">
			<div class="card-header">Penjualan 7 Hari Terakhir</div>
			<div class="card-body">
				<?php
					$dates = array();
					for ($i = 6; $i >= 0; $i--) {
						$dates[date('Y-m-d', strtotime("-$i days"))] = array('tanggal' => date('d M', strtotime("-$i days")), 'total' => 0);
					}
					foreach ($daily_sales as $row) {
						$key = date('Y-m-d', strtotime($row->tgl));
						if (isset($dates[$key])) $dates[$key]['total'] = (float) $row->total;
					}
				?>
				<?php if (empty($daily_sales)): ?>
					<p class="text-muted small mb-0">Belum ada data penjualan.</p>
				<?php else: ?>
					<div class="d-flex align-items-end gap-2" style="height:180px;">
						<?php $totals = array_column($dates, 'total'); $max = ! empty($totals) ? max($totals) : 0; if ($max <= 0) { $max = 1; } ?>
						<?php foreach ($dates as $d): ?>
							<div class="flex-fill text-center">
								<div class="small mb-1 text-muted"><?php echo $d['total'] > 0 ? rupiah($d['total'], FALSE) : '&ndash;'; ?></div>
								<div class="bg-primary rounded-top mx-auto" style="width:100%;height:<?php echo max(4, round(($d['total'] / $max) * 150)); ?>px;"></div>
								<div class="small mt-1 text-muted"><?php echo $d['tanggal']; ?></div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="col-lg-5">
		<div class="card h-100">
			<div class="card-header d-flex justify-content-between align-items-center">
				<span>Stok Menipis</span>
				<a href="<?php echo site_url('product'); ?>" class="btn btn-sm btn-outline-primary">Lihat semua</a>
			</div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-sm mb-0">
						<thead>
							<tr><th>Barang</th><th class="text-center">Stok</th></tr>
						</thead>
						<tbody>
							<?php if (empty($stok_menipis)): ?>
								<tr><td colspan="2" class="text-muted small">Stok semua barang aman.</td></tr>
							<?php else: ?>
								<?php foreach ($stok_menipis as $p): ?>
									<tr>
										<td>
											<div class="fw-semibold small"><?php echo $p->name; ?></div>
											<small class="text-muted"><?php echo $p->code; ?> &middot; <?php echo $p->category_name; ?></small>
										</td>
										<td class="text-center"><span class="badge bg-danger"><?php echo $p->stock; ?> <?php echo $p->unit; ?></span></td>
									</tr>
								<?php endforeach; ?>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="card mt-3">
	<div class="card-header d-flex justify-content-between align-items-center">
		<span>Transaksi Terbaru</span>
		<a href="<?php echo site_url('transaction/create'); ?>" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Transaksi Baru</a>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover mb-0">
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
					<?php if (empty($transaksi_terbaru)): ?>
						<tr><td colspan="5" class="text-muted text-center py-3">Belum ada transaksi.</td></tr>
					<?php else: ?>
						<?php foreach ($transaksi_terbaru as $t): ?>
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
	</div>
</div>

<?php $this->load->view('template/footer', $this->data); ?>
