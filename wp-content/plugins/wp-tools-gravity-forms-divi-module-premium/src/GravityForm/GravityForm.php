<?php
namespace WPT\DiviGravity\GravityForm;

/**
 * GravityForm.
 */
class GravityForm
{
    protected $container;

    protected $form_id_prefix = 'gf';

    /**
     * Constructor.
     */
    public function __construct( $container )
    {
        $this->container = $container;
    }

    /**
     * Options for divi select field
     */
    public function get_active_form_options()
    {
        $options = [$this->form_id_prefix . '-0' => '- Select Gravity Form -'];

        if ( class_exists( '\\GFAPI' ) ) {
            $forms = \GFAPI::get_forms();
            foreach ( array_reverse( $forms ) as $form ) {
                $options[sprintf( '%s-%s', $this->form_id_prefix, $form['id'] )] = $form['title'];
            }
        }
        return $options;
    }

    /**
     *
     */
    public function get_unprefixed_gravityform_id( $unprocessed_id )
    {
        return str_replace( $this->form_id_prefix . '-', '', $unprocessed_id );
    }

    public function gform_next_button__premium_only(
        $button,
        $form
    ) {

        return str_replace( "class='gform_next_button", "class='gform_next_button et_pb_button", $button );
    }

    public function gform_previous_button__premium_only(
        $button,
        $form
    ) {
        return str_replace( "class='gform_previous_button", "class='gform_previous_button et_pb_button", $button );
    }

    /**
     * save and continue button *
     */
    public function gform_savecontinue_link__premium_only(
        $button,
        $form
    ) {
        $button = str_replace( '<svg ', '<svg viewBox="0 0 16 16" ', $button );
        return str_replace( "class='gform_save_link", "class='gform_save_link et_pb_button", $button );
    }

    /**
     * Submit button hook
     */
    public function gform_submit_button__premium_only(
        $button,
        $form
    ) {
        $button = str_replace( 'gform_button button', 'gform_button button et_pb_button', $button );

        return str_replace( 'gform-button ', 'gform-button et_pb_button ', $button );

    }
}
