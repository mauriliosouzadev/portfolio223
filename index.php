<?php get_header(); ?>
<?php p223_page_title('Ideias, estratégia e soluções digitais.'); ?>
<section class="page-content"><div class="container"><?php if (have_posts()) : while (have_posts()) : the_post(); ?><article><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></article><?php endwhile; else: ?><p>Conteúdos em breve.</p><?php endif; ?></div></section>
<?php get_footer(); ?>
