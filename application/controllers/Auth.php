<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Auth — login & logout (Test 1.E).
 */
class Auth extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');
	}

	/**
	 * Form login. Kalau udah login, langsung dilempar ke dashboard.
	 */
	public function login()
	{
		if ( ! empty($this->data['logged_in']))
		{
			redirect('dashboard');
		}

		$this->data['title'] = 'Login';

		$this->form_validation->set_rules('username', 'Username', 'trim|required');
		$this->form_validation->set_rules('password', 'Password', 'required');

		if ($this->form_validation->run() === FALSE)
		{
			$this->load->view('auth/login', $this->data);
			return;
		}

		$username = $this->input->post('username');
		$password = $this->input->post('password');

		$user = $this->User_model->attempt_login($username, $password);

		if ( ! $user)
		{
			$this->data['error'] = 'Username atau password salah.';
			$this->load->view('auth/login', $this->data);
			return;
		}

		// Simpan data user ke session biar bisa dipakai di halaman lain.
		$this->session->set_userdata('logged_in', array(
			'id'        => $user->id,
			'username'  => $user->username,
			'full_name' => $user->full_name,
			'role'      => $user->role,
		));

		$this->session->set_flashdata('flash', array('type' => 'success', 'message' => 'Selamat datang, ' . $user->full_name . '!'));
		redirect('dashboard');
	}

	/**
	 * Logout: bersihin session terus ke halaman login.
	 */
	public function logout()
	{
		$this->session->unset_userdata('logged_in');
		$this->session->sess_destroy();
		redirect('auth/login');
	}
}
