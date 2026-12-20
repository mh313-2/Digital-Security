<?php
if (!defined('ABSPATH')) { exit; }

function hamoon_setup() {
    load_theme_textdomain('hamoon', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
    add_theme_support('custom-logo', array('height'=>80,'width'=>220,'flex-height'=>true,'flex-width'=>true));
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');
    register_nav_menus(array('primary'=>__('Primary navigation','hamoon')));
}
add_action('after_setup_theme','hamoon_setup');

function hamoon_assets() {
    wp_enqueue_style('hamoon-style', get_stylesheet_uri(), array(), '2.0.0');
    wp_enqueue_script('hamoon-main', get_template_directory_uri().'/assets/js/main.js', array(), '2.0.0', true);
}
add_action('wp_enqueue_scripts','hamoon_assets');

function hamoon_customize($wp_customize) {
    $wp_customize->add_section('hamoon_contact', array('title'=>__('AEH24 Contact Details','hamoon'),'priority'=>30));
    $fields = array(
        'email'=>array('Contact email','info@aeh24.ir'),
        'phone'=>array('Contact phone',''),
        'founded'=>array('Founded year','2004')
    );
    foreach($fields as $key=>$field) {
        $wp_customize->add_setting('hamoon_'.$key,array('default'=>$field[1],'sanitize_callback'=>'sanitize_text_field'));
        $wp_customize->add_control('hamoon_'.$key,array('label'=>$field[0],'section'=>'hamoon_contact','type'=>'text'));
    }
}
add_action('customize_register','hamoon_customize');

function hamoon_excerpt_length($length) { return 26; }
add_filter('excerpt_length','hamoon_excerpt_length');

function hamoon_fallback_menu() {
    echo '<ul class="nav-list"><li><a href="'.esc_url(home_url('/#expertise')).'">Expertise</a></li><li><a href="'.esc_url(home_url('/#approach')).'">Approach</a></li><li><a href="'.esc_url(home_url('/#about')).'">About</a></li></ul>';
}
