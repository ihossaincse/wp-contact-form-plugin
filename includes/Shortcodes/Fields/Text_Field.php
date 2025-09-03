<?php 

namespace WPCFP\Shortcodes\Fields;

class Text_Field {
    public function get_field( $field_name ) {
    ?>
        <input type="text" class="field_default" name="<?php echo $field_name; ?>" required>
    <?php 
    }
}