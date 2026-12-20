<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<header class="site-header"><div class="container header-inner">
<a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php bloginfo('name'); ?>">
<?php if(has_custom_logo()){the_custom_logo();} else { ?><span class="brand-mark">هـ</span><span>هامون<small>امین ارتباطات هامون</small></span><?php } ?>
</a>
<nav class="primary-nav" id="primary-navigation" aria-label="منوی اصلی"><ul><?php if(has_nav_menu('primary')){wp_nav_menu(array('theme_location'=>'primary','container'=>false,'items_wrap'=>'%3$s'));}else{hamoon_fallback_menu();} ?></ul></nav>
<a class="header-cta" href="<?php echo esc_url(home_url('/#contact')); ?>">درخواست مشاوره <span>↗</span></a>
<button class="menu-toggle" aria-label="باز کردن منو" aria-expanded="false" aria-controls="primary-navigation">☰</button>
</div></header>
