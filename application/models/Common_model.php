<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Common_model extends CI_Model {
	 function __construct(){
        $this->load->database();
    }

    public function insertData($table,$data){
    	$this->db->insert($table,$data);
        return $this->db->affected_rows();
    }
    public function getAlldata($table,$select='*',$where = false,$table_id = FALSE){
        if($where){
            $this->db->select($select);
            $this->db->from($table);
            $this->db->where($where);
            $query = $this->db->get();
            return $query->row();
        }else{
            $this->db->select($select);
            $this->db->from($table);
						$this->db->order_by($table_id, "desc");
            $query = $this->db->get();
            return $query->result();
        }
    }
    public function update_data($table,$data,$where = false){
        if($where){
                $this->db->where($where);
            }
             $this->db->update($table,$data);
             return  $this->db->insert_id();
        }

    public function delete($table,$id = false){
        if($id){
             $this->db->where($id);
             $this->db->delete($table);
             return $this->db->affected_rows();
        }
    }


}
