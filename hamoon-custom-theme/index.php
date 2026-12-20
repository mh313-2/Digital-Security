<?php get_header(); ?>
<main id="main-content" class="container">
  <header class="page-hero"><div class="section-marker"><span>AEH24 / JOURNAL</span><i></i></div><h1><?php echo is_home() ? 'Ideas for a more resilient digital world.' : esc_html(get_bloginfo('name')); ?></h1></header>
  <div class="content-area">
    <?php if(have_posts()): ?><div class="post-list"><?php while(have_posts()):the_post(); ?>
      <article class="post-card"><div class="section-marker"><?php echo esc_html(get_the_date()); ?></div><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p><?php the_excerpt(); ?></p><a class="inline-link" href="<?php the_permalink(); ?>">Read the story <span>↗</span></a></article>
    <?php endwhile; ?></div><div class="pagination"><?php the_posts_pagination(); ?></div>
    <?php else: ?><p>There are no articles here yet. Check back soon.</p><?php endif; ?>
  </div>
</main><?php get_footer(); ?>
