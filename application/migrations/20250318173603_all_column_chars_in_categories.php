<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_All_column_chars_in_categories extends CI_Migration {
    public function up(){
        $this->load->dbforge();

        $fields = [
            'chars' => array(
                'type' => 'TEXT',
                'null' => TRUE, // Cho phép NULL
            ),
        ];

        $this->dbforge->add_column('categories', $fields);
    }

    public function down(){
        
    }
}