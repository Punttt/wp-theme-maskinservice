<?php
/**
 * Startsidan.
 *
 * @package Maskinservice
 */

get_header();
?>
<main>
    <!-- Hero: rubrik och text hämtas från startsidans innehåll -->
    <section class="hero">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/hero.avif')); ?>" alt="Gul grävmaskin som gräver i jord">
        <div class="container">
            <span class="eyebrow">Maskinentreprenad i Sundsvall</span>
            <?php
            if (have_posts()) {
                while (have_posts()) {
                    the_post();
                }
            ?>
                <h1><?php the_title(); ?></h1>
                <p><?php the_content(); ?></p>
                <?php // Länk till kontaktsidan. ?>
                <?php $maskinservice_contact = get_page_by_path('kontakta-oss'); ?>
                <a href="<?php echo esc_url(get_permalink($maskinservice_contact)); ?>" class="btn">Kontakta oss</a>
            <?php

            }
            ?>
        </div>
    </section>
    <!-- Tjänster -->
    <section class="section section--light">
        <div class="container">
            <span class="eyebrow">vad vi erbjuder</span>
            <h2>Våra tjänster</h2>
            <div class="grid">
                <?php
                // Hämtar de tre senaste tjänsterna.
                $maskinservice_services_query = new WP_Query(
                    array(
                        'category_name'  => 'tjanster',
                        'posts_per_page' => 3,
                    )
                );

                if ($maskinservice_services_query->have_posts()) {
                    while ($maskinservice_services_query->have_posts()) {
                        $maskinservice_services_query->the_post();
                ?>
                        <article class="card">
                            <?php
                            if (has_post_thumbnail()) {
                                the_post_thumbnail("medium");
                            }
                            ?>
                            <h3><?php the_title(); ?></h3>
                            <?php the_excerpt(); ?>
                        </article>
                <?php
                    }
                    wp_reset_postdata();
                }
                ?>
            </div>
            <?php // Länk till kategorin Tjänster. ?>
            <?php $maskinservice_services = get_category_by_slug('tjanster'); ?>
            <?php if ($maskinservice_services) : ?>
                <a href="<?php echo esc_url(get_category_link($maskinservice_services)); ?>" class="btn">Till våra tjänster</a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Uppmaning till kontakt -->
    <section class="cta">
        <div class="container-md">
            <h2>Behöver du hjälp?</h2>
            <p>Berätta vad du behöver hjälp med, så återkommer vi inom två arbetsdagar.</p>
            <?php $maskinservice_contact = get_page_by_path('kontakta-oss'); ?>
            <a href="<?php echo esc_url(get_permalink($maskinservice_contact)); ?>" class="btn">Kontakta oss</a>
        </div>
    </section>

    <!-- Senaste nyheterna -->
    <section class="section">
        <div class="container">
            <span class="eyebrow">Våra senaste nyheter</span>
            <h2>Nyheter</h2>
            <div class="grid">
                <?php
                // Hämtar de tre senaste nyheterna.
                $maskinservice_news = new WP_Query(
                    array(
                        'category_name'  => 'nyheter',
                        'posts_per_page' => 3,
                    )
                );

                if ($maskinservice_news->have_posts()) {
                    while ($maskinservice_news->have_posts()) {
                        $maskinservice_news->the_post();
                ?>
                        <article class="card">
                            <?php
                            if (has_post_thumbnail()) {
                                the_post_thumbnail("medium");
                            }
                            ?>
                            <time><?php echo esc_html(get_the_date()); ?></time>
                            <h3><?php the_title(); ?></h3>
                            <?php the_excerpt(); ?>
                            <a href="<?php the_permalink(); ?>">Läs artikel</a>
                        </article>
                <?php
                    }
                    wp_reset_postdata();
                }
                ?>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>