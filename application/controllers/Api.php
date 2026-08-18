<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Api — REST API sederhana buat data barang (bonus).
 *
 * Endpoint (GET):
 *   /api/product              -> semua barang (opsional ?q=keyword)
 *   /api/product/{id}         -> detail satu barang
 *   /api/product/search?q=... -> cari barang yang aktif
 *
 * Response-nya JSON: {"success":true,"data":[...]}
 */
class Api extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Product_model');
	}

	/**
	 * REST: /api/product dan /api/product/{id}.
	 */
	public function product()
	{
		$segments = $this->uri->segment_array();
		$id       = NULL;

		// /api/product/{id}
		if (count($segments) >= 3 && is_numeric($segments[3]))
		{
			$id = (int) $segments[3];
		}

		if ($id !== NULL)
		{
			$product = $this->Product_model->get_by_id($id);
			if ( ! $product)
			{
				$this->_response(404, FALSE, 'Barang tidak ditemukan.');
				return;
			}
			$this->_response(200, TRUE, 'OK', array($this->_map($product)));
			return;
		}

		$keyword = $this->input->get('q');
		$limit   = (int) $this->input->get('limit');
		if ($limit <= 0 || $limit > 500)
		{
			$limit = 100;
		}

		if ($keyword !== NULL)
		{
			$products = $this->Product_model->search_active($keyword, $limit);
		}
		else
		{
			$products = $this->db->order_by('code', 'ASC')->limit($limit)->get('products')->result();
		}

		$data = array_map(array($this, '_map'), $products);

		$this->_response(200, TRUE, 'OK', $data);
	}

	/**
	 * Mindahin satu record produk ke struktur JSON API.
	 */
	private function _map($product)
	{
		return array(
			'id'            => (int) $product->id,
			'kode'          => $product->code,
			'nama'          => $product->name,
			'kategori'      => isset($product->category_name) ? $product->category_name : NULL,
			'harga'         => (float) $product->price,
			'stok'          => (int) $product->stock,
			'satuan'        => $product->unit,
			'status'        => $product->status,
		);
	}

	/**
	 * Bungkus response jadi JSON rapi + status HTTP.
	 */
	private function _response($http_code, $success, $message, $data = array())
	{
		$this->output
			->set_status_header($http_code)
			->set_content_type('application/json')
			->set_output(json_encode(array(
				'success' => $success,
				'message' => $message,
				'data'    => $data,
			)));
	}
}
