<?php 

// Register ACF Blocks
if (!function_exists('refine_lab_register_acf_blocks')):
    function refine_lab_register_acf_blocks()
    {
        $build_dir = __DIR__ . '/../acf-blocks';
        $build_url = get_template_directory_uri() . '/acf-blocks';

        foreach (scandir($build_dir) as $result) {
            $block_path = $build_dir . '/' . $result;
            $block_url = $build_url . '/' . $result;
            $block_name = 'refine-lab/' . $result;

            if (!is_dir($block_path) || '.' === $result || '..' === $result) {
                continue;
            }

            register_block_type($block_path, [
                'theme_path' => __DIR__ . '/../',
                'theme_url' => get_template_directory_uri(),
                'block_path' => $block_path,
                'block_url' => $block_url
            ]);

            if (file_exists($block_path . '/index.css')) {
                wp_enqueue_style( $block_name, $block_url . '/index.css', [], false, 'all' );
            }

            if (file_exists($block_path . '/index.js')) {
                wp_enqueue_script( $block_name, $block_url . '/index.js', ['acf-input'], false, 'all' );
            }
        }
    }
endif;
add_action('init', 'refine_lab_register_acf_blocks');

function include_field_types_attribute_select( $version ) {
	include_once('acf-attribute-select.php');	
}

add_action('acf/include_field_types', 'include_field_types_attribute_select');