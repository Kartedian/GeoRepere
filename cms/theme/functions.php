<?php
/**
 * Thème du CMS de présentation Temps Libre.
 * Une « production » = un dépôt de l'équipe (rapport, présentation, vidéo...), classée par type.
 */

const TL_TYPES = [
    'rapports'                => 'Rapports',
    'presentations'           => 'Présentations',
    'videos-demonstration'    => 'Vidéos de démonstration',
    'informations-techniques' => 'Informations techniques',
    'aides'                   => 'Aides',
];

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
});

add_action('init', function () {
    register_post_type('production', [
        'labels' => [
            'name'          => 'Productions',
            'singular_name' => 'Production',
            'add_new'       => 'Déposer',
            'add_new_item'  => 'Déposer une production',
            'edit_item'     => 'Modifier la production',
            'all_items'     => 'Toutes les productions',
        ],
        'public'       => true,
        'has_archive'  => 'productions',
        'rewrite'      => ['slug' => 'productions'],
        'menu_icon'    => 'dashicons-portfolio',
        'supports'     => ['title', 'editor', 'excerpt', 'thumbnail', 'author', 'revisions'],
        'show_in_rest' => true, // éditeur de blocs : PDF, vidéo, diaporama intégrés
    ]);

    register_taxonomy('type_production', 'production', [
        'labels'            => ['name' => 'Types', 'singular_name' => 'Type'],
        'hierarchical'      => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'type'],
    ]);
});

// Crée les types à l'activation du thème (sans écraser ceux déjà renommés).
add_action('after_switch_theme', function () {
    foreach (TL_TYPES as $slug => $nom) {
        if (!term_exists($slug, 'type_production')) {
            wp_insert_term($nom, 'type_production', ['slug' => $slug]);
        }
    }
    flush_rewrite_rules();
});

// Nom et lien du dépôt Git, modifiables dans Apparence > Personnaliser > Projet.
add_action('customize_register', function (WP_Customize_Manager $c) {
    $c->add_section('tl_projet', ['title' => 'Projet']);
    $c->add_setting('tl_repo_nom', ['default' => 'temps-libre', 'sanitize_callback' => 'sanitize_text_field']);
    $c->add_control('tl_repo_nom', ['label' => 'Nom du dépôt', 'section' => 'tl_projet', 'type' => 'text']);
    $c->add_setting('tl_repo_url', ['sanitize_callback' => 'esc_url_raw']);
    $c->add_control('tl_repo_url', ['label' => 'Lien du dépôt', 'section' => 'tl_projet', 'type' => 'url']);
});

/** Lien (ou nom seul si pas d'URL) vers le dépôt du projet. */
function tl_repo(): string
{
    $nom = esc_html(get_theme_mod('tl_repo_nom', 'temps-libre'));
    $url = get_theme_mod('tl_repo_url');
    return $url ? sprintf('<a href="%s" rel="noopener">%s</a>', esc_url($url), $nom) : $nom;
}

/** Types de production existants, dans l'ordre de TL_TYPES puis les autres. */
function tl_types(): array
{
    $termes = get_terms(['taxonomy' => 'type_production', 'hide_empty' => false]);
    if (is_wp_error($termes)) {
        return [];
    }
    $ordre = array_flip(array_keys(TL_TYPES));
    usort($termes, fn ($a, $b) => ($ordre[$a->slug] ?? 99) <=> ($ordre[$b->slug] ?? 99));
    return $termes;
}
