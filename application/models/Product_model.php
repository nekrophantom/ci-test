<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Product_model — semua urusan master barang (Test 1.A).
 */
class Product_model extends CI_Model
{
	protected $table = 'products';

	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * Query dasar: ambil barang sekalian bawa nama kategorinya.
	 */
	private function _base_query()
	{
		$this->db->select('products.*, categories.name AS category_name')
			->from($this->table)
			->join('categories', 'categories.id = products.category_id', 'LEFT');
	}

	/**
	 * Filter yang dipakai di list barang: cari kode/nama, kategori, sama status.
	 * Yang kosong dilewatin aja.
	 */
	private function _apply_filter($keyword = '', $category = 0, $status = '')
	{
		if ( ! empty($keyword))
		{
			$this->db->group_start()
				->like('products.code', $keyword)
				->or_like('products.name', $keyword)
				->group_end();
		}

		if ((int) $category > 0)
		{
			$this->db->where('products.category_id', (int) $category);
		}

		if ( ! empty($status) && $status !== 'semua')
		{
			$this->db->where('products.status', $status);
		}
	}

	/**
	 * List barang buat halaman list, udah dipaginasi + difilter.
	 */
	public function get_paged($limit, $offset, $keyword = '', $category = 0, $status = '')
	{
		$this->_base_query();
		$this->_apply_filter($keyword, $category, $status);

		return $this->db->order_by('products.code', 'ASC')
			->limit($limit, $offset)
			->get()->result();
	}

	/**
	 * Total barang sesuai filter — kepake buat ngitung jumlah halaman.
	 */
	public function count_all($keyword = '', $category = 0, $status = '')
	{
		$this->_apply_filter($keyword, $category, $status);
		return $this->db->count_all_results($this->table);
	}

	/**
	 * Ambil satu barang lengkap sama nama kategorinya.
	 */
	public function get_by_id($id)
	{
		$this->_base_query();
		return $this->db->where('products.id', $id)->get()->row();
	}

	/**
	 * Cek kode barang udah kepake atau belum (buat validasi unik).
	 * $exclude_id biar pas edit, kodenya sendiri nggak ikut kedeteksi.
	 */
	public function code_exists($code, $exclude_id = 0)
	{
		$this->db->where('code', $code);
		if ($exclude_id > 0)
		{
			$this->db->where('id !=', $exclude_id);
		}
		return $this->db->count_all_results($this->table) > 0;
	}

	/**
	 * Simpan barang baru.
	 *
	 * @return int id yang baru kebuat
	 */
	public function insert($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}

	/**
	 * Update data barang.
	 */
	public function update($id, $data)
	{
		$this->db->where('id', $id)->update($this->table, $data);
	}

	/**
	 * Hapus barang.
	 */
	public function delete($id)
	{
		$this->db->where('id', $id)->delete($this->table);
	}

	/**
	 * Cari barang buat autocomplete di halaman transaksi (AJAX).
	 * Barang yang keliatan cuma yang statusnya aktif.
	 */
	public function search_active($keyword, $limit = 10)
	{
		$this->_base_query();
		$this->db->where('products.status', 'aktif')
			->group_start()
			->like('products.code', $keyword)
			->or_like('products.name', $keyword)
			->group_end()
			->order_by('products.name', 'ASC')
			->limit($limit);

		return $this->db->get()->result();
	}

	/**
	 * Barang aktif yang masih punya stok — buat dropdown di form transaksi.
	 */
	public function get_available()
	{
		$this->_base_query();
		return $this->db->where('products.status', 'aktif')
			->where('products.stock >', 0)
			->order_by('products.name', 'ASC')
			->get()->result();
	}

	/**
	 * Baca stok sekarang sambil ngunci barisnya (FOR UPDATE).
	 * Dipanggil dari dalam transaksi DB biar dua request nggak saling nimpa.
	 */
	public function get_stock_locked($product_id)
	{
		$row = $this->db->query('SELECT stock FROM products WHERE id = ? FOR UPDATE', array($product_id))->row();
		return $row ? (int) $row->stock : NULL;
	}

	/**
	 * Kurangin stok secara atomik. Baris baru kebuat kalau stoknya cukup
	 * (dimasukin ke WHERE), jadi dijamin nggak akan pernah negatif.
	 *
	 * @return bool TRUE kalau ada baris yang ke-update (stok cukup)
	 */
	public function decrement_stock($product_id, $qty)
	{
		$this->db->query('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?', array($qty, $product_id, $qty));
		return $this->db->affected_rows() === 1;
	}
}
