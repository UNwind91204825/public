<?php
function my_theme_enqueue_styles() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
    // 子テーマのスタイルも読み込む場合（子テーマのstyle.css）
    wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', array('parent-style'), wp_get_theme()->get('Version') );
}
add_action( 'wp_enqueue_scripts', 'my_theme_enqueue_styles' );

function testFunc() {
    ob_start();
    echo the_title();
    return ob_get_clean();
}
add_shortcode('test', 'testFunc');
?>