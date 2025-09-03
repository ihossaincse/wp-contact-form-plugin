<?php 

namespace WPCFP\Pages;

abstract class Admin_Sub_Page extends Admin_Page {
    public function admin_menu() {
        add_submenu_page(
            $this->get_parent_slug(),
            $this->get_page_title(),
            $this->get_menu_title(),
            $this->get_permission(),
            $this->get_slug(),
            array($this, 'render'),
        );
    }

    abstract public function get_parent_slug();
}