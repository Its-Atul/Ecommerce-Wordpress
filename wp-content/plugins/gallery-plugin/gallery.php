<?php
/**
 * Plugin Name: gallery plugin
 * Description: Ye mera pehla WordPress plugin hai.
 * Version: 1.0
 * Author: Tumhara Naam
 */
/*

*/
?>
<?php
// Register the [custom_gallery] shortcode
function custom_gallery_shortcode($atts) {
    // Define default attributes
    $atts = shortcode_atts(
        array(
            'category' => '', // Gallery category
            'columns' => 3, // Number of columns
        ),
        $atts,
        'custom_gallery'
    );

    // Query for images based on category
    $args = array(
        'post_type' => 'attachment',
        'posts_per_page' => -1,
        'post_mime_type' => 'image',
        'post_status' => 'inherit',
        'tax_query' => array(
            array(
                'taxonomy' => 'category',
                'field'    => 'slug',
                'terms'    => $atts['category'],
            ),
        ),
    );
    $images = new WP_Query($args);

    // Output gallery HTML
    $output = '<div class="custom-gallery">';
    while ($images->have_posts()) {
        $images->the_post();
        $image_url = wp_get_attachment_url(get_the_ID());
        $output .= '<div class="gallery-item" style="width: ' . (100 / $atts['columns']) . '%;">';
        $output .= '<img src="' . $image_url . '" alt="' . get_the_title() . '">';
        $output .= '</div>';
    }
    wp_reset_postdata();
    $output .= '</div>';

    return $output;
}
add_shortcode('custom_gallery', 'custom_gallery_shortcode');
// Settings page ka content display karne ka function
// Settings page ko display karne ka function
function custom_gallery_settings_page() {
    ?>
    <div class="wrap">
        <h1>Custom Gallery Settings</h1>
        <form method="post" action="options.php">
            <?php
            // Settings fields ko display karna
            settings_fields('custom_gallery_settings_group');
            do_settings_sections('custom-gallery-settings');
            ?>
            <table class="form-table">
                <tr valign="top">
                    <th scope="row">Number of Columns:</th>
                    <td>
                        <input type="number" name="custom_gallery_columns" value="<?php echo esc_attr(get_option('custom_gallery_columns', 3)); ?>" />
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row">Gallery Category:</th>
                    <td>
                        <input type="text" name="custom_gallery_category" value="<?php echo esc_attr(get_option('custom_gallery_category', 'default')); ?>" />
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

echo do_shortcode('[custom_gallery]');

?>