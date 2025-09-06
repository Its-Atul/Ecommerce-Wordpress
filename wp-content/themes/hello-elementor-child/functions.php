<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

// BEGIN ENQUEUE PARENT ACTION
// AUTO GENERATED - Do not modify or remove comment markers above or below:

if ( !function_exists( 'chld_thm_cfg_locale_css' ) ):
    function chld_thm_cfg_locale_css( $uri ){
        if ( empty( $uri ) && is_rtl() && file_exists( get_template_directory() . '/rtl.css' ) )
            $uri = get_template_directory_uri() . '/rtl.css';
        return $uri;
    }
endif;
add_filter( 'locale_stylesheet_uri', 'chld_thm_cfg_locale_css' );
         
if ( !function_exists( 'child_theme_configurator_css' ) ):
    function child_theme_configurator_css() {
        wp_enqueue_style( 'chld_thm_cfg_child', trailingslashit( get_stylesheet_directory_uri() ) . 'style.css', array( 'magnific-popup','hello-elementor','hello-elementor','hello-elementor-theme-style','hello-elementor-header-footer' ) );
    }
endif;
add_action( 'wp_enqueue_scripts', 'child_theme_configurator_css', 20 );

// END ENQUEUE PARENT ACTION


add_filter('woocommerce_loop_add_to_cart_link', 'replace_add_to_cart_button', 10, 2);

function replace_add_to_cart_button($button, $product) {
    if ($product->is_type('simple') || $product->is_type('variable')) {
        if (is_front_page()) {
        $url = get_permalink($product->get_id()); // Get the product details page URL
        $button = '<a href="' . esc_url($url) . '" class="button view-all">VIEW </a>';
    } else {
        // Default behavior for other pages
        $url = get_permalink($product->get_id());
        $button = '<a href="' . esc_url($url) . '" class="button read-more ">View Product</a>';
    }
    }
    return $button;
}

//add_filter('woocommerce_product_single_add_to_cart_text', 'custom_add_to_cart_button_text');
add_filter('woocommerce_product_single_add_to_cart_text', 'custom_single_add_to_cart_button');

//function custom_add_to_cart_button_text($atts) {
////    return 'Add to Cart';
//    return 'Request a Quote'; // Replace with your desired button text
//}

function custom_single_add_to_cart_button() {
    $quote_url = home_url('/contact'); // Your custom quote URL
    $button_text = 'Request a Quote';
    echo '<a href="' . esc_url($quote_url) . '" class="button request-quote-button">' . esc_html($button_text) . '</a>';
}


//----

// Display VAT notice on product and archive pages
function add_vat_notice_under_price( $price, $product ) {
    if ( ! is_admin() ) { // Ensure this runs only on the frontend
        $vat_notice = '<p style="display:none;font-size: 16px; color: #26272B; padding-top:4px; font-weight: 700; letter-spacing: -1px; font-family: Space Grotesk;">Price excludes 20% VAT</p>';
        return $price . $vat_notice;
    }
    return $price;
}

// Apply the notice on product pages and archive pages
add_filter( 'woocommerce_get_price_html', 'add_vat_notice_under_price', 10, 2 );




//print attribute on product 

// Add custom product attributes to the product loop
add_action('woocommerce_after_shop_loop_item_title', 'display_product_attributes_in_loop', 15);

function display_product_attributes_in_loop() {
    global $product;

    // Get the attributes to display
    $weight = $product->get_attribute('weight-kg'); // Weight
    $brush_width = $product->get_attribute('brush-width-mm'); // Custom attribute
    $capacity = $product->get_attribute('clean-water-tank-capacity-l'); // Custom attribute

    // Check if attributes exist and display them
    if (!empty($weight) || !empty($brush_width) || !empty($capacity)) {
        echo '<div class="custom-attributes-flex">';
        
        if (!empty($weight)) {
            echo '<div class="attribute-item"><strong>Weight:</strong> ' . esc_html($weight) . ' kg</div>';
        }

        if (!empty($capacity)) {
            echo '<div class="attribute-item"><strong>Capacity:</strong> ' . esc_html($capacity) . ' L</div>';
        }

        if (!empty($brush_width)) {
            echo '<div class="attribute-item"><strong>Brush Width:</strong> ' . esc_html($brush_width) . ' mm</div>';
        }

        echo '</div>';
    }
}

// Add product attributes after the price on the single product page
add_filter('woocommerce_get_price_html', 'add_attributes_after_price', 10, 2);
function add_attributes_after_price($price, $product) {
    // Check if we're on a single product page
    if (is_product()) {
        // Get the product attributes
        $weight = $product->get_attribute('weight-kg'); // Weight
        $brush_width = $product->get_attribute('brush-width-mm'); // Brush Width
        $capacity = $product->get_attribute('clean-water-tank-capacity-l'); // Capacity

        // Format the custom text with attributes
        $custom_text = '<div class="product-attributes" style="margin-top: 25px;">';

        if ($weight) {
            $custom_text .= '<div class="custom-product"><strong>Weight:</strong> ' . esc_html($weight) . ' kg</div>';
        }

        if ($capacity) {
            $custom_text .= '<div class="custom-product"><strong>Capacity:</strong> ' . esc_html($capacity) . ' L</div>';
        }

        if ($brush_width) {
            $custom_text .= '<div class="custom-product"><strong>Brush Width:</strong> ' . esc_html($brush_width) . ' mm</div>';
        }

        $custom_text .= '</div>';

        // Append the attributes to the price
        $price .= $custom_text;
    }

    return $price;
}


// Add "Menu Order" column to WooCommerce product list
function add_menu_order_column($columns) {
    $columns['menu_order'] = 'Menu Sort Order';
    return $columns;
}
add_filter('manage_edit-product_columns', 'add_menu_order_column');

// Show "Menu Order" values in the column
function show_menu_order_column($column, $post_id) {
    if ($column == 'menu_order') {
        echo get_post_field('menu_order', $post_id);
    }
}
add_action('manage_product_posts_custom_column', 'show_menu_order_column', 10, 2);
function custom_admin_css() {
    echo '<style>
        /* Style the "Menu Order" column */
         .column-menu_order {
            width: 6%; /* Adjust column width */
            }
          
    </style>';
}
add_action('admin_head', 'custom_admin_css');

// Make the "Menu Order" column sortable
function make_menu_order_column_sortable($columns) {
    $columns['menu_order'] = 'menu_order'; // Make 'menu_order' sortable
    return $columns;
}
add_filter('manage_edit-product_sortable_columns', 'make_menu_order_column_sortable');
// Modify the product query to support sorting by menu_order
function sort_menu_order_column($query) {
    // Check if we're on the correct page and sorting by 'menu_order'
    if (!is_admin() || !$query->is_main_query()) {
        return;
    }

    // Get the current orderby and order parameters
    $orderby = isset($_GET['orderby']) ? $_GET['orderby'] : '';
    $order = isset($_GET['order']) ? $_GET['order'] : '';

    // If the sort is by 'menu_order', modify the query to sort products by 'menu_order'
    if ($orderby === 'menu_order') {
        // Add custom sorting to the query
        $query->set('orderby', 'menu_order');
        $query->set('order', $order);
    }
}
add_action('pre_get_posts', 'sort_menu_order_column');





add_filter( 'gform_countries', 'filter_countries_to_uk' );
function filter_countries_to_uk( $countries ) {
    return array( 'United Kingdom' => 'United Kingdom' );
}


//cart coupon text
function customize_coupon_texts( $translated_text, $text, $domain ) {
    if ( 'woocommerce' === $domain ) {
        if ( $text === 'Apply coupon' ) {
            $translated_text = __( 'Apply Ref', 'woocommerce' );
        } elseif ( $text === 'Coupon code' ) {
            $translated_text = __( 'Quote Ref', 'woocommerce' );
        }
    }
    return $translated_text;
}
add_filter( 'gettext', 'customize_coupon_texts', 10, 3 );


function filter_wcpscwc_pdt_slider_query( $query_args, $atts ) {
    // Check if specific product IDs are provided in the shortcode
    if ( isset( $atts['ids'] ) && !empty( $atts['ids'] ) ) {
        $product_ids = explode( ',', $atts['ids'] ); // Convert IDs string into an array
        $query_args['post__in'] = array_map( 'intval', $product_ids ); // Ensure IDs are integers
    }
    return $query_args;
}
add_filter( 'wcpscwc_product_slider_query_args', 'filter_wcpscwc_pdt_slider_query', 10, 2 );



function custom_related_products( $related_posts, $product_id ) {
    // Check if the current product is the one we want to modify
    if ( $product_id == 6107 ) {
        // Define the related products
        $related_posts = array(5341, 5344, 9120, 5342, 5339, 5613);
    }

    return $related_posts;
}
add_filter( 'woocommerce_related_products', 'custom_related_products', 10, 2 );


function override_wcpscwc_product_slider() {
    // Remove the existing shortcode
    remove_shortcode('wcpscwc_pdt_slider');

    // Add the new customized shortcode function
    add_shortcode('wcpscwc_pdt_slider', 'custom_wcpscwc_product_slider');
}
add_action('init', 'override_wcpscwc_product_slider');
/**
 * shortcode [wcpscwc_pdt_slider]
 *
 * @package Product Slider and Carousel with Category for WooCommerce
 * @since 2.5
 */

// if ( ! defined( 'ABSPATH' ) ) {
// 	exit; // Exit if accessed directly
// }

/**
 * Action for shortcode
 *
 * @since 2.5
 */
function custom_wcpscwc_product_slider( $atts, $content = null ) {

	global $woocommerce_loop;

	// SiteOrigin Page Builder Gutenberg Block Tweak - Do not Display Preview
	if( isset( $_POST['action'] ) && ($_POST['action'] == 'so_panels_layout_block_preview' || $_POST['action'] == 'so_panels_builder_content_json') ) {
		return '[products_slider]';
	}

	// Divi Frontend Builder - Do not Display Preview
	if( function_exists( 'et_core_is_fb_enabled' ) && isset( $_POST['is_fb_preview'] ) && isset( $_POST['shortcode'] ) ) {
		return '<div class="wcpscwc-builder-shrt-prev">
					<div class="wcpscwc-builder-shrt-title"><span>'.esc_html__('Product Grid View - Shortcode', 'woo-product-slider-and-carousel-with-category').'</span></div>
					products_slider
				</div>';
	}

	// Fusion Builder Live Editor - Do not Display Preview
	if( class_exists( 'FusionBuilder' ) && (( isset( $_GET['builder'] ) && $_GET['builder'] == 'true' ) || ( isset( $_POST['action'] ) && $_POST['action'] == 'get_shortcode_render' )) ) {
		return '<div class="wcpscwc-builder-shrt-prev">
					<div class="wcpscwc-builder-shrt-title"><span>'.esc_html__('Product Grid View - Shortcode', 'woo-product-slider-and-carousel-with-category').'</span></div>
					products_slider
				</div>';
	}

	extract( shortcode_atts(array(
			'type'				=> 'products',
			'cats'				=> '',
			'tax'				=> 'product_cat',
			'limit'				=> -1,
			'slide_to_show'		=> 3,
			'slide_to_scroll'	=> 3,
			'autoplay'			=> 'true',
			'autoplay_speed'	=> 3000,
			'speed'				=> 300,
			'arrows'			=> 'true',
			'dots'				=> 'true',
			'rtl'				=> '',
			'slider_cls'		=> 'products',
			'loop'				=> 'true',
			'order'				=> 'DESC',
			'orderby'			=> 'date',
			'extra_class'		=> '',
			'className'			=> '',
			'align'				=> '',
			'dev_param_1'		=> '',
			'dev_param_2'		=> '',
			'ids'               => '',
	), $atts, 'wcpscwc_pdt_slider') );

	$unique				= wcpscwc_get_unique();
	$limit				= wcpscwc_clean_number( $limit, -1, 'number' );
	$slide_to_show		= wcpscwc_clean_number( $slide_to_show, 3 );
	$slide_to_scroll	= wcpscwc_clean_number( $slide_to_scroll, 3 );
	$autoplay_speed		= wcpscwc_clean_number( $autoplay_speed, 3000 );
	$speed				= wcpscwc_clean_number( $speed, 300 );
	$autoplay			= ( $autoplay == 'false' )				? 'false'									: 'true';
	$arrows				= ( $arrows == 'false' )				? 'false'									: 'true';
	$dots				= ( $dots == 'false' )					? 'false'									: 'true';
	$loop				= ( $loop == 'false' )					? 'false'									: 'true';
	$cats				= ! empty( $cats )						? wcpscwc_clean( explode( ',', $cats ) )	: '';
	$tax				= ! empty( $tax )						? wcpscwc_clean( $tax ) 					: 'product_cat';
	$orderby			= ! empty( $orderby )					? wcpscwc_clean( $orderby ) 				: 'date';
	$order				= ( strtolower( $order ) == 'asc' )		? 'ASC' 									: 'DESC';
	$align				= ! empty( $align )						? "align {$align}"							: '';
	$slider_cls			= ! empty( $slider_cls )				? wcpscwc_sanitize_html_classes( $slider_cls ) : 'products';
	$extra_class		= wcpscwc_sanitize_html_classes( $extra_class .' '. $align .' '. $className );

	// For RTL
	if( empty( $rtl ) && is_rtl() ) {
		$rtl = 'true';
	} elseif( $rtl == 'true' ) {
		$rtl = 'true';
	} else {
		$rtl = 'false';
	}
	
	$product_ids = ! empty( $ids ) ? array_map( 'intval', explode( ',', $ids ) ) : array();

	// Slider configuration
	$slider_conf = compact( 'slide_to_show', 'slide_to_scroll', 'autoplay', 'autoplay_speed', 'speed', 'arrows','dots', 'rtl', 'slider_cls', 'loop' );

	// Enqueue Scripts
	wp_enqueue_script( 'wpos-slick-jquery' );
	wp_enqueue_script( 'wcpscwc-public-jquery' );

	// setup query
	$args = array(
		'post_type'				=> 'product',
		'post_status'			=> 'publish',
		'posts_per_page'		=> $limit,
		'order'					=> $order,
		'orderby'				=> $orderby,
		'ignore_sticky_posts'	=> 1,
	);

	 // Apply ID Filter if provided
    if ( ! empty( $product_ids ) ) {
        $args['post__in'] = $product_ids;
    }
	// Category Parameter
	if( ! empty( $cats ) ) {
		$args['tax_query'] = array(
								array( 
									'taxonomy'	=> $tax,
									'terms'		=> $cats,
									'field'		=> 'id',
								));
	}

	if( $type == 'featured' ) {

		// Backward compatibility
		if( wcpscwc_wc_version('3.0', '<') ) {
			$args['meta_query'] = array(
									// get only products marked as featured
									array(
										'key'		=> '_featured',
										'value'		=> 'yes',
										'compare'	=> '=',
									)
								);
		} else {
			$args['tax_query'][] = array(
									'taxonomy'	=> 'product_visibility',
									'field'		=> 'name',
									'terms'		=> 'featured',
									'operator'	=> 'IN',
								);
		}

	} elseif( $type == 'bestselling' ) {

		$args['orderby']	= 'meta_value_num';
		$args['meta_query']	= array(
								array(
									'key'		=> 'total_sales',
									'value'		=> 0,
									'compare'	=> '>',
								));
	}

	// query database
	$products = new WP_Query( $args );

	ob_start();

	if( $products->have_posts() ) : ?>
		<div class="wcpscwc-product-slider-wrap <?php echo esc_attr( $extra_class ); ?>">
			<div class="woocommerce wcpscwc-product-slider" id="wcpscwc-product-slider-<?php echo esc_attr( $unique ); ?>" data-conf="<?php echo htmlspecialchars( json_encode( $slider_conf ) ); ?>">
			<?php
				woocommerce_product_loop_start();

				while ( $products->have_posts() ) : $products->the_post(); 
					if( wcpscwc_wc_version() ) {
						wc_get_template_part( 'content', 'product' ); 
					} else {
						woocommerce_get_template_part( 'content', 'product' );
					}
				endwhile; // end of the loop

				woocommerce_product_loop_end();
			?>
			</div>
		</div>
	<?php endif;

	wp_reset_postdata();
	$content .= ob_get_clean();

	return $content;
}

