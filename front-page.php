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
</main>

<?php get_footer(); ?>