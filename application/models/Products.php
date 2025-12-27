<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Products extends CI_Model
{
    public function insert($array)
    {
        $sql = "INSERT INTO `products`( `name`, `size`, `material`, `price`, `company`, `img`) VALUES (?, ?, ?, ?, ?, ?)";
        $res = $this->db->query($sql, array($array['name'], $array['size'], $array['material'],  $array['price'], $array['company'], $array['img']));
        return $res;
    }
    public function selects()
    {
        $sql = "SELECT * FROM products;";
        $res = $this->db->query($sql);
        return $res->result_array();
    }
    public function select($id)
    {
        $sql = "SELECT * FROM products WHERE id_product = ?;";
        $res = $this->db->query($sql, array($id));
        return $res->result_array();
    }
    public function update($array)
    {
        $sql = "UPDATE `products` SET `name`= ? ,`material`= ? ,`price`= ? ,`company`= ? WHERE  id_product = ?;";
        $res = $this->db->query($sql, array($array['name'], $array['material'], $array['price'], $array['company'], $array['id_product']));
        return $res;
    }
    public function delete($id_product)
    {
        $sql = "DELETE FROM `products` WHERE  id_product = ?;";
        $res = $this->db->query($sql, array($id_product));
        return $res;
    }

}
