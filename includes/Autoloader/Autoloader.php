<?php 

namespace WPCFP\Autoloader;

class Autoloader {
    public function register() {
        spl_autoload_register(function( $class_name ) {
            $class_name = str_replace( 'WPCFP', 'includes', $class_name );

            $file_name = WPCFP_PLUGIN_PATH . $class_name . '.php';

            if( file_exists($file_name) ) {
                require_once $file_name;
            }
        });
    }    
}