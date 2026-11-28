<?php get_header(); if (have_posts()) : while (have_posts()) : the_post(); ?>
<?php p223_page_title(get_the_title(), 'Estratégia, tecnologia e soluções para negócios.'); ?>
<section class="page-content"><div class="container"><div class="entry-content"><?php the_content(); ?></div></div></section>
<?php endwhile; endif; get_footer(); ?>
