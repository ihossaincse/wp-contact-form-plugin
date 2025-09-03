<?php 
/*
 * Plugin Name:       WP Contact Form Plugin
 * Plugin URI:        https://github.com/ihossaincse
 * Description:       Contact Form WP plugin.
 * Version:           1.0.0
 * Author:            Md. Iqbal Hossain
 * Author URI:        https://github.com/ihossaincse
 * Text Domain:       wpcfp
 */

namespace WPCFP;

use WPCFP\Autoloader\Autoloader;
use WPCFP\Hooks\Hook_Manager;
use WPCFP\Pages\Settings_Page;
use WPCFP\Pages\Settings_New_Page;
use WPCFP\Pages\Settings_Submission_Page;

class WP_Contact_Form_Plugin {
    private static $instance;

    private function __construct() {
        $this->define_constants();
        $this->load_classes();

        $this->load_init();
    }

    public static function get_instance() {
        if( ! self::$instance ) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    private function define_constants() {
        define( 'WPCFP_PLUGIN_PREFIX', 'wpcfp' );
        define( 'WPCFP_PLUGIN_VERSION', '1.0.0' );

        define( 'WPCFP_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
        define( 'WPCFP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

        define( 'WPCFP_PLUGIN_FILE_PATH', WPCFP_PLUGIN_PATH . 'wp-contact-form-plugin.php' );

        define( 'WPCFP_PLUGIN_PUBLIC_URL', WPCFP_PLUGIN_URL . 'includes/public' );
        define( 'WPCFP_PLUGIN_PUBLIC_CSS_URL', WPCFP_PLUGIN_PUBLIC_URL . '/css' );
        define( 'WPCFP_PLUGIN_PUBLIC_JS_URL', WPCFP_PLUGIN_PUBLIC_URL . '/js' );
    }

    private function load_classes() {
        require_once WPCFP_PLUGIN_PATH . 'includes/Autoloader/Autoloader.php';

        $autoloader = new Autoloader();
        $autoloader->register();
    }

    public function load_init() {
        $hook_manager = new Hook_Manager();

        $settings_page = new Settings_Page();
        $hook_manager->register( $settings_page );

        $settings_new_page = new Settings_New_Page();
        $hook_manager->register( $settings_new_page );

        $settings_submission_page = new Settings_Submission_Page();
        $hook_manager->register( $settings_submission_page );
    }
}

WP_Contact_Form_Plugin::get_instance();