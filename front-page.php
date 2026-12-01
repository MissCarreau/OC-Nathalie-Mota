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

    <section class="home-gallery" aria-label="Catalogue des photos">
        <?php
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