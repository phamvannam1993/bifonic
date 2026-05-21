<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_order_in_categories_table extends CI_Migration {
    public function up(){
        $this->load->dbforge();

        $fields = [
            'order' => array(
                'type' => 'INT',
                'constraint' => '100',
                'null' => TRUE, // Cho phép NULL
            ),
        ];

        $this->dbforge->add_column('categories', $fields);
    }

    public function down(){
        
    }
}