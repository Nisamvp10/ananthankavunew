<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Activity_model extends CI_Model {
    public function install(){
        if (!$this->db->table_exists('admin_activity')){
            $this->db->query("CREATE TABLE IF NOT EXISTS admin_activity (
                id BIGINT AUTO_INCREMENT PRIMARY KEY, actor_id INT NOT NULL, actor VARCHAR(100) NOT NULL,
                action VARCHAR(12) NOT NULL, area VARCHAR(64) NOT NULL, record_id BIGINT NOT NULL,
                summary VARCHAR(200) NOT NULL, occurred DATETIME NOT NULL, INDEX(actor_id,id), INDEX(occurred)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            unset($this->db->data_cache['table_names']);
        }
    }
    public function record($action,$area,$id,$label){
        $this->install();
        $this->db->insert('admin_activity',['actor_id'=>(int)$this->session->login_id,
            'actor'=>$this->session->user_name,'action'=>$action,'area'=>$area,'record_id'=>(int)$id,
            'summary'=>mb_substr(strip_tags((string)$label),0,190),
            'occurred'=>(new DateTimeImmutable('now',new DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s')]);
    }
    public function listing(){
        $this->install();
        $filters=[];
        foreach(['actor_id','action','day'] as $key){
            $value=$this->input->get($key);
            $filters[$key]=is_string($value)?$value:'';
        }
        $people=$this->db->select('log_id,user_name')->order_by('user_name')->get('login')->result();
        if((int)$filters['actor_id']) $this->db->where('actor_id',(int)$filters['actor_id']);
        if($filters['action']) $this->db->where('action',$filters['action']);
        if(preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D',$filters['day']))
            $this->db->where('occurred >=',$filters['day'].' 00:00:00')->where('occurred <=',$filters['day'].' 23:59:59');
        $offset=max(0,(int)$this->input->get('offset'));
        $rows=$this->db->order_by('id','desc')->limit(31,$offset)->get('admin_activity')->result();
        return compact('people','filters','offset','rows');
    }
}
