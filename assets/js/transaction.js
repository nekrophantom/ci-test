(function () {
	'use strict';

	var PRODUCT_MAP = window.PRODUCT_MAP || {};

	/* ==================== Helpers ==================== */
	function currency(n) {
		return 'Rp ' + Number(n).toLocaleString('id-ID');
	}

	function escapeHtml(str) {
		var div = document.createElement('div');
		div.textContent = str == null ? '' : String(str);
		return div.innerHTML;
	}

	function getCsrfName() {
		return window.CSRF_NAME || 'csrf_test_name';
	}

	function csrfToken() {
		var input = document.querySelector('input[name="' + getCsrfName() + '"]');
		return input ? input.value : '';
	}

	function buildFormUrlEncoded(payload) {
		payload.append(getCsrfName(), csrfToken());
		return payload;
	}

	/* ==================== Row management ==================== */
	var rowIndex = 0;

	function createRow(productId, qty) {
		productId = productId || '';
		qty       = qty || 1;

		var row = document.createElement('tr');
		row.dataset.index = rowIndex;
		row.className = 'item-row';

		var options = [];
		Object.keys(PRODUCT_MAP).forEach(function (id) {
			var p = PRODUCT_MAP[id];
			var selected = String(id) === String(productId) ? ' selected' : '';
			var out = (p.stock <= 0) ? ' (stok habis)' : '';
			options.push('<option value="' + id + '"' + selected + '>' + escapeHtml('[' + p.code + '] ' + p.name + out) + '</option>');
		});

		row.innerHTML =
			'<td><select class="form-select form-select-sm item-product">' + options.join('') + '</select></td>' +
			'<td><input type="text" class="form-control form-control-sm text-end item-price" readonly></td>' +
			'<td><input type="number" class="form-control form-control-sm item-qty" value="' + qty + '" min="1" step="1"></td>' +
			'<td class="text-center"><span class="badge bg-secondary item-stock">-</span></td>' +
			'<td class="text-end text-price fw-semibold item-subtotal">Rp 0</td>' +
			'<td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger item-remove"><i class="bi bi-x-lg"></i></button></td>';

		var tbody = document.querySelector('#itemTable tbody');
		var empty = document.getElementById('emptyRow');
		if (empty) empty.style.display = 'none';
		tbody.appendChild(row);
		rowIndex++;

		refreshRow(row, false);
	}

	function getSelectedProduct(select) {
		var id = select.value;
		return id ? (PRODUCT_MAP[id] || null) : null;
	}

	function refreshRow(row, recompute) {
		var select  = row.querySelector('.item-product');
		var priceEl = row.querySelector('.item-price');
		var qtyEl   = row.querySelector('.item-qty');
		var stockEl = row.querySelector('.item-stock');
		var subEl   = row.querySelector('.item-subtotal');

		var product = getSelectedProduct(select);

		if (!product) {
			priceEl.value = '';
			stockEl.textContent = '-';
			stockEl.className = 'badge bg-secondary item-stock';
			subEl.textContent = 'Rp 0';
			qtyEl.max = 999999;
			return;
		}

		priceEl.value = currency(product.price);
		stockEl.textContent = product.stock + ' ' + product.unit;
		stockEl.className = 'badge ' + (product.stock <= 0 ? 'bg-danger' : product.stock <= 5 ? 'bg-warning text-dark' : 'bg-success') + ' item-stock';
		qtyEl.max = Math.max(product.stock, 1);

		// Validasi qty <= stok
		var qty = parseInt(qtyEl.value, 10) || 0;
		if (qty > product.stock) {
			qty = product.stock;
			qtyEl.value = qty;
		}
		if (product.stock <= 0) {
			qtyEl.value = 0;
		}

		var subtotal = product.price * qty;
		subEl.textContent = currency(subtotal);

		if (recompute !== false) recomputeTotal();
	}

	function recomputeTotal() {
		var total = 0;
		document.querySelectorAll('.item-row').forEach(function (row) {
			var product = getSelectedProduct(row.querySelector('.item-product'));
			if (!product) return;
			var qty = parseInt(row.querySelector('.item-qty').value, 10) || 0;
			total += product.price * qty;
		});
		document.getElementById('grandTotal').textContent = currency(total);
	}

	function removeRow(row) {
		row.remove();
		if (document.querySelectorAll('.item-row').length === 0) {
			document.getElementById('emptyRow').style.display = '';
		}
		recomputeTotal();
	}

	/* ==================== AJAX search ==================== */
	var searchTimer = null;

	function doSearch(q) {
		var box = document.getElementById('searchResult');
		box.innerHTML = '<div class="list-group-item text-muted small">Mencari...</div>';
		box.style.display = 'block';

		fetch(window.SITE_URL + 'product/search_ajax?q=' + encodeURIComponent(q), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
			.then(function (res) { return res.json(); })
			.then(function (items) {
				if (!items.length) {
					box.innerHTML = '<div class="list-group-item text-muted small">Tidak ditemukan.</div>';
					return;
				}
				box.innerHTML = '';
				items.forEach(function (item) {
					var a = document.createElement('a');
					a.href = 'javascript:void(0)';
					a.className = 'list-group-item list-group-item-action d-flex justify-content-between align-items-center';
					a.innerHTML =
						'<span>' + escapeHtml(item.label) + '</span>' +
						'<span class="text-muted small">' + escapeHtml(item.stock) + ' ' + escapeHtml(item.unit) + '</span>';
					a.addEventListener('click', function () {
						PRODUCT_MAP[item.id] = item;
						createRow(item.id, 1);
						box.style.display = 'none';
						document.getElementById('productSearch').value = '';
					});
					box.appendChild(a);
				});
			})
			.catch(function () {
				box.innerHTML = '<div class="list-group-item text-danger small">Gagal memuat data.</div>';
			});
	}

	/* ==================== Events ==================== */
	document.addEventListener('click', function (e) {
		var box = document.getElementById('searchResult');
		if (box && !e.target.closest('.position-relative')) {
			box.style.display = 'none';
		}
	});

	document.getElementById('addRowBtn').addEventListener('click', function () {
		createRow('', 1);
	});

	document.getElementById('productSearch').addEventListener('input', function () {
		var q = this.value.trim();
		clearTimeout(searchTimer);
		if (q.length < 1) {
			document.getElementById('searchResult').style.display = 'none';
			return;
		}
		searchTimer = setTimeout(function () { doSearch(q); }, 300);
	});

	document.getElementById('productSearch').addEventListener('keydown', function (e) {
		if (e.key === 'Enter') { e.preventDefault(); if (this.value.trim().length) doSearch(this.value.trim()); }
	});

	document.querySelector('#itemTable tbody').addEventListener('change', function (e) {
		if (e.target.classList.contains('item-product')) {
			refreshRow(e.target.closest('tr'), true);
		}
	});

	document.querySelector('#itemTable tbody').addEventListener('input', function (e) {
		if (e.target.classList.contains('item-qty')) {
			refreshRow(e.target.closest('tr'), true);
		}
	});

	document.querySelector('#itemTable tbody').addEventListener('click', function (e) {
		var btn = e.target.closest('.item-remove');
		if (btn) removeRow(btn.closest('tr'));
	});

	/* ==================== Save ==================== */
	function collectItems() {
		var items = [];
		var seen = {};
		document.querySelectorAll('.item-row').forEach(function (row) {
			var product = getSelectedProduct(row.querySelector('.item-product'));
			var qty = parseInt(row.querySelector('.item-qty').value, 10) || 0;
			if (!product || qty <= 0) return;

			if (qty > product.stock) {
				throw 'Stok "' + product.name + '" tidak cukup (tersedia ' + product.stock + ').';
			}
			if (seen[product.id]) {
				throw 'Barang "' + product.name + '" ditambahkan lebih dari satu baris.';
			}
			seen[product.id] = true;
			items.push({ product_id: product.id, qty: qty });
		});
		return items;
	}

	document.getElementById('saveBtn').addEventListener('click', function () {
		var btn = this;
		var items;
		try {
			items = collectItems();
		} catch (err) {
			alert(err);
			return;
		}

		if (!items.length) {
			alert('Minimal satu barang dengan qty lebih dari 0 harus diisi.');
			return;
		}

		var payload = buildFormUrlEncoded(new URLSearchParams());
		payload.append('invoice_no', document.getElementById('invoiceNo').value.trim());
		payload.append('transaction_date', document.getElementById('transactionDate').value);
		payload.append('items', JSON.stringify(items));

		btn.disabled = true;
		btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';

		fetch(window.SITE_URL + 'transaction/save', {
			method: 'POST',
			headers: {
				'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
				'X-Requested-With': 'XMLHttpRequest'
			},
			body: payload
		})
			.then(function (res) { return res.json(); })
			.then(function (data) {
				if (data.success) {
					window.location.href = window.SITE_URL + 'transaction/detail/' + data.transaction_id;
				} else {
					alert(data.message || 'Gagal menyimpan transaksi.');
					btn.disabled = false;
					btn.innerHTML = '<i class="bi bi-check-lg me-1"></i>Simpan Transaksi';
				}
			})
			.catch(function () {
				alert('Terjadi kesalahan jaringan. Silakan coba lagi.');
				btn.disabled = false;
				btn.innerHTML = '<i class="bi bi-check-lg me-1"></i>Simpan Transaksi';
			});
	});
})();
