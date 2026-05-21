<?php

defined('BASEPATH') or exit('No direct script access allowed');
class User extends CI_Controller
{
    /**
     * Index Page for this controller.
     *
     * Maps to the following URL
     * 		http://example.com/index.php/welcome
     *	- or -
     * 		http://example.com/index.php/welcome/index
     *	- or -
     * Since this controller is set as the default controller in
     * config/routes.php, it's displayed at http://example.com/
     *
     * So any other public methods not prefixed with an underscore will
     * map to /index.php/welcome/<method_name>
     * @see https://codeigniter.com/userguide3/general/urls.html
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'func_helper']);
        $this->load->library(['pagination311', 'session']);
        $this->load->model([]);
        $this->load->model(['MChampion', 'Madmin', 'MChampionStats']);
        $this->load->vars(['patch' => $this->MChampion->getVersion()]);
        
    }
    public function profile($server, $name, $tag)
    {
        $server = rawurldecode($server);
        $name   = rawurldecode($name);
        $tag    = rawurldecode($tag);
        
        $data['meta_title'] = $this->input->get('name') . ' - Global of Legends';
        $data['time'] = time();
        $data['meta_img']= 'images/main.jpg';
        $data['server'] = $server;
        $data['name'] = $name;
        $data['tag'] = $tag;
        return $this->load->view('front-end/user/index',$data);
    }
    
    public function index() {
        $data['title'] = "Danh Sách Thành Viên";
        $list = $this->MUser->get([]);
        for($i = 0; $i < count($list); $i++) {
            $totalDay = $this->MUserGift->getTotalDay($list[$i]["id"]);
            $list[$i]["total_day"] = $totalDay;
        }
        $data['list'] = $list;
        $data['content'] = '/admin/user/index';
        $this->load->view('admin/index', $data);
    }
}