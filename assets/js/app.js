document.addEventListener('DOMContentLoaded', function () {
	var toggle = document.getElementById('sidebarToggle');
	if (toggle) {
		toggle.addEventListener('click', function () {
			document.querySelector('.app-sidebar').classList.toggle('show');
		});
	}

	var autoDismiss = document.querySelectorAll('.alert-dismissible');
	setTimeout(function () {
		autoDismiss.forEach(function (el) {
			bootstrap.Alert.getOrCreateInstance(el).close();
		});
	}, 4000);

	document.querySelectorAll('.btn-delete').forEach(function (btn) {
		btn.addEventListener('click', function (e) {
			e.preventDefault();
			if (window.confirm('Yakin ingin menghapus barang "' + btn.dataset.name + '"?')) {
				var form = document.getElementById('deleteForm');
				form.action = btn.dataset.url;
				form.submit();
			}
		});
	});
});
