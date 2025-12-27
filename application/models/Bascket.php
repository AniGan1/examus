<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Bascket extends CI_Model
{

    public function insert($array)
    {
        $sql = "INSERT INTO `bascket`( `id_user`, `id_product`, `date`, `count`, `total_price`) VALUES (?, ?, ?, ?, ?)";
        $res = $this->db->query($sql, array($array['id_user'], $array['id_product'], $array['date'], $array['count'], $array['total_price']));
        return $res;
    }
    public function select($id)
    {
        $sql = "SELECT * FROM bascket, products WHERE bascket.id_user = ? AND bascket.id_product  = products.id_product ;";
        $res = $this->db->query($sql, array($id));
        return $res->result_array();
    }
    public function filter($date)
    {
        $sql = "SELECT * FROM users, bascket, products WHERE date = ? AND bascket.id_product  = products.id_product AND bascket.id_user  = users.id_user ;";
        $res = $this->db->query($sql, array($date));
        return $res->result_array();
    }
}
