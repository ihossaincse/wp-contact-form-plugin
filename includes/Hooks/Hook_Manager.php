<?php 

namespace WPCFP\Hooks;

class Hook_Manager {
    public function register( $object ) {
        if( method_exists( $object, 'get_actions' ) ) {
            foreach( $object->get_actions() as $action => $callback ) {
                add_action( $action, array($object, $callback) );
            }
        }   

        if( method_exists( $object, 'get_activation_hooks' ) ) {
            foreach( $object->get_activation_hooks() as $callback ) {
                register_activation_hook( WPCFP_PLUGIN_FILE_PATH, array($object, $callback) );
            }
        } 

        if( method_exists( $object, 'get_shortcode' ) ) {
            $get_shortcode = $object->get_shortcode();
            add_shortcode( $get_shortcode[0], array( $object, $get_shortcode[1] ) );
        } 

        if( method_exists( $object, 'get_shortcode_field' ) ) {
            foreach( $object->get_shortcode_field() as $field => $callback ) {
                add_shortcode( $field, array( $object, $callback ) );
            }
        } 

        if( method_exists( $object, 'get_enqueue_scripts' ) ) {
            foreach( $object->get_enqueue_scripts() as $action => $callback ) {
                add_action( $action, array($object, $callback) );
            }
        } 

        if( method_exists( $object, 'get_ajax' ) ) {
            foreach( $object->get_ajax() as $action => $callback ) {
                add_action( $action, array($object, $callback) );
            }
        } 
    }
}