<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Board_model extends CI_Model {
    const TABLE='temple_members';
    private function originals(){
        $rows=[];
        foreach([[3,'Dr Dileep Kumar KP','President'],[6,'Anilkumar Sivanandanam','Director Board Member'],
            [4,'Leela Kumari KN','Director Board Member'],[5,'Sajitha Kumari P V','Finance Secretary']] as $i=>[$n,$name,$role])
            $rows[]=['name'=>$name,'designation'=>$role,'profile'=>'','photo'=>"images/admin/$n.jpg",'position'=>($i+1)*10,'published'=>1];
        return $rows;
    }
    public function members($admin=false){
        if (!$this->db->table_exists(self::TABLE)){
            if (!$admin) return $this->originals();
            $this->db->query('CREATE TABLE IF NOT EXISTS temple_members (
                id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, designation VARCHAR(120) NOT NULL,
                profile TEXT NOT NULL, photo VARCHAR(255) NOT NULL, position INT NOT NULL, published TINYINT NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
            unset($this->db->data_cache['table_names']);
            $this->db->insert_batch(self::TABLE,$this->originals());
        }
        if (!$admin) $this->db->where('published',1);
        return $this->db->order_by('position')->order_by('id')->get(self::TABLE)->result_array();
    }
    public function photos(){
        $paths=[];
        foreach(glob(FCPATH.'images/admin/*') as $file){
            if(is_file($file) && preg_match('/^[a-z0-9 _.-]+[.](png|jpe?g|webp)$/iD',basename($file)))
                $paths[]='images/admin/'.basename($file);
        }
        return $paths;
    }
}
