<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Nota - <?php echo $header->invoice_no; ?></title>
	<link rel="stylesheet" href="<?php echo base_url('assets/vendor/bootstrap/css/bootstrap.min.css'); ?>">
	<style>
		body { font-family: "Courier New", monospace; }
		.nota { max-width: 420px; margin: 0 auto; padding: 24px; border: 1px dashed #999; }
		.nota table { width: 100%; font-size: 13px; }
		.nota .ttd { margin-top: 48px; }
	</style>
</head>
<body>
	<div class="py-3">
		<div class="nota">
			<div class="text-center mb-3">
				<div class="fw-bold fs-5">TOKO SISTEM PENJUALAN</div>
				<div class="small">Jalan Contoh No. 1, Jakarta</div>
				<hr>
			</div>
			<table>
				<tr>
					<td>No. Transaksi</td>
					<td class="text-end"><?php echo $header->invoice_no; ?></td>
				</tr>
				<tr>
					<td>Tanggal</td>
					<td class="text-end"><?php echo date('d-m-Y H:i', strtotime($header->transaction_date)); ?></td>
				</tr>
				<tr>
					<td>Kasir</td>
					<td class="text-end"><?php echo $header->full_name; ?></td>
				</tr>
			</table>
			<hr>
			<table>
				<thead>
					<tr>
						<th>Barang</th>
						<th class="text-center">Qty</th>
						<th class="text-end">Harga</th>
						<th class="text-end">Subtotal</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($items as $item): ?>
						<tr>
							<td>
								<?php echo $item->name; ?><br>
								<small><?php echo $item->code; ?></small>
							</td>
							<td class="text-center"><?php echo $item->qty; ?></td>
							<td class="text-end"><?php echo number_format($item->price, 0, ',', '.'); ?></td>
							<td class="text-end"><?php echo number_format($item->subtotal, 0, ',', '.'); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<hr>
			<table>
				<tr>
					<td class="fw-bold">TOTAL</td>
					<td class="text-end fw-bold"><?php echo 'Rp ' . number_format($header->total, 0, ',', '.'); ?></td>
				</tr>
			</table>
			<div class="text-center small mt-4">Terima kasih atas kunjungan Anda!</div>
			<div class="ttd text-end small">
				<div>&nbsp;</div>
				<div>Kasir,</div>
				<div class="pt-5"><?php echo $header->full_name; ?></div>
			</div>
		</div>
		<div class="text-center mt-3 no-print">
			<button class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button>
		</div>
	</div>
	<script src="<?php echo base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
</body>
</html>
