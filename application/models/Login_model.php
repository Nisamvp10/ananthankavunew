<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Login_model extends CI_Model {
    public function authenticate($name,$password) {
        if (!is_string($name) || !is_string($password) || $password==='') return false;
        $row=$this->db->get_where('login',['user_name'=>$name,'status'=>1])->row();
        if (!$row || $row->user_name!==$name) return false;
        if (strlen($row->password)===32 && hash_equals($row->password,md5($password))) {
            if (strlen($password)>72) return false;
            $hash=password_hash($password,PASSWORD_BCRYPT);
            $this->db->update('login',['password'=>$hash],['log_id'=>$row->log_id,'password'=>$row->password]);
            if (!$this->db->affected_rows()) return false;
            $row->password=$hash;
        } elseif (strlen($password)>72 || !password_verify($password,$row->password)) return false;
        return $row;
    }
}
