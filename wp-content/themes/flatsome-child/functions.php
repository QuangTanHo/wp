<?php
// Add custom Theme Functions here
if (function_exists('wp_cache_flush')) {
    wp_cache_flush();
}
function add_brands_to_taxonomy() {
    $brands = [
        'Apres', 'Barbicide', 'Charm Legend', 'CLAM', 'Chisel', 'Cloud', 'Clean & Easy', 
        'CNC', 'DND', 'DC', 'Diva', 'Donny Col.', 'Entity', 'Gigi', 'Tgel', 'Kupa', 
        'Lamar', 'Niko', 'MS', 'Simply', 'Misc. Brands'
    ];

    foreach ($brands as $brand) {
        if (!term_exists($brand, 'brand')) {
            wp_insert_term($brand, 'brand');
        }
    }
}

add_action('init', 'add_brands_to_taxonomy');

