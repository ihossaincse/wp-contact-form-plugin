<?php 

namespace WPCFP\Pages;

use WPCFP\Pages\Admin_Sub_Page;
use WPCFP\Database\Database;
use WPCFP\Admin_Notices\Admin_Notices;

class Settings_New_Page extends Admin_Sub_Page {
    public function get_parent_slug() {
        return 'wpcfp';
    }

    public function get_page_title() {
        return 'Add Contact Form';
    }

    public function get_menu_title() {
        return 'Add Contact Form';
    }

    public function get_permission() {
        return 'manage_options';
    }

    public function get_slug() {
        return 'wpcfp-new';
    }

    public function render() {
        $results['title'] = "";
        $results['content'] = "";

        if( isset( $_POST['wpcfp_form_submit'] ) ) {
            if( isset( $_POST['wpcfp_nonce_field'] ) && wp_verify_nonce( $_POST['wpcfp_nonce_field'], 'wpcfp_nonce_action' ) ) {

                $wpcfp_form_title = sanitize_text_field( $_POST['wpcfp_form_title'] ) ?? Database::WPCFL_DB_FIELD_TEXT_DEFAULT;
                $wpcfp_form_content = wp_kses_post( $_POST['wpcfp_form_content'] ) ?? Database::WPCFL_DB_FIELD_TEXT_DEFAULT;

                $database = new Database();
                $table_name = 'wpcfp_form';
                $table_fields = array(
                    'title' => $wpcfp_form_title,
                    'content' => $wpcfp_form_content
                );

                if( isset($_POST['form_id']) && isset($_POST['action']) ) {
                    if( $_POST['action'] == 'edit' ) {

                        $fields_where['id'] = $_POST['form_id'];

                        $output = $database->update( $table_name, $table_fields, $fields_where );

                    }
                } else {

                    $output = $database->insert( $table_name, $table_fields );

                }

                $notice = new Admin_Notices();
                $notice->admin_notices( $output );
                
            } else {
                die( "Nonce not verified!" );
            }
        }

        if( isset($_GET['form_id']) && isset($_GET['action']) ) {
            if( $_GET['action'] == 'edit' ) {
                
                $database = new Database();

                $table_name = 'wpcfp_form';
                $where = array(
                    'id' => $_GET['form_id']
                );

                $results_data = $database->get( $table_name, $where );

                foreach( $results_data as $key => $value ) {
                    $results['title'] = $value->title;
                    $results['content'] = wp_unslash($value->content);
                }
            }
        }
    ?>
        <div class="wrap">
            <h1 class="">Add Contact Form</h1>

            <form action="<?php echo admin_url('admin.php?page=wpcfp-new'); ?>" class="" method="post">

                <?php wp_nonce_field( 'wpcfp_nonce_action', 'wpcfp_nonce_field' ); ?>

                <?php if( isset( $_GET['form_id'] )) { ?>
                <input type="hidden" class="" name="form_id" value="<?php echo $_GET['form_id']; ?>">
                <?php } ?>

                <?php if( isset( $_GET['action'] )) { ?>
                <input type="hidden" class="" name="action" value="<?php echo $_GET['action']; ?>">
                <?php } ?>

                <p class="">
                    <strong class="">Fields:</strong>

                    [Text_Field name]
                    [Email_Field email]
                    [Textarea_Field message]
                    [Submit_Field "Submit"]
                </p>

                <p class="">
                    <input 
                        type="text" 
                        name="wpcfp_form_title" 
                        class="large-text" 
                        placeholder="Enter title here" 
                        required
                        value="<?php echo $results['title']; ?>"
                    >
                </p>
                
                <p class="">
                    <textarea 
                        name="wpcfp_form_content" 
                        class="large-text" 
                        rows="20" 
                        placeholder="Add form content" 
                        required><?php echo $results['content']; ?></textarea>
                </p>

                <p class="">
                    <button name="wpcfp_form_submit" class="button-primary" type="submit" value="1">Save</button>
                </p>
            </form>
        </div>
    <?php 
    }
}