<?php
$reference = get_post_meta(get_the_ID(), 'reference', true);
$categories = get_the_terms(get_the_ID(), 'categorie_photo');
$category_names = [];

if ($categories && !is_wp_error($categories)) {
    $category_names = wp_list_pluck($categories, 'name');
}
?>

<article class="photo-card">
    <a class="photo-card__link" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr('Voir la photo : ' . get_the_title()); ?>">
        <?php the_post_thumbnail('large'); ?>
        <span class="photo-card__overlay">
            <svg class="photo-card__eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z" />
                <circle cx="12" cy="12" r="3" />
            </svg>

            <span class="photo-card__details">
                <span><?php echo esc_html($reference); ?></span>
                <span><?php echo esc_html(implode(', ', $category_names)); ?></span>
            </span>
        </span>
    </a>

    <button class="photo-card__fullscreen" type="button" aria-label="Afficher la photo en plein écran">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <path d="M9 4H4v5m11-5h5v5M4 15v5h5m6 0h5v-5" />
        </svg>
    </button>
</article>