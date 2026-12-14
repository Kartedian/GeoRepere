<?php get_header(); ?>

<section class="hero">
    <h1>Temps Libre</h1>
    <p class="hero__texte">
        Une application web pour créer, classer et partager des points d'intérêt sur une carte, liés à un agenda.
        Depuis l'agenda on retrouve où aller, depuis la carte on voit quand y aller.
    </p>
    <p class="hero__repo">Dépôt : <code><?= tl_repo() ?></code></p>
    <p class="hero__equipe">Équipe : Walid Bouaoukel, Léandre Aimé-Cabocel, Mathéo Grenier, Serge Tovmassian, Maël Buisson.</p>
</section>

<?php foreach (tl_types() as $type) :
    $productions = new WP_Query([
        'post_type'      => 'production',
        'posts_per_page' => 3,
        'tax_query'      => [['taxonomy' => 'type_production', 'terms' => $type->term_id]],
    ]); ?>
    <section class="rubrique">
        <div class="rubrique__titre">
            <h2><?= esc_html($type->name) ?></h2>
            <?php if ($productions->found_posts > 3) : ?>
                <a href="<?= esc_url(get_term_link($type)) ?>">Tout voir (<?= (int) $productions->found_posts ?>)</a>
            <?php endif; ?>
        </div>
        <?php if ($productions->have_posts()) : ?>
            <ul class="cartes">
                <?php while ($productions->have_posts()) : $productions->the_post(); get_template_part('carte'); endwhile; ?>
            </ul>
        <?php else : ?>
            <p class="vide">Aucun dépôt pour l'instant.</p>
        <?php endif; wp_reset_postdata(); ?>
    </section>
<?php endforeach; ?>

<?php get_footer(); ?>
