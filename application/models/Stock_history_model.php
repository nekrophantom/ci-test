<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Stock_history_model — nyimpen jejak perubahan stok (bonus).
 */
class Stock_history_model extends CI_Model
{
	protected $table = 'stock_histories';

	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * Catat satu riwayat perubahan stok.
	 *
	 * @return int id riwayat yang baru
	 */
	public function add($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}

	/**
	 * Riwayat stok untuk satu barang, paling baru di atas.
	 */
	public function get_by_product($product_id, $limit = 50)
	{
		return $this->db->select('stock_histories.*, users.full_name')
			->from($this->table)
			->join('users', 'users.id = stock_histories.user_id', 'LEFT')
			->where('stock_histories.product_id', $product_id)
			->order_by('stock_histories.id', 'DESC')
			->limit($limit)
			->get()->result();
	}
}
