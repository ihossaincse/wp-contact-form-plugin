<?php 

namespace WPCFP\Pages;

use WPCFP\Database\Database;

abstract class Admin_Page {
    public function get_actions() {
        return array(
            'admin_menu'    => 'admin_menu'
        );
    }

    public function get_activation_hooks() {
        return array(
            'register_activation_hook'
        );
    }

    public function admin_menu() {
        add_menu_page(
            $this->get_page_title(),
            $this->get_menu_title(),
            $this->get_permission(),
            $this->get_slug(),
            array($this, 'render'),
            $this->get_icon(),
        );
    }

    abstract public function get_page_title();
    abstract public function get_menu_title();
    abstract public function get_permission();
    abstract public function get_slug();
    abstract public function render();

    public function get_icon() {
        return 'dashicons-menu';
    }

    public function register_activation_hook() {
        $database = new Database();

        $table_name = 'wpcfp_form';
        $table_fields = array(
            'title' => Database::WPCFL_DB_FIELD_TEXT,
            'content' => Database::WPCFL_DB_FIELD_LONGTEXT
        );
        $database->create( $table_name, $table_fields );

        $table_name = 'wpcfp_form_submission';
        $table_fields = array(
            'name' => Database::WPCFL_DB_FIELD_TEXT,
            'email' => Database::WPCFL_DB_FIELD_TEXT,
            'message' => Database::WPCFL_DB_FIELD_LONGTEXT,
            'form_id' => Database::WPCFL_DB_FIELD_TEXT
        );
        $database->create( $table_name, $table_fields );
    }
}