<?php get_header(); ?>

<main class="home-page">
    <?php
    $hero_image_id = (int) get_post_meta(
        get_queried_object_id(),
        'hero_image',
        true
    );
    ?>

    <section class="home-hero" aria-labelledby="home-title">
        <?php
        if ($hero_image_id) {
            echo wp_get_attachment_image(
                $hero_image_id,
                'full',
                false,
                [
                    'class'         => 'home-hero__image',
                    'alt'           => '',
                    'loading'       => 'eager',
                    'fetchpriority' => 'high',
                    'sizes'         => '100vw',
                ]
            );
        }
        ?>

        <h1 id="home-title" class="home-hero__title">Photographe event</h1>
    </section>

    <section class="home-gallery" aria-label="Catalogue des photos"  data-url="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" data-nonce="<?php echo esc_attr(wp_create_nonce('motaphoto_load_photos')); ?>">
        <?php
         $categories = get_terms([
            'taxonomy'   => 'categorie_photo',
            'hide_empty' => false,
            'orderby'    => 'name',
            'order'      => 'ASC',
        ]);

        $formats = get_terms([
            'taxonomy'   => 'format_photo',
            'hide_empty' => false,
            'orderby'    => 'name',
            'order'      => 'ASC',
        ]);

        $photos = new WP_Query([
            'post_type'      => 'photo',
            'post_status'    => 'publish',
            'posts_per_page' => 8,
            'paged'          => 1,
            'orderby'        => [
                'date' => 'DESC',
                'ID'   => 'DESC',
            ],
        ]);
        ?>

        <div class="home-gallery__filters">
            <select id="photo-category" aria-label="Filtrer par catégorie" aria-controls="photo-list">
                <option value="0">Catégories</option>
                <?php if (!is_wp_error($categories)) : ?>
                    <?php foreach ($categories as $category) : ?>
                        <option value="<?php echo esc_attr($category->term_id); ?>">
                            <?php echo esc_html($category->name); ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>

            <select id="photo-format" aria-label="Filtrer par format" aria-controls="photo-list">
                <option value="0">Formats</option>
                <?php if (!is_wp_error($formats)) : ?>
                    <?php foreach ($formats as $format) : ?>
                        <option value="<?php echo esc_attr($format->term_id); ?>">
                            <?php echo esc_html($format->name); ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>

            <select id="photo-order" aria-label="Trier par date" aria-controls="photo-list">
                <option value="DESC">Trier par</option>
                <option value="DESC">Plus récentes</option>
                <option value="ASC">Plus anciennes</option>
            </select>
        </div>

        <?php if ($photos->have_posts()) : ?>
            <div class="home-gallery__list" id="photo-list">
                <?php
                while ($photos->have_posts()) :
                    $photos->the_post();
                    get_template_part('templates_part/photo-block');
                endwhile;
                ?>
            </div>
        <?php else : ?>
            <p>Aucune photo disponible pour le moment.</p>
        <?php endif; ?>

        <?php if ($photos->max_num_pages > 1) : ?>
            <button type="button" id="load-more-photos" class="home-gallery__more" data-url="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" data-nonce="<?php echo esc_attr( wp_create_nonce('motaphoto_load_photos')); ?>" aria-controls="photo-list"> Charger plus </button>
            <p id="gallery-status" class="home-gallery__status" role="status"></p>
        <?php endif; ?>

        <?php wp_reset_postdata(); ?>
    </section>
</main>

<?php get_footer(); ?>