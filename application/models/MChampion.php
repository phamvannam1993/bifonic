<?php

class MChampion extends CI_Model {
    protected $table;

    function __construct() {
        parent::__construct();
        $this->table = "champions";
    }

    public function search_champions($keyword)
    {
        $this->db->select('id, name, image_url, icon_url, slug, champion_id');
        $this->db->from($this->table);

        $this->db->group_start();
        $this->db->like('name', $keyword);
        $this->db->or_like('slug', $keyword);
        $this->db->group_end();

        $this->db->order_by('name', 'ASC');
        $this->db->limit(100);

        return $this->db->get()->result_array();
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
        $this->db->select('*');
        if(isset($params["slug"]))  {
            $this->db->where("slug", $params["slug"]);
        }
        if(isset($params["name"]))  {
            $this->db->where("name", $params["name"]);
        }
        $this->db->from($this->table);
        return $this->db->get()->row();
    }
    
    public function listColor() {
        return [
            "secondary" => 'Màu Xám',
            'danger' => 'Màu Đỏ',
            'warning' => 'Màu Vàng',
            'primary' => 'Màu Xanh Dương',
            'success' => 'Màu Xanh Lá Cây',
            'dark' => 'Màu Đen',
        ];
    }

    public function get($params = []) {
        $this->db->select('*');
        $this->db->from($this->table);
        if(isset($params["limit"]) && isset($params["start"]))  {
            $this->db->limit($params["limit"], $params["start"]);
        }
        $this->db->order_by('id', 'ASC');
        return $this->db->get()->result_array();
    }
    public function get2($params = []) {
        $this->db->select('*');
        $this->db->from($this->table);
         $this->db->where($params);
        
        $this->db->order_by('id', 'ASC');
        return $this->db->get()->result_array();
    }

    public function getVersion() {
        return [
            'patch' => '16.9',
            'split' => 'mùa 16 kỳ 9',
        ];
    }
}
