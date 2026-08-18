<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php if (empty($logged_in)): ?>
	</div>
<?php else: ?>
			</main>
			<footer class="app-footer text-center small text-muted">
				&copy; <?php echo date('Y'); ?> Sistem Penjualan &mdash; Technical Test PHP / MySQL / CodeIgniter 3
			</footer>
		</div>
	</div>
<?php endif; ?>
<script src="<?php echo base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/app.js'); ?>"></script>
<?php if (isset($extra_js) && $extra_js): ?>
	<?php foreach ((array) $extra_js as $js): ?>
		<script src="<?php echo base_url($js); ?>"></script>
	<?php endforeach; ?>
<?php endif; ?>
</body>
</html>
