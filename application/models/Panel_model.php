<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Panel_model extends CI_Model {
    public function install(){
        if (!$this->db->table_exists('temple_features'))
            $this->db->query("CREATE TABLE IF NOT EXISTS temple_features (
                id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(120) NOT NULL, body TEXT NOT NULL,
                link VARCHAR(500) NOT NULL, position INT NOT NULL, published TINYINT NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        if (!$this->db->table_exists('pooja_completed'))
            $this->db->query("CREATE TABLE IF NOT EXISTS pooja_completed (
                booking_id INT PRIMARY KEY, admin_id INT NOT NULL, completed_at DATETIME NOT NULL
            ) ENGINE=InnoDB");
        unset($this->db->data_cache['table_names']);
    }
    public function features($public=true){
        if ($public && !$this->db->table_exists('temple_features')) return [];
        if ($public) $this->db->where('published',1);
        return $this->db->order_by('position')->order_by('id','DESC')->get('temple_features')->result();
    }
    public function bookings($q,$state,$offset){
        $db=$this->db;
        $totals=$db->select('COUNT(*) AS total, COUNT(c.booking_id) AS done',false)
            ->from('booking_details b')->join('pooja_completed c','c.booking_id=b.booking_id','left')->get()->row();
        $db->from('booking_details b')->join('pooja_completed c','c.booking_id=b.booking_id','left')
            ->join('login l','l.log_id=c.admin_id','left');
        if ($state==='completed') $db->where('c.booking_id IS NOT NULL',null,false);
        if ($state==='pending') $db->where('c.booking_id IS NULL',null,false);
        if (preg_match('/^#[0-9]+$/D',$q)) $db->where('b.booking_id',(int)substr($q,1));
        elseif (preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D',$q)) $db->where('b.date',$q);
        elseif ($q!=='') $db->group_start()->like('b.customer_name',$q)->or_like('b.pooja',$q)
            ->or_like('b.ph',$q)->or_like('b.date',$q)->or_like('b.booking_id',$q)->group_end();
        $count=$db->count_all_results('',false);
        $offset=min($offset,max(0,(int)floor(($count-1)/20)*20));
        $rows=$db->select('b.*, c.completed_at, l.user_name')->order_by('b.booking_id','DESC')->limit(20,$offset)->get()->result();
        return compact('totals','rows','count','q','state','offset');
    }
}
