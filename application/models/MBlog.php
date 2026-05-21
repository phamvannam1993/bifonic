<?php

class MBlog extends CI_Model {
    protected $table;

    function __construct() {
        parent::__construct();
        $this->table = "blogs";
    }

    public function insert($data = []) {
        $data["created_at"] = date('Y-m-d H:i:s');
        $data["updated_at"] = date('Y-m-d H:i:s');
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    function update($id, $data = []) {
        $data["updated_at"] = date('Y-m-d H:i:s');
        $this->db->where(["id" => $id])->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db->where(["id" => $id])->delete($this->table);
    }

    public function getOneByID($id) {
        $this->db->select('*')->where(["id" => $id]);
        $this->db->from($this->table);
        return $this->db->get()->row();
    }

    public function getOneBy($params = []) {
        $query = $this->db->select('*');
        if(isset($params["id"])) {
            $query = $query->where(["id" => $params["id"]]);
        }
        if(isset($params["name"])) {
            $query = $query->where(["name" => $params["name"]]);
        }
        if(isset($params["club_id"])) {
            $query = $query->where(["club_id" => $params["club_id"]]);
        }
        $query->from($this->table);
        return  $query->get()->row();
    }
    
    public function get($params = []) {
        $this->db->select('*');
        $this->db->from($this->table);
        if(isset($params["limit"]) && isset($params["offset"]))  {
            $this->db->limit($params["limit"], $params["offset"]);
        }
        if(isset($params["search"])) {
            $this->db->like('name', $params["search"]);
        }
        $this->db->order_by('id', 'DESC');
        return $this->db->get()->result_array();
    }

    public function getCount($params = []) {
        $this->db->select('count(*) as total');
        $this->db->from($this->table);
        if(isset($params["search"]) && !empty($params["search"])) {
            $this->db->like('name', $params["search"]);
        }
        return $this->db->get()->result_array()[0]["total"];
    }

    public function count_all()
    {
        return $this->db->count_all($this->table);
    }

    public function attrNames() {
        $attr_names = [
            'general' => 'Chỉ số chung',
            'shortpassing' => 'Chuyền ngắn',
            'shotpower' => 'Lực sút',
            'agility' => 'Khéo léo',
            'ballcontrol' => 'Giữ bóng',
            'crossing' => 'Tạt bóng',
            'sprintspeed' => 'Tốc độ',
            'reactions' => 'Phản ứng',
            'standingtackle' => 'Lấy bóng',
            'marking' => 'Kèm người',
            'dribbling' => 'Rê bóng',
            'vision' => 'Tầm nhìn',
            'curve' => 'Sút xoáy',
            'interceptions' => 'Cắt bóng',
            'finishing' => 'Dứt điểm',
            'longshots' => 'Sút xa',
            'slidingtackle' => 'Xoạc bóng',
            'stamina' => 'Thể lực',
            'aggression' => 'Quyết đoán',
            'strength' => 'Sức mạnh',
            'balance' => 'Thăng bằng',
            'acceleration' => 'Tăng tốc',
            'positioning' => 'Chọn vị trí',
            'headingaccuracy' => 'Đánh đầu',
            'composure' => 'Bình tĩnh',
            'longpassing' => 'Chuyền dài',
            'freekickaccuracy' => 'Đá phạt',
            'jumping' => 'Nhảy',
        ];
        return  $attr_names;
    }
}
