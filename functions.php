<?php
if (!defined('ABSPATH')) exit;

function p223_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
    register_nav_menus(array('primary' => __('Menu principal', 'portfolio223')));
}
add_action('after_setup_theme', 'p223_setup');

function p223_assets() {
    wp_enqueue_style('p223-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap', array(), null);
    wp_enqueue_style('p223-style', get_stylesheet_uri(), array('p223-fonts'), '1.0.0');
    wp_enqueue_script('p223-main', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'p223_assets');

function p223_logo() {
    $logo = get_template_directory_uri() . '/assets/logo-portfolio223.png';
    echo '<a class="brand" href="' . esc_url(home_url('/')) . '" aria-label="Portfólio 223 — início"><img src="' . esc_url($logo) . '" alt="Portfólio 223"></a>';
}

function p223_page_title($title, $subtitle = '') {
    echo '<section class="page-hero"><div class="container"><span class="eyebrow">PORTFÓLIO 223 · DIGITAL SOLUTIONS</span><h1>' . esc_html($title) . '</h1>';
    if ($subtitle) echo '<p class="hero-copy">' . esc_html($subtitle) . '</p>';
    echo '</div></section>';
}

function p223_handle_contact() {
    if (!isset($_POST['p223_contact_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['p223_contact_nonce'])), 'p223_contact')) return;
    $name = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $company = sanitize_text_field(wp_unslash($_POST['company'] ?? ''));
    $segment = sanitize_text_field(wp_unslash($_POST['segment'] ?? ''));
    $challenge = sanitize_textarea_field(wp_unslash($_POST['challenge'] ?? ''));
    if (!$name || !is_email($email)) return;
    $to = get_option('admin_email');
    $subject = 'Novo diagnóstico digital — Portfólio 223';
    $message = "Nome: $name\nE-mail: $email\nEmpresa: $company\nSegmento: $segment\nDesafio: $challenge";
    wp_mail($to, $subject, $message, array('Reply-To: ' . $name . ' <' . $email . '>'));
    wp_safe_redirect(add_query_arg('enviado', '1', get_permalink()));
    exit;
}
add_action('admin_post_nopriv_p223_contact', 'p223_handle_contact');
add_action('admin_post_p223_contact', 'p223_handle_contact');
