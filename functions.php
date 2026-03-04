<?php
/**
 * Refine Lab functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package refine_lab
 * @subpackage refine_lab_wp
 * @since Refine Lab
 */

// ini_set('display_errors', '1');
// error_reporting(E_ERROR);
// define( 'WP_DEBUG', true );

// Fix encounter with Alpine
add_action('acf/input/admin_footer', function (): void {
    echo <<<HTML
    <script>
        acf.addFilter('acf_blocks_parse_node_attr', (currentValue, nodeAttr) => {
            return /^(x-|:|@)/.test(nodeAttr.name) ? nodeAttr : currentValue;
        });
    </script>
    HTML;
});

// Include ACF Blocks
require_once __DIR__ . '/includes/acf-block.php';

// Enqueues assets in header
if (!function_exists('refine_lab_setup_head')):
    
    function refine_lab_setup_head()
    {
        
        if ( ! is_admin() ) {
            // Frontend assets
            wp_enqueue_style('refine-lab-main', get_template_directory_uri() . '/assets/main.css', array(), wp_get_theme()->get('Version'));
            // Swiper.js from CDN
            wp_enqueue_script('refine-lab-swiper', 'https://cdn.jsdelivr.net/npm/swiper@12.1.2/swiper-bundle.min.js', ['refine-lab-main'], false, true);
            wp_enqueue_style('refine-lab-swiper', 'https://cdn.jsdelivr.net/npm/swiper@12.1.2/swiper-bundle.min.css', array(), false, 'all');
        } else {
            wp_enqueue_style('refine-lab-admin', get_template_directory_uri() . '/assets/admin.css', array(), wp_get_theme()->get('Version'));
        }

        wp_enqueue_script('refine-lab-overlayscrollbars', 'https://cdn.jsdelivr.net/npm/overlayscrollbars@2.13.0/browser/overlayscrollbars.browser.es6.min.js');
        wp_enqueue_style('refine-lab-overlayscrollbars', 'https://cdn.jsdelivr.net/npm/overlayscrollbars@2.13.0/styles/overlayscrollbars.min.css');

        wp_enqueue_script('refine-lab-gsap', 'https://cdn.jsdelivr.net/npm/gsap@3.14.2/dist/gsap.min.js');

        wp_enqueue_script('refine-lab-scrolltrigger', 'https://cdn.jsdelivr.net/npm/gsap@3.14.2/dist/ScrollTrigger.min.js');
        
    }
endif;
add_action('wp_enqueue_scripts', 'refine_lab_setup_head');
add_action('admin_enqueue_scripts', 'refine_lab_setup_head');

// Enqueues assets in footer
if (!function_exists('refine_lab_setup_footer')):
    function refine_lab_setup_footer()
    {
            wp_enqueue_script('refine-lab-main', get_template_directory_uri() . '/assets/main.js', ['jquery'], false);
            wp_enqueue_script('refine-lab-alpine', 'https://cdn.jsdelivr.net/npm/alpinejs@3.15.2/dist/cdn.min.js', ['refine-lab-main'], false, array('strategy' => 'defer'));
    }
endif;
add_action('wp_footer', 'refine_lab_setup_footer');
add_action('admin_footer', 'refine_lab_setup_footer');

// Enqueues editor-style.css in the editors.
if (!function_exists('refine_lab_editor_style')):

    function refine_lab_editor_style()
    {
        add_editor_style(get_template_directory_uri() . '/assets/editor.css');
    }
endif;
add_action('admin_init', 'refine_lab_editor_style');

function playnitride_custom_editor() {
    // wp_enqueue_script('block-extension', get_template_directory_uri() . '/block-extension.js', // Adjust the path as needed
    //     array('wp-blocks', 'wp-element', 'wp-editor', 'wp-components', 'wp-compose', 'wp-hooks'),
    //     '1.0.0',
    //     true
    // );
    add_editor_style(get_template_directory_uri() . '/assets/editor.css');
    add_editor_style(get_template_directory_uri() . '/assets/main.css');
}
add_action( 'enqueue_block_editor_assets', 'playnitride_custom_editor' );

// Initialize global JS variables and settings
if (!function_exists('refine_lab_init_script')):
    function refine_lab_init_script()
    {
        ?>
<!-- Setup Scripts -->
<script>
var {
    OverlayScrollbars,
    ScrollbarsHidingPlugin,
    SizeObserverPlugin,
    ClickScrollPlugin
} = OverlayScrollbarsGlobal;

<?php if (is_admin()) : ?>
window.is_wp_admin = true;
<?php endif; ?>
</script>
<!-- End Setup Scripts -->
<?php
    }
endif;
add_action('wp_head', 'refine_lab_init_script', 10, 1);


 add_theme_support( 'menus' );
    add_action( 'init', 'register_my_menus' );
    function register_my_menus() {
        register_nav_menus(
            array(
                'primary-menu' => __( 'Primary Menu' ),
                'secondary-menu' => __( 'Secondary Menu' )
            )
        );
    }
    register_nav_menus([
    'footer-menu' => __('Footer Menu', 'agi-gear-2026'),
    ]);