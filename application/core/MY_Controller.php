<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MY_Controller
 *
 * Controller basis yang di-extend semua controller aplikasi.
 * Tugasnya: nyiapin data umum buat view + nyediain cara cek login dan hak akses
 * biar nggak diulang-ulang di tiap controller.
 */
class MY_Controller extends CI_Controller
{
	public $data = array();

	public function __construct()
	{
		parent::__construct();

		// Data yang hampir selalu dibutuhkan view: nama site, status login, module aktif.
		$this->data['site_name']   = 'Sistem Penjualan';
		$this->data['logged_in']   = $this->session->userdata('logged_in');
		$this->data['module']      = $this->router->fetch_class();
		$this->data['current_url'] = $this->uri->segment(1);
	}

	/**
	 * Pastikan user udah login, kalau belum lempar ke halaman login.
	 */
	protected function require_login()
	{
		if (empty($this->data['logged_in']))
		{
			redirect('auth/login');
		}
	}

	/**
	 * Pastikan user login DAN role-nya termasuk yang diizinkan.
	 * Bisa dikasih satu role (string) atau beberapa (array).
	 */
	protected function require_role($roles)
	{
		$this->require_login();

		$roles = (array) $roles;
		if ( ! in_array($this->data['logged_in']['role'], $roles, TRUE))
		{
			show_error('Anda tidak memiliki hak akses ke halaman ini.', 403, 'Akses Ditolak');
		}
	}

	/**
	 * Shortcut buat nampilin flash message terus redirect.
	 * $type isinya 'success' / 'error' / 'warning' / 'info'.
	 */
	protected function flash($type, $message, $url)
	{
		$this->session->set_flashdata('flash', array('type' => $type, 'message' => $message));
		redirect($url);
	}
}
