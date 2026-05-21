<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_char_top_table extends CI_Migration {
    public function up(){
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'INT',
                'constraint' => 5,
                'unsigned' => TRUE,
                'auto_increment' => TRUE
            ),
            'created_at' => array(
                'type'      => 'timestamp',
                'null' => TRUE,
            ),
            'title' => array(
                'type' => 'text',
                'constraint' => '100',
                'null' => TRUE,
            ),
            'name' => array(
                'type' => 'text',
                'constraint' => '100',
                'null' => TRUE,
            ),
            'link_redirect' => array(
                'type' => 'text',
                'constraint' => '100',
                'null' => TRUE,
            ),
            'number_like' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'number_dislike' => array(
                'type' => 'INT',
                'null' => TRUE,
            ),
            'number_view' => array(
                'type' => 'text',
                'constraint' => '100',
                'null' => TRUE,
            ),
            'updated_at' => array(
                'type'      => 'timestamp',
                'null' => TRUE,
            ),
        ));
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->create_table('char_top', TRUE);
    }

    public function down(){
        
    }
}