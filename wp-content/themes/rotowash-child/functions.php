<?php
// Enqueue Parent Theme Styles
function my_child_theme_styles() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
}
add_action( 'wp_enqueue_scripts', 'my_child_theme_styles' );

function wc_map_products_shortcode() {
    ob_start();

    // Get WooCommerce products
    $products = wc_get_products(array(
        'limit' => 10,
    ));

    // Button positions (adjust as needed)
    $positions = [
        ['top' => '100px', 'left' => '40%'],
        ['top' => '150px', 'left' => '50%'],
        ['top' => '200px', 'left' => '60%'],
        ['top' => '250px', 'left' => '45%'],
        ['top' => '300px', 'left' => '55%'],
        ['top' => '350px', 'left' => '35%'],
        ['top' => '400px', 'left' => '80%'],
        ['top' => '450px', 'left' => '20%'],
        ['top' => '380px', 'left' => '30%'],
        ['top' => '430px', 'left' => '60%'],
    ];
    ?>

    <style>
        #map-container {
            position: relative; height: 500px;
        }
        #map {
            width: 100%; height: 100%;
        }
        .radius-btn {
            position: absolute;
            width: 16px;
            height: 16px;
            background: white;
            color: #fff;
            border: 5px solid red;
            border-radius: 50px;
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 10;
            cursor: pointer;
            padding: 11px;
        }
        #main-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 15px;
            z-index: 20;
            border-radius: 4px;
        }
        #sidebar {
            position: fixed;
            right: -320px;
            top: 0;
            width: 300px;
            height: 100%;
            background: #fff;
            box-shadow: -2px 0 10px rgba(0,0,0,0.3);
            transition: right 0.3s ease-in-out;
            padding: 20px;
            z-index: 9999;
        }
        #sidebar button.close {
            position: absolute;
            top: 10px;
            right: 10px;
            background: none;
            font-size: 22px;
            border: none;
        }
    </style>

    <div id="map-container">
        <div id="map"><iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3605.0508128797724!2d80.94193897543836!3d26.880845376666162!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399bfd0bc1b0a795%3A0xa5bf8e334072c3a7!2sSprinix%20Technolabs%20Pvt%20Ltd!5e1!3m2!1sen!2sin!4v1740037743673!5m2!1sen!2sin" width="100%" height="530" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
        <button id="main-btn">Show Points</button>
        <?php foreach ($products as $i => $product): ?>
            <button class="radius-btn"
                    id="point<?php echo $i+1; ?>"
                    style="top: <?php echo $positions[$i]['top']; ?>; left: <?php echo $positions[$i]['left']; ?>; display:flex">
            </button>
        <?php endforeach; ?>
    </div>

    <div id="sidebar">
        <button class="close" onclick="document.getElementById('sidebar').style.right='-320px'">×</button>
        <div id="sidebar-content">

        </div>
    </div>

    <script>
        const productData = {
            // echo productData;
            <?php foreach ($products as $i => $product): ?>
            "point<?php echo $i+1; ?>": {
                title: "<?php echo esc_js($product->get_name()); ?>",
                image: "<?php echo wp_get_attachment_url($product->get_image_id()); ?>",
                price: "<?php echo esc_js(wp_strip_all_tags($product->get_price_html())); ?>",
                desc: "<?php echo esc_js(strip_tags($product->get_short_description())); ?>"
            },
            <?php endforeach; ?>
        };
        document.addEventListener("DOMContentLoaded", function () {
            const toggleBtn = document.getElementById("main-btn");
            const radiusButtons = document.querySelectorAll(".radius-btn");
            let pointsVisible = false;

            // Initially make radius buttons visible but disabled
            radiusButtons.forEach(btn => {
                btn.disabled = true;
                btn.style.opacity = "0.5";
                btn.style.pointerEvents = "none";
            });

            // Toggle Show/Hide Points
            toggleBtn.addEventListener("click", function () {
                pointsVisible = !pointsVisible;

                radiusButtons.forEach(btn => {
                    btn.disabled = !pointsVisible;
                    btn.style.opacity = pointsVisible ? "1" : "0.5";
                    btn.style.pointerEvents = pointsVisible ? "auto" : "none";
                });

                toggleBtn.textContent = pointsVisible ? "Hide Points" : "Show Points";
            });

            // Handle clicking on radius buttons
            radiusButtons.forEach(btn => {
                btn.addEventListener("click", function () {
                    const data = productData[this.id];
                    if (data) {
                        document.getElementById("sidebar-content").innerHTML = `
                        <h3>${data.title}</h3>
                        <img src="${data.image}" alt="${data.title}" style="max-width: 100%;" />
                        <p><strong>${data.price}</strong></p>
                        <p>${data.desc}</p>
                `;
                        document.getElementById("sidebar").style.right = "0";
                    }
                });
            });
        });
    </script>

    <?php
    return ob_get_clean();
}
add_shortcode('wc_map_products', 'wc_map_products_shortcode');







