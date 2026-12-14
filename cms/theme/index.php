<?php
// Gabarit unique pour les listes (archives, types) et le détail d'une production ou d'une page.
get_header(); ?>

<?php if (is_singular()) : the_post(); ?>
    <article class="article">
        <?php if ($types = get_the_term_list(get_the_ID(), 'type_production', '', ', ')) : ?>
            <p class="article__type"><?= $types ?></p>
        <?php endif; ?>
        <h1><?php the_title(); ?></h1>
        <p class="carte__meta"><?= esc_html(implode(', ', array_filter([get_the_date(), get_the_author()]))) ?></p>
        <div class="contenu"><?php the_content(); ?></div>
    </article>
<?php else : ?>
    <h1 class="titre-page"><?= esc_html(is_tax() ? single_term_title('', false) : 'Toutes les productions') ?></h1>
    <?php if (have_posts()) : ?>
        <ul class="cartes">
            <?php while (have_posts()) : the_post(); get_template_part('carte'); endwhile; ?>
        </ul>
        <?php the_posts_pagination(); ?>
    <?php else : ?>
        <p class="vide">Aucun dépôt pour l'instant.</p>
    <?php endif; ?>
<?php endif; ?>

<?php get_footer(); ?>
