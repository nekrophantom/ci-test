<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('template/header', $this->data); ?>

<div class="card">
	<div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
		<span>Form Transaksi Baru</span>
		<a href="<?php echo site_url('transaction'); ?>" class="btn btn-sm btn-outline-secondary">Kembali</a>
	</div>
	<div class="card-body">
		<div class="row g-3 mb-3">
			<div class="col-md-4">
				<label class="form-label small text-muted">No. Transaksi</label>
				<input type="text" class="form-control" id="invoiceNo" value="<?php echo $invoice_no; ?>" readonly>
			</div>
			<div class="col-md-4">
				<label class="form-label small text-muted">Tanggal Transaksi</label>
				<input type="datetime-local" class="form-control" id="transactionDate" value="<?php echo $today; ?>" required>
			</div>
			<div class="col-md-4">
				<label class="form-label small text-muted">Cari Barang (AJAX)</label>
				<div class="position-relative">
					<input type="text" class="form-control" id="productSearch" placeholder="Ketik kode / nama barang..." autocomplete="off">
					<div class="list-group position-absolute w-100 shadow-sm" id="searchResult" style="z-index:1050;display:none;max-height:280px;overflow-y:auto;"></div>
				</div>
			</div>
		</div>

		<div class="table-responsive">
			<table class="table align-middle" id="itemTable">
				<thead>
					<tr>
						<th style="width:34%;">Barang</th>
						<th style="width:16%;">Harga</th>
						<th style="width:12%;">Qty</th>
						<th style="width:16%;">Stok Tersedia</th>
						<th style="width:18%;" class="text-end">Subtotal</th>
						<th style="width:4%;"></th>
					</tr>
				</thead>
				<tbody>
					<tr id="emptyRow">
						<td colspan="6" class="text-center text-muted py-4">
							<i class="bi bi-cart-plus fs-3 d-block mb-2"></i>
							Belum ada barang. Cari barang di kolom pencarian di atas, atau klik "Tambah Baris".
						</td>
					</tr>
				</tbody>
			</table>
		</div>

		<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
			<button type="button" class="btn btn-outline-primary btn-sm" id="addRowBtn"><i class="bi bi-plus-lg me-1"></i>Tambah Baris</button>
			<div class="d-flex align-items-center gap-3">
				<div class="text-muted">Total</div>
				<div class="fs-4 fw-bold text-primary text-price" id="grandTotal">Rp 0</div>
				<button type="button" class="btn btn-success" id="saveBtn"><i class="bi bi-check-lg me-1"></i>Simpan Transaksi</button>
			</div>
		</div>
	</div>
</div>

<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

<script>
	window.PRODUCT_MAP = <?php echo json_encode($product_map); ?>;
	window.BASE_URL   = <?php echo json_encode(base_url()); ?>;
	window.SITE_URL   = <?php echo json_encode(site_url()); ?>;
	window.CSRF_NAME  = <?php echo json_encode($this->security->get_csrf_token_name()); ?>;
</script>

<?php $this->load->view('template/footer', $this->data); ?>
