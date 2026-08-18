<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends CI_Model
{
	protected $table = 'categories';

	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * Semua kategori, diurutin sesuai nama.
	 */
	public function get_all()
	{
		return $this->db->order_by('name', 'ASC')->get($this->table)->result();
	}

	/**
	 * Kategori dalam bentuk [id => name] — cocok untuk isi dropdown.
	 */
	public function get_options()
	{
		$rows   = $this->get_all();
		$result = array();
		foreach ($rows as $row)
		{
			$result[$row->id] = $row->name;
		}
		return $result;
	}

	/**
	 * Satu kategori doang.
	 */
	public function get_by_id($id)
	{
		return $this->db->where('id', $id)->get($this->table)->row();
	}
}
