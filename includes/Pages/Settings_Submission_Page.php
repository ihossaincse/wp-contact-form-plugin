<?php 

namespace WPCFP\Pages;

use WPCFP\Pages\Admin_Sub_Page;
use WPCFP\Database\Database;
use WPCFP\Admin_Notices\Admin_Notices;

class Settings_Submission_Page extends Admin_Sub_Page {
    public function get_parent_slug() {
        return 'wpcfp';
    }

    public function get_page_title() {
        return 'Submission';
    }

    public function get_menu_title() {
        return 'Submission';
    }

    public function get_permission() {
        return 'manage_options';
    }

    public function get_slug() {
        return 'wpcfp-submission';
    }

    public function render() {
        $database = new Database();

        $table_name = 'wpcfp_form_submission';
        $results = $database->get( $table_name );
    ?>
        <div class="wrap">
            <h1 class="">Form Submission</h1>

            <table class="wp-list-table widefat fixed striped table-view-list">
                <thead class="">
                    <tr class="">
                        <td class="manage-column">Name</td>
                        <td class="manage-column">Email</td>
                        <td class="manage-column">Message</td>
                        <td class="manage-column">Form ID</td>
                    </tr>
                </thead>
                
                <?php if( $results ) { ?>
                <tbody class="">
                    <?php foreach( $results as $form ) { 
                        $name = $form->name;
                        $email = $form->email;
                        $message = $form->message;
                        $form_id = $form->form_id;
                    ?>
                    <tr class="">
                        <td class="">
                            <?php echo $name; ?>
                        </td>
                        <td class="">
                            <?php echo $email; ?>
                        </td>
                        <td class="">
                            <?php echo $message; ?>
                        </td>
                        <td class="">
                            <?php echo $form_id; ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
                <?php } ?>

            </table>
        </div>
    <?php 
    }
}