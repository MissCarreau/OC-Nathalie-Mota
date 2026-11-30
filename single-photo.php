<?php get_header(); ?>

<main class="photo-page">
    <?php while (have_posts()) : the_post(); ?>

        <?php
        $current_photo_id = get_the_ID();

        $reference = get_post_meta($current_photo_id, 'reference', true);
        $type = get_post_meta($current_photo_id, 'type', true);

        $types = [
            'argentique' => 'Argentique',
            'numerique'  => 'Numérique',
        ];

        $categories = wp_get_post_terms(
            $current_photo_id,
            'categorie_photo'
        );

        $formats = wp_get_post_terms(
            $current_photo_id,
            'format_photo',
            ['fields' => 'names']
        );

        $category_ids = [];
        $category_names = [];

        if (!is_wp_error($categories)) {
            $category_ids = wp_list_pluck($categories, 'term_id');
            $category_names = wp_list_pluck($categories, 'name');
        }

        $photo_ids = get_posts([
            'post_type'      => 'photo',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'orderby'        => [
                'date' => 'ASC',
                'ID'   => 'ASC',
            ],
        ]);

        $position = array_search($current_photo_id, $photo_ids, true);

        $previous_id = false !== $position
            ? ($photo_ids[$position - 1] ?? 0)
            : 0;

        $next_id = false !== $position
            ? ($photo_ids[$position + 1] ?? 0)
            : 0;
        ?>

        <article class="photo-detail">

            <div class="photo-detail__main">

                <div class="photo-detail__info">
                    <h1><?php the_title(); ?></h1>

                    <p>
                        Référence :
                        <?php echo esc_html($reference); ?>
                    </p>

                    <p>
                        Catégorie :
                        <?php echo esc_html(implode(', ', $category_names)); ?>
                    </p>

                    <p>
                        Format :
                        <?php
                        if (!is_wp_error($formats)) {
                            echo esc_html(implode(', ', $formats));
                        }
                        ?>
                    </p>

                    <p>
                        Type :
                        <?php echo esc_html($types[$type] ?? $type); ?>
                    </p>

                    <p>
                        Année :
                        <?php echo esc_html(get_the_date('Y')); ?>
                    </p>
                </div>

                <div class="photo-detail__image">
                    <?php the_post_thumbnail('large'); ?>
                </div>

            </div>

            <div class="photo-detail__bottom">

                <div class="photo-detail__contact">
                    <p>Cette photo vous intéresse ?</p>

                    <a
                        href="#contact"
                        class="photo-detail__button"
                        data-reference="<?php echo esc_attr($reference); ?>"
                    >
                        Contact
                    </a>
                </div>

                <nav
                    class="photo-navigation"
                    aria-label="Navigation entre les photos"
                >
                    <?php if ($previous_id) : ?>
                        <a
                            href="<?php echo esc_url(get_permalink($previous_id)); ?>"
                            class="photo-navigation__link"
                            aria-label="<?php echo esc_attr(
                                'Photo précédente : ' . get_the_title($previous_id)
                            ); ?>"
                        >
                            <span aria-hidden="true">←</span>

                            <?php
                            echo get_the_post_thumbnail(
                                $previous_id,
                                'thumbnail',
                                [
                                    'class' => 'photo-navigation__preview',
                                    'alt'   => '',
                                ]
                            );
                            ?>
                        </a>
                    <?php else : ?>
                        <span aria-hidden="true"></span>
                    <?php endif; ?>

                    <?php if ($next_id) : ?>
                        <a
                            href="<?php echo esc_url(get_permalink($next_id)); ?>"
                            class="photo-navigation__link"
                            aria-label="<?php echo esc_attr(
                                'Photo suivante : ' . get_the_title($next_id)
                            ); ?>"
                        >
                            <span aria-hidden="true">→</span>

                            <?php
                            echo get_the_post_thumbnail(
                                $next_id,
                                'thumbnail',
                                [
                                    'class' => 'photo-navigation__preview',
                                    'alt'   => '',
                                ]
                            );
                            ?>
                        </a>
                    <?php else : ?>
                        <span aria-hidden="true"></span>
                    <?php endif; ?>
                </nav>

            </div>

        </article>

        <?php
        if (!empty($category_ids)) :

            $related_photos = new WP_Query([
                'post_type'      => 'photo',
                'post_status'    => 'publish',
                'posts_per_page' => 2,
                'post__not_in'   => [$current_photo_id],
                'no_found_rows'  => true,
                'orderby' => 'rand',
                'tax_query' => [
                    [
                        'taxonomy' => 'categorie_photo',
                        'field'    => 'term_id',
                        'terms'    => $category_ids,
                    ],
                ],
            ]);

            if ($related_photos->have_posts()) :
                ?>

                <section
                    class="related-photos"
                    aria-labelledby="related-photos-title"
                >
                    <h2 id="related-photos-title">Vous aimerez aussi</h2>

                    <div class="related-photos__grid">
                        <?php
                        while ($related_photos->have_posts()) :
                            $related_photos->the_post();

                            get_template_part('templates_part/photo-block');

                        endwhile;
                        ?>
                    </div>
                </section>

                <?php
            endif;

            wp_reset_postdata();

        endif;
        ?>

    <?php endwhile; ?>
</main>

<?php get_footer(); ?>