<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('template/header', $this->data); ?>

<div class="card" style="max-width:820px;">
	<div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
		<span>Detail Transaksi</span>
		<div class="d-flex gap-2">
			<a href="<?php echo site_url('transaction/nota/' . $header->id); ?>" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer me-1"></i>Cetak Nota</a>
			<a href="<?php echo site_url('transaction'); ?>" class="btn btn-sm btn-outline-primary">Kembali</a>
		</div>
	</div>
	<div class="card-body">
		<div class="row mb-4 small">
			<div class="col-md-6">
				<dl class="row mb-0">
					<dt class="col-4 text-muted">No. Transaksi</dt>
					<dd class="col-8 fw-semibold"><?php echo $header->invoice_no; ?></dd>
					<dt class="col-4 text-muted">Tanggal</dt>
					<dd class="col-8"><?php echo date('d-m-Y H:i', strtotime($header->transaction_date)); ?></dd>
				</dl>
			</div>
			<div class="col-md-6">
				<dl class="row mb-0">
					<dt class="col-4 text-muted">Kasir</dt>
					<dd class="col-8"><?php echo $header->full_name; ?> (@<?php echo $header->username; ?>)</dd>
					<dt class="col-4 text-muted">Jumlah Item</dt>
					<dd class="col-8"><?php echo count($items); ?> barang</dd>
				</dl>
			</div>
		</div>

		<div class="table-responsive">
			<table class="table table-bordered table-striped">
				<thead>
					<tr>
						<th class="text-center" style="width:50px;">No</th>
						<th style="width:110px;">Kode</th>
						<th>Nama Barang</th>
						<th class="text-end">Harga</th>
						<th class="text-center" style="width:70px;">Qty</th>
						<th class="text-end">Subtotal</th>
					</tr>
				</thead>
				<tbody>
					<?php $no = 1; ?>
					<?php foreach ($items as $item): ?>
						<tr>
							<td class="text-center"><?php echo $no++; ?></td>
							<td><span class="fw-semibold"><?php echo $item->code; ?></span></td>
							<td><?php echo $item->name; ?></td>
							<td class="text-end text-price"><?php echo rupiah($item->price); ?></td>
							<td class="text-center"><?php echo $item->qty; ?> <?php echo $item->unit; ?></td>
							<td class="text-end text-price"><?php echo rupiah($item->subtotal); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
				<tfoot>
					<tr>
						<td colspan="5" class="text-end fw-bold">Total</td>
						<td class="text-end text-price fw-bold"><?php echo rupiah($header->total); ?></td>
					</tr>
				</tfoot>
			</table>
		</div>
	</div>
</div>

<?php $this->load->view('template/footer', $this->data); ?>
