<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model
{
	protected $table = 'users';

	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * Cari user dari usernamenya.
	 */
	public function get_by_username($username)
	{
		return $this->db->where('username', $username)->get($this->table)->row();
	}

	/**
	 * Cari user dari id-nya.
	 */
	public function get_by_id($id)
	{
		return $this->db->where('id', $id)->get($this->table)->row();
	}

	/**
	 * Coba login. Kalau username & password pas (dan akunnya aktif),
	 * balikin data user; kalau nggak, NULL.
	 */
	public function attempt_login($username, $password)
	{
		$user = $this->get_by_username($username);

		if ($user && (int) $user->is_active === 1 && password_verify($password, $user->password))
		{
			return $user;
		}

		return NULL;
	}
}
