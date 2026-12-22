<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.classList.add('js')</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div data-raiz class="min-h-screen bg-[var(--paper)] text-[var(--ink)] font-[family-name:var(--font-ui)]">
<?php get_template_part( 'template-parts/cabecera' ); ?>
<main>
