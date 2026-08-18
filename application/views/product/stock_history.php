<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('template/header', $this->data); ?>

<div class="row g-3">
	<div class="col-lg-4">
		<div class="card">
			<div class="card-header">Informasi Barang</div>
			<div class="card-body">
				<dl class="row mb-0 small">
					<dt class="col-5 text-muted">Kode</dt>
					<dd class="col-7"><?php echo $product->code; ?></dd>
					<dt class="col-5 text-muted">Nama</dt>
					<dd class="col-7"><?php echo $product->name; ?></dd>
					<dt class="col-5 text-muted">Kategori</dt>
					<dd class="col-7"><?php echo $product->category_name ? $product->category_name : '&mdash;'; ?></dd>
					<dt class="col-5 text-muted">Harga</dt>
					<dd class="col-7"><?php echo rupiah($product->price); ?></dd>
					<dt class="col-5 text-muted">Stok Saat Ini</dt>
					<dd class="col-7"><span class="badge bg-primary"><?php echo $product->stock; ?> <?php echo $product->unit; ?></span></dd>
					<dt class="col-5 text-muted">Status</dt>
					<dd class="col-7"><?php echo ucfirst($product->status); ?></dd>
				</dl>
				<a href="<?php echo site_url('product'); ?>" class="btn btn-sm btn-outline-secondary mt-2"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
			</div>
		</div>
	</div>

	<div class="col-lg-8">
		<div class="card">
			<div class="card-header">Riwayat Perubahan Stok</div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-hover mb-0">
						<thead>
							<tr>
								<th>Waktu</th>
								<th class="text-center">Tipe</th>
								<th class="text-end">Perubahan</th>
								<th class="text-center">Stok Awal</th>
								<th class="text-center">Stok Akhir</th>
								<th>Keterangan</th>
								<th>Oleh</th>
							</tr>
						</thead>
						<tbody>
							<?php if (empty($histories)): ?>
								<tr><td colspan="7" class="text-center text-muted py-4">Belum ada riwayat stok.</td></tr>
							<?php else: ?>
								<?php foreach ($histories as $h): ?>
									<tr>
										<td><?php echo date('d-m-Y H:i', strtotime($h->created_at)); ?></td>
										<td class="text-center">
											<?php if ($h->type === 'in'): ?>
												<span class="badge bg-success">Masuk</span>
											<?php elseif ($h->type === 'out'): ?>
												<span class="badge bg-danger">Keluar</span>
											<?php else: ?>
												<span class="badge bg-secondary">Penyesuaian</span>
											<?php endif; ?>
										</td>
										<td class="text-end <?php echo $h->qty_change >= 0 ? 'text-success' : 'text-danger'; ?> fw-semibold">
											<?php echo $h->qty_change >= 0 ? '+' : ''; ?><?php echo $h->qty_change; ?>
										</td>
										<td class="text-center"><?php echo $h->stock_before; ?></td>
										<td class="text-center"><?php echo $h->stock_after; ?></td>
										<td class="small"><?php echo $h->note; ?></td>
										<td class="small"><?php echo $h->full_name ? $h->full_name : '<span class="text-muted">&mdash;</span>'; ?></td>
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

<?php $this->load->view('template/footer', $this->data); ?>
