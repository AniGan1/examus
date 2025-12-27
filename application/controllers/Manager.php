<?php
defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('UTC');
class Manager extends CI_Controller
{
    public function services()
    {
        $this->load->model("products");
        if (!empty($_POST)) {
            $uploaddir = 'img/';
            $uploadfile = $uploaddir . basename($_FILES['img']['name']);
            $_POST['img'] = $_FILES['img']['name'];
            if (move_uploaded_file($_FILES['img']['tmp_name'], $uploadfile)) {
                $this->products->insert($_POST);
                redirect('manager/services');
            } else {
                redirect('manager/services');
            }
        } else {
            $res['products'] = $this->products->selects();
            $id_role = $this->session->userdata('id_role');
            if ($id_role != 2) {
                redirect('main/login');
            }
            $this->load->view('temp/head');
            $this->load->view('temp/navbar_manager');
            $this->load->view('manager/services', $res);
            $this->load->view('temp/footer');
        }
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
        if (!empty($_POST)) {
            $this->load->model('products');
            $this->products->update($_POST);
            redirect('manager/services');
        } else {
            $id_product['id_product'] = $this->uri->segment(3);

            $this->load->view('temp/head');
            $this->load->view('temp/navbar_manager');
            $this->load->view('manager/edit', $id_product);
            $this->load->view('temp/footer');
        }
    }
    public function delete()
    {
        $id_product['id_product'] = $this->uri->segment(3);
        $this->load->model('products');
        $this->products->delete($id_product);
        redirect('manager/services');
    }

    public function applications()
    {
        $date = date('Y-m-d');
        if (!empty($_POST)) {
            $date = $_POST['date'];
        }
        $this->load->model("bascket");
        $res['bascket'] = $this->bascket->filter($date);
        $this->load->view('temp/head');
        $this->load->view('temp/navbar_manager');
        $this->load->view('manager/applications', $res);
        $this->load->view('temp/footer');
    }
}
