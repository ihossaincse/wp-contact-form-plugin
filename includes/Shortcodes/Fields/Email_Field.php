<?php 

namespace WPCFP\Shortcodes\Fields;

class Email_Field {
    public function get_field( $field_name ) {
    ?>
        <input type="email" class="field_default" name="<?php echo $field_name; ?>" required>
    <?php 
    }
}