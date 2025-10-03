<?php
// Add custom Theme Functions here
//class editor
//widgets mặc định
add_filter( 'use_widgets_block_editor', '__return_false' );
/** trả bộ soạn thảo mặc định */
add_filter('use_block_editor_for_post', '__return_false');

