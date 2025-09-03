jQuery(document).ready(function() {
    jQuery( document ).on( 'submit', '.wpcfp_form form', function( event ) {
        event.preventDefault();

        var currentThis = jQuery(this);

        var formData = jQuery(this).serializeArray();

        jQuery.ajax({
            url: wpcfp_script_object.ajaxurl,
            type: 'POST',
            data: {
                action: 'wpcfp_form_submit',
                form: formData,
            },
            cache: false,
            success: function(response) { 
                if( response.success ) {
                    jQuery(currentThis).find('.form_message').html(response.data);
                    jQuery(currentThis).find('.form_message').addClass('active');   
                    
                    setTimeout(function() {
                        jQuery(currentThis).find('.form_message').html("");
                        jQuery(currentThis).find('.form_message').removeClass('active');   
                    }, 2000);
                }
            },
            error: function(error) {
                jQuery('.wpcfp_form .form_message').html(error);
            },
        });

    });
});