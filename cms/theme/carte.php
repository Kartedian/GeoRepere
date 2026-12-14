<li class="carte">
    <a href="<?php the_permalink(); ?>">
        <h3><?php the_title(); ?></h3>
        <p class="carte__meta"><?= esc_html(implode(', ', array_filter([get_the_date(), get_the_author()]))) ?></p>
        <p><?= esc_html(get_the_excerpt()) ?></p>
    </a>
</li>
