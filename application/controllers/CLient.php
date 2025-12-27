<?php
defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('UTC');
class CLient extends CI_Controller
{
    public function profile()
    {
        $id_user = $this->session->userdata('id_user');
        $this->load->model("bascket");
        $this->load->model("users");
        $res['bascket'] = $this->bascket->select($id_user);
        $res['fio'] = $this->users->select_fio($id_user)[0];
        $id_role = $this->session->userdata('id_role');
        if ($id_role != 1) {
            redirect('main/login');
        }
        $this->load->view('temp/head');
        $this->load->view('temp/navbar_client');
        $this->load->view('client/profile', $res);
        $this->load->view('temp/footer');
    }

    public function buy()
    {
        $id_role = $this->session->userdata('id_role');
        $id_user = $this->session->userdata('id_user');
        if ($id_role != 1) {
            redirect('main/login');
        }

        if (!empty($_POST)) {
            $this->load->model("bascket");
            $array = array(
                'id_user' => $id_user,
                'id_product' => $_POST['id_product'],
                'date' => date('Y-m-d'),
                'count' =>  $_POST['count'],
                'total_price' => $_POST['count'] * $_POST['price'],
            );
            $this->bascket->insert($array);
            redirect('cLient/profile');
        } else {
            $id_product = $this->uri->segment(3);
            $this->load->model("products");
            $res['product'] = $this->products->select($id_product)[0];
            $this->load->view('temp/head');
            $this->load->view('temp/navbar_client');
            $this->load->view('client/buy', $res);
            $this->load->view('temp/footer');
        }
    }

    public function edit()
    {
        $this->load->model("users");
        $array = array(
            'fio' => $_POST['fio'],
            'id_user' => $this->session->userdata('id_user')
        );
        $this->users->update($array);
        redirect('client/profile');
    }
}
