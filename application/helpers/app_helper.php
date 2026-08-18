<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Helper aplikasi - fungsi umum untuk seluruh view/controller.
 */

if ( ! function_exists('rupiah'))
{
	/**
	 * Ubah angka jadi format Rupiah, contoh: 1500000 -> Rp 1.500.000
	 * $with_symbol FALSE kalau cuma mau angkanya aja.
	 */
	function rupiah($amount, $with_symbol = TRUE)
	{
		$value = number_format((float) $amount, 0, ',', '.');
		return $with_symbol ? 'Rp ' . $value : $value;
	}
}