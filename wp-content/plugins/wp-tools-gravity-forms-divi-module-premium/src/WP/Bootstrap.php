<?php
namespace WPT\DiviGravity\WP;

/**
 * Bootstrap.
 */
class Bootstrap
{
    protected $container;

    /**
     * Constructor.
     */
    public function __construct($container)
    {
        $this->container = $container;
    }

    /**
     * Register activation hook
     */
    public function register_activation_hook()
    {
        flush_rewrite_rules(true);
    }

    /**
     * Admin head hook. Add custom css
     */
    public function admin_head()
    {
        $styles = '';

        // ADMIN CUSTOM CSS
        $styles .= ".et_pb_wpt_gravityform .et-fb-icon--svg {margin-bottom: auto !important}";
        // phpcs:ignore
        echo sprintf('<style>%s</style>', $styles);
    }
}
