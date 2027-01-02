<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Site_settings extends CI_Model {
    const DEFAULTS=[
        'title'=>'AnanthanKavu','subtitle'=>'Naga Lakshmi Temple',
        'association'=>'Kerala Sarpakkavu Samrakshana Samithi',
        'location'=>'Kodungoor, Kerala',
        'address'=>"Kodungoor, Vazhoor P.O.\nKottayam, Kerala 686504",
        'phone'=>'+91 98472 45103','whatsapp'=>'+91 98472 45103',
        'email'=>'drdileepkumarkp@gmail.com',
        'facebook'=>'https://www.facebook.com/Ananthankavu/',
        'instagram'=>'','youtube'=>'','x'=>''
    ];
    const NETWORKS=['facebook'=>'Facebook','instagram'=>'Instagram','youtube'=>'YouTube','x'=>'X'];
    public function values(){
        $defaults=self::DEFAULTS+['logo'=>'images/sarppakav.png'];
        if (!$this->db->table_exists('temple_settings')) return $defaults;
        $row=$this->db->get_where('temple_settings',['id'=>1])->row();
        return ($row ? json_decode($row->payload,true) : []) + $defaults;
    }
    public function uploadImage($file,$prefix='uploads/logo-'){
        if ($file['error']!==UPLOAD_ERR_OK || $file['size']>2097152 || !is_uploaded_file($file['tmp_name'])) return false;
        $info=@getimagesize($file['tmp_name']);
        if (!$info || !in_array($info[2],[IMAGETYPE_PNG,IMAGETYPE_JPEG,IMAGETYPE_WEBP],true)
            || max($info[0],$info[1])>2048) return false;
        $image=@imagecreatefromstring(file_get_contents($file['tmp_name']));
        if (!$image) return false;
        imagesavealpha($image,true);
        $path=$prefix.bin2hex(random_bytes(16)).'.png';
        return imagepng($image,FCPATH.$path)?$path:false;
    }
    public function save($data){
        if (!$this->db->table_exists('temple_settings') &&
            !$this->db->query('CREATE TABLE IF NOT EXISTS temple_settings (id INT PRIMARY KEY, payload TEXT NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4')) return false;
        unset($this->db->data_cache['table_names']);
        if (!isset($data['logo'])) $data['logo']=$this->values()['logo'];
        return $this->db->replace('temple_settings',['id'=>1,'payload'=>json_encode($data,JSON_THROW_ON_ERROR)]);
    }
}
