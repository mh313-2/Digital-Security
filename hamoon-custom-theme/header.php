<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="skip-link" href="#main-content">Skip to content</a>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="AEH24 home">
      <span class="brand-mark">A<span>.</span></span><span class="brand-name">AEH24<small>AMIN ERTEBATAT HAMOON</small></span>
    </a>
    <button class="menu-toggle" aria-label="Open navigation" aria-expanded="false" aria-controls="primary-navigation"><span></span><span></span></button>
    <nav class="primary-nav" id="primary-navigation" aria-label="Main navigation">
      <?php if(has_nav_menu('primary')) { wp_nav_menu(array('theme_location'=>'primary','container'=>false,'menu_class'=>'nav-list','fallback_cb'=>false)); } else { ?>
      <ul class="nav-list"><li><a href="<?php echo esc_url(home_url('/#expertise')); ?>">Expertise</a></li><li><a href="<?php echo esc_url(home_url('/#approach')); ?>">Approach</a></li><li><a href="<?php echo esc_url(home_url('/#about')); ?>">About</a></li><li><a href="<?php echo esc_url(home_url('/blog/')); ?>">Insights</a></li></ul>
      <?php } ?>
      <a class="nav-contact" href="<?php echo esc_url(home_url('/#contact')); ?>">Let's talk <span>↗</span></a>
    </nav>
  </div>
</header>
