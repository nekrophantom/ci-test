<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('template/header', $this->data); ?>

<div class="card" style="max-width:720px;">
	<div class="card-header">
		<?php echo $is_edit ? 'Edit Barang' : 'Tambah Barang'; ?>
	</div>
	<div class="card-body">
		<?php echo form_open('product/save', array('autocomplete' => 'off')); ?>
			<input type="hidden" name="id" value="<?php echo $product ? $product->id : 0; ?>">

			<div class="row g-3">
				<div class="col-md-4">
					<label class="form-label" for="code">Kode Barang <span class="text-danger">*</span></label>
					<input type="text" class="form-control" id="code" name="code" value="<?php echo set_value('code', $product ? $product->code : ''); ?>" maxlength="20" required>
					<?php echo form_error('code', '<div class="text-danger small mt-1">', '</div>'); ?>
				</div>
				<div class="col-md-8">
					<label class="form-label" for="name">Nama Barang <span class="text-danger">*</span></label>
					<input type="text" class="form-control" id="name" name="name" value="<?php echo set_value('name', $product ? $product->name : ''); ?>" maxlength="150" required>
					<?php echo form_error('name', '<div class="text-danger small mt-1">', '</div>'); ?>
				</div>

				<div class="col-md-4">
					<label class="form-label" for="category_id">Kategori</label>
					<select class="form-select" id="category_id" name="category_id">
						<option value="">&mdash; Pilih Kategori &mdash;</option>
						<?php foreach ($categories as $cid => $cname): ?>
							<option value="<?php echo $cid; ?>" <?php echo set_select('category_id', $cid, $product && (int) $product->category_id === $cid); ?>><?php echo $cname; ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="col-md-4">
					<label class="form-label" for="price">Harga <span class="text-danger">*</span></label>
					<div class="input-group">
						<span class="input-group-text">Rp</span>
						<input type="number" class="form-control" id="price" name="price" value="<?php echo set_value('price', $product ? $product->price : ''); ?>" min="0" step="0.01" required>
					</div>
					<?php echo form_error('price', '<div class="text-danger small mt-1">', '</div>'); ?>
				</div>
				<div class="col-md-4">
					<label class="form-label" for="stock">Stok <span class="text-danger">*</span></label>
					<input type="number" class="form-control" id="stock" name="stock" value="<?php echo set_value('stock', $product ? $product->stock : ''); ?>" min="0" step="1" required>
					<?php echo form_error('stock', '<div class="text-danger small mt-1">', '</div>'); ?>
				</div>

				<div class="col-md-4">
					<label class="form-label" for="unit">Satuan <span class="text-danger">*</span></label>
					<input type="text" class="form-control" id="unit" name="unit" value="<?php echo set_value('unit', $product ? $product->unit : 'pcs'); ?>" maxlength="20" required>
					<?php echo form_error('unit', '<div class="text-danger small mt-1">', '</div>'); ?>
				</div>
				<div class="col-md-4">
					<label class="form-label" for="status">Status <span class="text-danger">*</span></label>
					<select class="form-select" id="status" name="status">
						<option value="aktif" <?php echo set_select('status', 'aktif', ! $product || $product->status === 'aktif'); ?>>Aktif</option>
						<option value="nonaktif" <?php echo set_select('status', 'nonaktif', $product && $product->status === 'nonaktif'); ?>>Nonaktif</option>
					</select>
					<?php echo form_error('status', '<div class="text-danger small mt-1">', '</div>'); ?>
				</div>
			</div>

			<hr>
			<div class="d-flex gap-2 justify-content-end">
				<a href="<?php echo site_url('product'); ?>" class="btn btn-outline-secondary">Batal</a>
				<button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan</button>
			</div>
		<?php echo form_close(); ?>
	</div>
</div>

<?php $this->load->view('template/footer', $this->data); ?>
