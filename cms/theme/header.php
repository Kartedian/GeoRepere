<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="<?= esc_url(get_stylesheet_uri()) ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="entete">
    <div class="conteneur entete__barre">
        <a class="logo" href="<?= esc_url(home_url('/')) ?>"><?php bloginfo('name'); ?></a>
        <nav aria-label="Productions">
            <ul class="menu">
                <?php foreach (tl_types() as $type) : ?>
                    <li><a href="<?= esc_url(get_term_link($type)) ?>"><?= esc_html($type->name) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </div>
</header>
<main class="conteneur">
