<?php 

namespace WPCFP\Pages;

use WPCFP\Pages\Admin_Page;
use WPCFP\Database\Database;
use WPCFP\Shortcodes\Shortcode;

class Settings_Page extends Admin_Page {
    public function get_page_title() {
        return 'Contact Form (WPCFP)';
    }

    public function get_menu_title() {
        return 'Contact Form (WPCFP)';
    }

    public function get_permission() {
        return 'manage_options';
    }

    public function get_slug() {
        return 'wpcfp';
    }

    public function get_shortcode() {
        return array('wpcfp', 'shortcode');
    }

    public function get_shortcode_field() {
        return array(
            'Text_Field' => 'shortcode_field',
            'Email_Field' => 'shortcode_field',
            'Textarea_Field' => 'shortcode_field',
            'Submit_Field' => 'shortcode_field',
        );
    }

    public function shortcode( $atts ) {
        
        $shortcode = new Shortcode();

        $result = $shortcode->get_shortcode( $atts );

        return $result;
    }

    public function shortcode_field( $atts, $content="", $shortcode_tag="" ) {
        
        $field_name = $atts[0] ?? $shortcode_tag;

        ob_start();

        $class = 'WPCFP\Shortcodes\Fields\\' . $shortcode_tag;

        $field = new $class();
        $field->get_field( $field_name );

        return ob_get_clean();
    }

    public function render() {
        $database = new Database();

        $table_name = 'wpcfp_form';
        $results = $database->get( $table_name );
    ?>
        <div class="wrap">
            <h1 class="">Contact Forms</h1>

            <table class="wp-list-table widefat fixed striped table-view-list">
                <thead class="">
                    <tr class="">
                        <td class="manage-column">ID</td>
                        <td class="manage-column">Title</td>
                        <td class="manage-column">Shortcode</td>
                    </tr>
                </thead>
                
                <?php if( $results ) { ?>
                <tbody class="">
                    <?php foreach( $results as $form ) { 
                        $id = $form->id;
                        $title = $form->title;
                        $get_shortcode = $this->get_shortcode();

                        $shortcode = '[' . $get_shortcode[0] . ' id="' . $id . '" title="' . $title . '"]';
                    ?>
                    <tr class="">
                        <td class="">
                            <?php echo $id; ?>
                        </td>
                        <td class="">
                            <a href="<?php echo admin_url( 'admin.php?page=wpcfp-new' ) . '&form_id=' . $id . '&action=edit'; ?>">
                                <?php echo $title; ?>
                            </a>
                        </td>
                        <td class="">
                            <?php echo $shortcode; ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
                <?php } ?>

            </table>
        </div>
    <?php 
    }

    public function get_icon() {
        return 'dashicons-email-alt';
    }

    public function get_enqueue_scripts() {
        return array(
            'wp_enqueue_scripts'    => 'wp_enqueue_scripts'
        );
    }

    public function get_public_scripts() {
        return array(
            'css' => array('style'),
            'js' => array('script')
        );
    }

    public function wp_enqueue_scripts() {
        foreach( $this->get_public_scripts() as $type => $scripts ) {
            if( $type == 'css' ) {
                foreach( $scripts as $name ) {
                    wp_enqueue_style(
                        WPCFP_PLUGIN_PREFIX . '_' . $name,
                        WPCFP_PLUGIN_PUBLIC_CSS_URL . '/' . $name . '.css',
                        array(),
                        WPCFP_PLUGIN_VERSION
                    );
                }
            }

            if( $type == 'js' ) {
                foreach( $scripts as $name ) {
                    wp_enqueue_script(
                        WPCFP_PLUGIN_PREFIX . '_' . $name,
                        WPCFP_PLUGIN_PUBLIC_JS_URL . '/' . $name . '.js',
                        array( 'jquery' ),
                        WPCFP_PLUGIN_VERSION,
                        true
                    );

                    wp_localize_script( 
                        WPCFP_PLUGIN_PREFIX . '_' . $name,
                        WPCFP_PLUGIN_PREFIX . '_' . $name . '_object', 
                        array(
                            'ajaxurl' => admin_url( 'admin-ajax.php' ),
                        ) 
                    );
                }
            }
        }
    }

    public function get_ajax() {
        return array(
            'wp_ajax_wpcfp_form_submit'    => 'wpcfp_ajax_form_submit',
            'wp_ajax_nopriv_my_custom_action'    => 'wpcfp_ajax_form_submit'
        );
    }

    public function wpcfp_ajax_form_submit() {

        $table_fields = array();

        foreach( $_POST['form'] as $entry ) {

            if( $entry['name'] == 'name' ) {

                $table_fields['name'] = $entry['value'];

            } else if( $entry['name'] == 'email' ) {

                $table_fields['email'] = $entry['value'];

            } else if( $entry['name'] == 'message' ) {

                $table_fields['message'] = $entry['value'];

            } else if( $entry['name'] == 'form_id' ) {

                $table_fields['form_id'] = $entry['value'];

            } 
        }

        $database = new Database();
        $table_name = 'wpcfp_form_submission';
        
        $output = $database->insert( $table_name, $table_fields );

        wp_send_json_success( $output );

        wp_die();
    }
}