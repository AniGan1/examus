<?php

use function Avifinfo\read;

defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('UTC');
class Main extends CI_Controller
{

	public function index()
	{
		$this->load->model("products");
		$res['products'] = $this->products->selects();
		$this->load->view('temp/head');
		$id_role =  $this->session->userdata("id_role");
		if ($id_role == 1) {
			$this->load->view('temp/navbar_client');
		} elseif ($id_role == 2) {
			redirect('manager/services');
		} else {
			$this->load->view('temp/navbar');
		}


		$this->load->view('index', $res);
		$this->load->view('temp/footer');
	}
	public function login()
	{
		if (!empty($_POST)) {
			$this->load->model('users');
			$user = $this->users->select($_POST);

			if ($user && password_verify($_POST['password'], $user[0]['password'])) {
				$this->session->set_userdata($user[0]);
				redirect("main/index");
			} else {
				echo "Логин либо пароль неверный";
			}
		} else {
			$this->load->view('temp/head');
			$this->load->view('temp/navbar');
			$this->load->view('login');
			$this->load->view('temp/footer');
		}
	}
	public function register()
	{
		if (!empty($_POST)) {
			$this->load->model('users');

			$_POST['hashed_password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);

			$this->users->insert($_POST);
			$user = $this->users->select($_POST);
			if ($user) {
				$this->session->set_userdata($user[0]);
				redirect("main/index");
			}
		} else {
			$this->load->view('temp/head');
			$this->load->view('temp/navbar');
			$this->load->view('register');
			$this->load->view('temp/footer');
		}
	}
	public function logout()
	{
		$this->session->sess_destroy();
		redirect('main/index');
	}
	public function notfound()
	{
		echo "<h2> Ничего не найдено</h2>";
	}
}
