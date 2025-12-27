<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Users extends CI_Model
{
    public function insert($array)
    {
        $sql = "INSERT INTO `users`( `fio`, `login`, `password`) VALUES (?, ?, ?)";
        $res = $this->db->query($sql, array($array['fio'], $array['login'], $array['hashed_password'],));
        return $res;
    }
    public function select($array)
    {
        $sql = "SELECT * from users WHERE login = ?";
        $res = $this->db->query($sql, array($array['login']));
        return $res->result_array();
    }
    public function select_fio($id_user)
    {
        $sql = "SELECT fio from users WHERE id_user = ?";
        $res = $this->db->query($sql, array($id_user));
        return $res->result_array();
    }

    public function update($array)
    {
        $sql = "UPDATE `users` SET `fio`= ? WHERE id_user = ?";
        $res = $this->db->query($sql, array($array['fio'], $array['id_user']));
        return $res;
    }
}
