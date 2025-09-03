<?php 

namespace WPCFP\Admin_Notices;

class Admin_Notices {
    public function admin_notices( $notice ) {
    ?>
        <div class="notice notice-success">
            <p><?php echo $notice; ?></p>
        </div>
    <?php }
}