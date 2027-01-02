<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Temple_video_model extends CI_Model {
    const TABLE = 'temple_videos';

    public function defaults() {
        return [
            ['title'=>'Temple video 1','url'=>'https://www.facebook.com/Ananthankavu/videos/2088263391456549/','cover'=>'images/temple0.webp','position'=>10,'visible'=>1],
            ['title'=>'Temple video 2','url'=>'https://www.facebook.com/Ananthankavu/videos/2096664087283146/','cover'=>'images/temple3.webp','position'=>20,'visible'=>1],
            ['title'=>'Temple Facebook page','url'=>'https://www.facebook.com/Ananthankavu/','cover'=>'images/temple1.webp','position'=>1000,'visible'=>1]
        ];
    }

    // Only initialise from the authenticated dashboard. Empty lists stay empty.
    public function install() {
        if ($this->db->table_exists(self::TABLE)) return;
        $this->db->query('CREATE TABLE IF NOT EXISTS temple_videos (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(160) NOT NULL, url VARCHAR(255) CHARACTER SET ascii NOT NULL UNIQUE,
            cover VARCHAR(255) NOT NULL, position INT UNSIGNED NOT NULL,
            visible TINYINT NOT NULL DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
        unset($this->db->data_cache['table_names']);
        $this->db->insert_batch(self::TABLE,$this->defaults());
    }

    public function cards($admin=false) {
        if (!$this->db->table_exists(self::TABLE)) return $this->defaults();
        if (!$admin) $this->db->where('visible',1);
        return $this->db->order_by('position','ASC')->order_by('id','DESC')->get(self::TABLE)->result_array();
    }

    public function saveCard($id,$row) {
        $ok=$id?$this->db->where('id',$id)->update(self::TABLE,$row):$this->db->insert(self::TABLE,$row);
        if($ok && $this->db->affected_rows()>0) admin_event($id?'Edit':'Add','Videos',$id?:$this->db->insert_id(),$row['title']);
        return $ok;
    }

    public static function normalize($link) {
        $parts = parse_url(trim($link));
        if (strtolower($parts['scheme']??'') !== 'https' ||
            !in_array(strtolower($parts['host']??''),['facebook.com','www.facebook.com','m.facebook.com','web.facebook.com'],true)) return null;
        $path = trim($parts['path']??'', '/');
        $base = 'https://www.facebook.com/';
        if (preg_match('~^([A-Za-z0-9.]+)/videos/(?:[^/]+/)?([0-9]+)$~D',$path,$m)) return $base.$m[1].'/videos/'.$m[2].'/';
        if (preg_match('~^reel/([0-9]+)$~D',$path,$m)) return $base.$path.'/';
        if (in_array($path,['watch','video.php'],true)) {
            parse_str($parts['query']??'', $q);
            if (is_string($q['v']??null) && ctype_digit($q['v'])) return $base.'watch/?v='.$q['v'];
        }
        if (strcasecmp($path,'Ananthankavu')===0) return $base.'Ananthankavu/';
        return null;
    }

    public static function videoId($url) {
        return preg_match('~(?:/videos/|/reel/|[?]v=)([0-9]+)/?$~D',$url,$m) ? $m[1] : null;
    }
}

