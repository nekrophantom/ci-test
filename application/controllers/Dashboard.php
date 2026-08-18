<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Dashboard — statistik ringkas buat halaman depan (bonus).
 */
class Dashboard extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->require_login();
		$this->load->model('Product_model');
		$this->load->model('Transaction_model');
	}

	public function index()
	{
		$this->data['title'] = 'Dashboard';

		$this->data['total_barang']    = (int) $this->Product_model->count_all();
		$this->data['total_stok']      = (int) $this->db->select('COALESCE(SUM(stock),0) AS total')->from('products')->get()->row()->total;
		$this->data['total_transaksi'] = (int) $this->Transaction_model->count_all();

		// Penjualan hari ini aja.
		$today        = date('Y-m-d');
		$summary      = $this->Transaction_model->get_summary('', $today, $today);
		$this->data['penjualan_hari_ini'] = (float) $summary->total_penjualan;
		$this->data['jumlah_transaksi_hari_ini'] = (int) $summary->total_transaksi;

		// Barang yang stoknya udah mau abis (kurang dari 5).
		$this->data['stok_menipis'] = $this->db->select('products.*, categories.name AS category_name')
			->from('products')
			->join('categories', 'categories.id = products.category_id', 'LEFT')
			->where('products.stock <=', 5)
			->where('products.status', 'aktif')
			->order_by('products.stock', 'ASC')
			->limit(10)
			->get()->result();

		// Transaksi paling baru.
		$this->data['transaksi_terbaru'] = $this->Transaction_model->get_paged(5, 0);

		// Data buat grafik penjualan 7 hari ke belakang.
		$this->data['daily_sales'] = $this->Transaction_model->get_daily_sales(7);

		$this->load->view('dashboard/index', $this->data);
	}
}
