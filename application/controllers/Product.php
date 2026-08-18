<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Product — CRUD master barang (Test 1.A, Test 4) plus riwayat stok.
 */
class Product extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->require_login();

		$this->load->model('Product_model');
		$this->load->model('Category_model');
		$this->load->model('Stock_history_model');

		$this->data['title'] = 'Master Barang';
	}

	/**
	 * List barang: ada pencarian (q), filter kategori, filter status, dan pagination.
	 */
	public function index()
	{
		$keyword  = $this->input->get('q');
		$category = (int) $this->input->get('category');
		$status   = $this->input->get('status');

		$base_url = site_url('product/index');
		$per_page = 10;
		$total    = $this->Product_model->count_all($keyword, $category, $status);
		$offset   = (int) $this->input->get('per_page');

		$this->data['products']  = $this->Product_model->get_paged($per_page, $offset, $keyword, $category, $status);
		$this->data['categories'] = $this->Category_model->get_options();
		$this->data['total']     = $total;
		$this->data['keyword']   = $keyword;
		$this->data['filter_category'] = $category;
		$this->data['filter_status']   = $status;

		// Pagination-nya dibuat manual biar bisa ikut query string (per_page).
		$this->load->library('pagination');
		$config = array(
			'base_url'       => $base_url,
			'total_rows'     => $total,
			'per_page'       => $per_page,
			'page_query_string' => TRUE,
			'use_page_numbers'  => FALSE,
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

		$this->load->view('product/index', $this->data);
	}

	/**
	 * Form tambah/edit barang. Kalau $id diisi, berarti mode edit.
	 * Cuma admin yang boleh masuk ke sini.
	 */
	public function form($id = 0)
	{
		$this->require_role('admin');

		$this->data['product']    = NULL;
		$this->data['categories'] = $this->Category_model->get_options();
		$this->data['is_edit']    = FALSE;
		$this->data['title']      = 'Tambah Barang';

		if ($id > 0)
		{
			$product = $this->Product_model->get_by_id($id);
			if ( ! $product)
			{
				show_404();
			}
			$this->data['product'] = $product;
			$this->data['is_edit'] = TRUE;
			$this->data['title']   = 'Edit Barang - ' . $product->name;
		}

		$this->load->view('product/form', $this->data);
	}

	/**
	 * Proses simpan (tambah & edit). Sekalian ngecatat riwayat stok kalau
	 * stoknya diubah manual pas edit.
	 */
	public function save()
	{
		$this->require_role('admin');

		$this->form_validation->set_rules('code', 'Kode Barang', 'trim|required|max_length[20]');
		$this->form_validation->set_rules('name', 'Nama Barang', 'trim|required|max_length[150]');
		$this->form_validation->set_rules('price', 'Harga', 'trim|required|numeric|greater_than_equal_to[0]');
		$this->form_validation->set_rules('stock', 'Stok', 'trim|required|integer|greater_than_equal_to[0]');
		$this->form_validation->set_rules('unit', 'Satuan', 'trim|required|max_length[20]');
		$this->form_validation->set_rules('status', 'Status', 'trim|required|in_list[aktif,nonaktif]');

		$id = (int) $this->input->post('id');

		if ($this->form_validation->run() === FALSE)
		{
			$this->form($id);
			return;
		}

		$code = strtoupper(trim($this->input->post('code')));

		// Kode barang harus unik, kecuali kodenya milik dia sendiri.
		if ($this->Product_model->code_exists($code, $id))
		{
			$this->session->set_flashdata('flash', array('type' => 'error', 'message' => 'Kode barang "' . $code . '" sudah digunakan.'));
			redirect('product/form/' . $id);
		}

		$data = array(
			'code'        => $code,
			'name'        => trim($this->input->post('name')),
			'category_id' => $this->input->post('category_id') ? (int) $this->input->post('category_id') : NULL,
			'price'       => (float) $this->input->post('price'),
			'stock'       => (int) $this->input->post('stock'),
			'unit'        => trim($this->input->post('unit')),
			'status'      => $this->input->post('status'),
		);

		if ($id > 0)
		{
			// Kalau stoknya dirubah manual, biar keliatan di riwayat.
			$old = $this->Product_model->get_by_id($id);
			$this->Product_model->update($id, $data);

			if ($old && (int) $old->stock !== (int) $data['stock'])
			{
				$diff = (int) $data['stock'] - (int) $old->stock;
				$this->Stock_history_model->add(array(
					'product_id'   => $id,
					'type'         => $diff > 0 ? 'in' : 'adjust',
					'qty_change'   => $diff,
					'stock_before' => (int) $old->stock,
					'stock_after'  => (int) $data['stock'],
					'note'         => 'Edit manual oleh ' . $this->data['logged_in']['username'],
					'user_id'      => $this->data['logged_in']['id'],
				));
			}

			$this->flash('success', 'Barang berhasil diperbarui.', 'product');
		}
		else
		{
			$new_id = $this->Product_model->insert($data);
			$this->Stock_history_model->add(array(
				'product_id'   => $new_id,
				'type'         => 'in',
				'qty_change'   => (int) $data['stock'],
				'stock_before' => 0,
				'stock_after'  => (int) $data['stock'],
				'note'         => 'Barang baru',
				'user_id'      => $this->data['logged_in']['id'],
			));

			$this->flash('success', 'Barang berhasil ditambahkan.', 'product');
		}
	}

	/**
	 * Hapus barang. Nggak bakal jalan kalau barangnya udah pernah kepake
	 * di transaksi — biar data transaksi nggak bocor referensinya.
	 */
	public function delete($id = 0)
	{
		$this->require_role('admin');

		$product = $this->Product_model->get_by_id($id);
		if ( ! $product)
		{
			show_404();
		}

		$used = $this->db->where('product_id', $id)->count_all_results('transaction_details');
		if ($used > 0)
		{
			$this->flash('error', 'Barang tidak dapat dihapus karena sudah digunakan dalam transaksi.', 'product');
		}

		$this->Product_model->delete($id);
		$this->flash('success', 'Barang berhasil dihapus.', 'product');
	}

	/**
	 * Endpoint AJAX buat autocomplete barang di halaman transaksi (bonus).
	 * Balikin JSON, yang aktif doang yang muncul.
	 */
	public function search_ajax()
	{
		$keyword = $this->input->get('q');
		$items   = $this->Product_model->search_active($keyword, 15);

		$result = array();
		foreach ($items as $item)
		{
			$result[] = array(
				'id'     => $item->id,
				'code'   => $item->code,
				'name'   => $item->name,
				'price'  => (float) $item->price,
				'stock'  => (int) $item->stock,
				'unit'   => $item->unit,
				'label'  => '[' . $item->code . '] ' . $item->name,
			);
		}

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($result));
	}

	/**
	 * Riwayat perubahan stok untuk satu barang.
	 */
	public function stock_history($id = 0)
	{
		$product = $this->Product_model->get_by_id($id);
		if ( ! $product)
		{
			show_404();
		}

		$this->data['title']      = 'Riwayat Stok - ' . $product->name;
		$this->data['product']    = $product;
		$this->data['histories']  = $this->Stock_history_model->get_by_product($id, 100);

		$this->load->view('product/stock_history', $this->data);
	}
}
