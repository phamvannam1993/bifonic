<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class Database extends CI_Controller
{
    public function __construct() {
        parent::__construct();
        $this->load->model('MCategory');
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
    }

    public function exportDB() {
        $this->load->dbutil();
        $this->load->dbutil();
        $this->load->helper('file');
        $this->load->helper('download');
        $db_format=array('format'=>'zip','filename'=>'honkailab.sql');
        $backup=& $this->dbutil->backup($db_format);
        $dbname='backup-on-'.date('Y-m-d').'.zip';
        $save='assets/db/'.$dbname;
        write_file($save,$backup);
        force_download($dbname,$backup);    
    }
}
