<?php 

namespace WPCFP\Shortcodes\Fields;

class Submit_Field {
    public function get_field( $field_name ) {
    ?>
        <button class="field_default field_submit" type="submit" name="<?php echo $field_name; ?>"><?php echo $field_name; ?></button>
    <?php 
    }
}