<?php 

namespace WPCFP\Shortcodes\Fields;

class Textarea_Field {
    public function get_field( $field_name ) {
    ?>
        <textarea name="<?php echo $field_name; ?>" class="field_default" required></textarea>
    <?php 
    }
}