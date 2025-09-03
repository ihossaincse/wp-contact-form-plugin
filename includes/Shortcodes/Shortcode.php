<?php 

namespace WPCFP\Shortcodes;

use WPCFP\Database\Database;

class Shortcode {
    public function get_shortcode( $atts ) {

        $atts = shortcode_atts(array(
            'id' => 0,
            'title' => 'default title'
        ), $atts);

        $results = array();

        if( ! $atts['id'] ) {
            $results = "Form ID not available!";

            return $results;
        }

        $database = new Database();

        $table_name = 'wpcfp_form';
        $where = array(
            'id' => $atts['id']
        );

        $results_data = $database->get( $table_name, $where );

        foreach( $results_data as $key => $value ) {
            $results['title'] = $value->title;
            $results['content'] = wp_unslash( $value->content );
        }

        if( ! $results['title'] ) {
            $results['title'] = $atts['title'];
        }

        $page_url = get_the_permalink();

        ob_start(); ?>

        <div class="wpcfp_form">

            <h2 class=""><?php echo $results['title']; ?></h2>

            <form action="<?php echo $page_url; ?>" class="" method="post" id="form_id">

                <input type="hidden" class="" name="form_id" value="<?php echo $atts['id']; ?>">

                <?php echo do_shortcode( $results['content'] ); ?>

                <div class="form_message"></div>

            </form>

        </div>

        <?php 
        
        return ob_get_clean();
    }
}