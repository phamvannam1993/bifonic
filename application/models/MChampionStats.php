<?php

class MChampionStats extends CI_Model {
    protected $table;

    function __construct() {
        parent::__construct();
        $this->table = "champion_stats";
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
        if(isset($params["region"]))  {
            $this->db->where("region", $params["region"]);
        }
        if(isset($params["tier"]))  {
            $this->db->where("tier", $params["tier"]);
        }
        if(isset($params["champion_id"]))  {
            $this->db->where("champion_id", $params["champion_id"]);
        }
        if(isset($params["role"]))  {
            $this->db->where("role", $params["role"]);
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
}
