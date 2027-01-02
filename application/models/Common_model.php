<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Common_model extends CI_Model {
	 function __construct(){
        $this->load->database();
    }

    private function track($action,$table,$id,$data){
        $names=['pooja'=>'Poojas','scroll'=>'Notices','bank'=>'Bank details','slider'=>'Sliders','events'=>'Events'];
        if(isset($names[$table])) admin_event($action,$names[$table],$id,$data['poojas_name']??$data['scroll_news']??$data['bank']??$data['path']??'');
    }
    public function insertData($table,$data){
    	$this->db->insert($table,$data);
        $count=$this->db->affected_rows();
        if($count>0) $this->track('Add',$table,$this->db->insert_id(),$data);
        return $count;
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
             $count=$this->db->affected_rows();
             if($count>0 && $where) $this->track('Edit',$table,reset($where),$data);
             return $count;
        }

    public function delete($table,$id = false){
        if($id){
             $before=$this->db->get_where($table,$id)->row_array();
             $this->db->where($id);
             $this->db->delete($table);
             $count=$this->db->affected_rows();
             if($count>0) $this->track('Delete',$table,reset($id),$before?:[]);
             return $count;
        }
    }


}
