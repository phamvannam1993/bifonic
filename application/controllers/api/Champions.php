<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Champions extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('MChampion');
    }

    public function search()
    {
        $keyword = $this->input->get('q', true);
        $keyword = trim($keyword);

        if (mb_strlen($keyword) < 1) {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status' => true,
                    'total' => 0,
                    'data' => []
                ]));
        }

        $champions = $this->MChampion->search_champions($keyword);
        for($i = 0; $i < count($champions); $i++) {
            $fileName = str_replace([' ', "'", '.'], '', $champions[$i]['name']);
            $champions[$i]['icon_url'] = '/assets/images/champions/' .  $fileName . '_0.jpg';
        }

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status' => true,
                'total' => count($champions),
                'data' => $champions
            ]));
    }
}