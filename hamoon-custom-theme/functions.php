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
    register_nav_menus(array('primary'=>__('منوی اصلی','hamoon')));
}
add_action('after_setup_theme','hamoon_setup');
function hamoon_assets() {
    wp_enqueue_style('hamoon-style', get_stylesheet_uri(), array(), '1.0.0');
    wp_enqueue_script('hamoon-main', get_template_directory_uri().'/assets/js/main.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts','hamoon_assets');
function hamoon_customize($wp_customize) {
    $wp_customize->add_section('hamoon_home', array('title'=>__('تنظیمات صفحه اصلی هامون','hamoon'),'priority'=>30));
    $fields = array(
        'hero_title'=>array('عنوان اصلی','امنیت دیجیتال، فراتر از انتظار.'),
        'hero_text'=>array('متن معرفی','با ارزیابی دقیق، راهکارهای تخصصی و پشتیبانی قابل اتکا، از زیرساخت و دارایی‌های دیجیتال سازمان خود محافظت کنید.'),
        'phone'=>array('شماره تماس','0990000000'),
        'email'=>array('ایمیل','info@aeh24.ir'),
        'founded'=>array('سال شروع فعالیت','۱۳۸۳'),
    );
    foreach($fields as $key=>$field){
        $wp_customize->add_setting('hamoon_'.$key,array('default'=>$field[1],'sanitize_callback'=>'sanitize_text_field'));
        $wp_customize->add_control('hamoon_'.$key,array('label'=>$field[0],'section'=>'hamoon_home','type'=>'text'));
    }
}
add_action('customize_register','hamoon_customize');
function hamoon_fallback_menu(){ echo '<ul><li><a href="'.esc_url(home_url('/')).'">خانه</a></li><li><a href="'.esc_url(home_url('/#services')).'">خدمات</a></li><li><a href="'.esc_url(home_url('/#about')).'">درباره ما</a></li><li><a href="'.esc_url(home_url('/#contact')).'">تماس</a></li></ul>'; }
function hamoon_excerpt_length($length){ return 24; }
add_filter('excerpt_length','hamoon_excerpt_length');
