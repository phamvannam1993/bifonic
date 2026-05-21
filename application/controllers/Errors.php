<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Errors extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->helper('url');
        $this->load->database();
    }

    public function page_missing()
    {
        // Set status header
        set_status_header(404);

        // Load view 404
        return $this->load->view('errors/html/error_404');
    }
}