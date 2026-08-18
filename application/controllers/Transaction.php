<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Transaction — transaksi penjualan (Test 1.B & 1.C, Test 4) + nota & best seller.
 */
class Transaction extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->require_login();

		$this->load->model('Transaction_model');
		$this->load->model('Product_model');
	}

	/**
	 * Riwayat transaksi, bisa disaring per no. transaksi dan rentang tanggal.
	 */
	public function index()
	{
		$this->data['title'] = 'Riwayat Transaksi';

		$invoice = $this->input->get('invoice');
		$start   = $this->input->get('start_date');
		$end     = $this->input->get('end_date');

		$per_page = 10;
		$total    = $this->Transaction_model->count_all($invoice, $start, $end);
		$offset   = (int) $this->input->get('per_page');

		$this->data['transactions'] = $this->Transaction_model->get_paged($per_page, $offset, $invoice, $start, $end);
		$this->data['total']        = $total;
		$this->data['invoice']      = $invoice;
		$this->data['start_date']   = $start;
		$this->data['end_date']     = $end;

		$this->load->library('pagination');
		$config = array(
			'base_url'       => site_url('transaction/index'),
			'total_rows'     => $total,
			'per_page'       => $per_page,
			'page_query_string' => TRUE,
			'query_string_segment' => 'per_page',
			'full_tag_open'  => '<ul class="pagination pagination-sm mb-0">',
			'full_tag_close' => '</ul>',
			'first_tag_open' => '<li class="page-item">',
			'first_tag_close'=> '</li>',
			'first_link'     => '&laquo;',
			'last_tag_open'  => '<li class="page-item">',
			'last_tag_close' => '</li>',
			'last_link'      => '&raquo;',
			'next_tag_open'  => '<li class="page-item">',
			'next_tag_close' => '</li>',
			'prev_tag_open'  => '<li class="page-item">',
			'prev_tag_close' => '</li>',
			'cur_tag_open'   => '<li class="page-item active"><a class="page-link" href="#">',
			'cur_tag_close'  => '</a></li>',
			'num_tag_open'   => '<li class="page-item">',
			'num_tag_close'  => '</li>',
		);
		$this->pagination->initialize($config);
		$this->data['pagination'] = $this->pagination->create_links();

		$this->load->view('transaction/list', $this->data);
	}

	/**
	 * Form transaksi baru — yang bisa kepilih cuma barang aktif berstok.
	 */
	public function create()
	{
		$this->data['title']      = 'Transaksi Baru';
		$this->data['invoice_no'] = $this->Transaction_model->generate_invoice_no();
		$this->data['today']      = date('Y-m-d\TH:i');
		$this->data['products']   = $this->Product_model->get_available();

		// Data produk dikasih ke client dalam JSON buat ngitung total di form.
		$product_map = array();
		foreach ($this->data['products'] as $p)
		{
			$product_map[$p->id] = array(
				'code'   => $p->code,
				'name'   => $p->name,
				'price'  => (float) $p->price,
				'stock'  => (int) $p->stock,
				'unit'   => $p->unit,
			);
		}
		$this->data['product_map'] = $product_map;

		$this->data['extra_js'] = array('assets/js/transaction.js');

		$this->load->view('transaction/create', $this->data);
	}

	/**
	 * Simpan transaksi baru. Item dikirim sebagai JSON lewat POST.
	 */
	public function save()
	{
		$invoice_no = $this->input->post('invoice_no');
		$date       = $this->input->post('transaction_date');
		$items_raw  = json_decode($this->input->post('items'), TRUE);

		if ( ! $invoice_no || ! $date || empty($items_raw) || ! is_array($items_raw))
		{
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode(array('success' => FALSE, 'message' => 'Data transaksi tidak lengkap.')));
			return;
		}

		$items = array();
		foreach ($items_raw as $row)
		{
			$product_id = (int) $row['product_id'];
			$qty        = (int) $row['qty'];
			if ($product_id <= 0 || $qty <= 0)
			{
				continue;
			}

			// Harga selalu diambil dari DB, jangan pernah percaya kiriman klien.
			$product = $this->Product_model->get_by_id($product_id);
			if ( ! $product)
			{
				$this->output
					->set_content_type('application/json')
					->set_output(json_encode(array('success' => FALSE, 'message' => 'Barang tidak ditemukan.')));
				return;
			}

			$items[] = array(
				'product_id' => $product_id,
				'price'      => (float) $product->price,
				'qty'        => $qty,
			);
		}

		if (empty($items))
		{
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode(array('success' => FALSE, 'message' => 'Minimal satu barang harus diisi.')));
			return;
		}

		// Rapihin tanggal jadi format standar Y-m-d H:i:s.
		$date = date('Y-m-d H:i:s', strtotime($date));

		$result = $this->Transaction_model->create_transaction($invoice_no, $date, $items, $this->data['logged_in']['id']);

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($result));
	}

	/**
	 * Detail transaksi (Test 1.C).
	 */
	public function detail($id = 0)
	{
		$data = $this->Transaction_model->get_detail($id);
		if ( ! $data)
		{
			show_404();
		}

		$this->data['title']   = 'Detail Transaksi - ' . $data['header']->invoice_no;
		$this->data['header']  = $data['header'];
		$this->data['items']   = $data['items'];

		$this->load->view('transaction/detail', $this->data);
	}

	/**
	 * Halaman cetak nota (bonus).
	 */
	public function nota($id = 0)
	{
		$data = $this->Transaction_model->get_detail($id);
		if ( ! $data)
		{
			show_404();
		}

		$this->data['title']  = 'Nota - ' . $data['header']->invoice_no;
		$this->data['header'] = $data['header'];
		$this->data['items']  = $data['items'];

		$this->load->view('transaction/nota', $this->data);
	}

	/**
	 * Barang terlaris (bonus), dengan filter periode & batas jumlah.
	 */
	public function best()
	{
		$this->data['title'] = 'Barang Terlaris';

		$start = $this->input->get('start_date');
		$end   = $this->input->get('end_date');
		$limit = (int) $this->input->get('limit');
		if ($limit <= 0 || $limit > 100)
		{
			$limit = 10;
		}

		$this->data['items']     = $this->Transaction_model->get_best_selling($start, $end, $limit);
		$this->data['start_date'] = $start;
		$this->data['end_date']   = $end;
		$this->data['limit']      = $limit;

		$this->load->view('transaction/best', $this->data);
	}
}
