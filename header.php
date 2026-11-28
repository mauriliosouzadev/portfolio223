<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
  <div class="container header-inner">
    <?php p223_logo(); ?>
    <button class="menu-toggle" aria-label="Abrir menu" aria-expanded="false">☰</button>
    <nav class="main-nav" aria-label="Menu principal">
      <a href="<?php echo esc_url(home_url('/solucoes/')); ?>">Soluções</a>
      <a href="<?php echo esc_url(home_url('/hospitality/')); ?>">Hospitality</a>
      <a href="<?php echo esc_url(home_url('/projetos/')); ?>">Projetos</a>
      <a href="<?php echo esc_url(home_url('/sobre/')); ?>">Sobre</a>
    </nav>
    <a class="header-cta" href="<?php echo esc_url(home_url('/diagnostico/')); ?>">Solicitar diagnóstico ↗</a>
  </div>
</header>
<main id="content">
