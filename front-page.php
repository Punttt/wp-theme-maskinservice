<?php get_header(); ?>
<main>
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
            <?php

            }
            ?>
            <a href="pages/kontakt.html" class="btn">Kontakta oss</a>
        </div>
    </section>
    <section class="section section--light">
        <div class="container">
            <span class="eyebrow">vad vi erbjuder</span>
            <h2>Våra tjänster</h2>
            <div class="grid">
                <?php
                query_posts("category_name=tjanster&posts_per_page=3");

                if (have_posts()) {
                    while (have_posts()) {
                        the_post();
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
                }
                ?>
            </div>
            <a href="pages/tjanster.html" class="btn">Till våra tjänster</a>
        </div>
    </section>

    <section class="cta">
        <div class="container-md">
            <h2>Behöver du hjälp?</h2>
            <p>Berätta vad du behöver hjälp med, så återkommer vi inom två arbetsdagar.</p>
            <a href="pages/kontakt.html" class="btn">Kontakta oss</a>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <span class="eyebrow">Våra senaste nyheter</span>
            <h2>Nyheter</h2>
            <div class="grid">
                <?php
                query_posts("category_name=nyheter&posts_per_page=3");

                if (have_posts()) {
                    while (have_posts()) {
                        the_post();
                ?>
                        <article class="card">
                            <?php
                            if (has_post_thumbnail()) {
                                the_post_thumbnail("medium");
                            }
                            ?>
                            <time><?php echo get_the_date(); ?></time>
                            <h3><?php the_title(); ?></h3>
                            <?php the_excerpt(); ?>
                            <a href="<?php the_permalink(); ?>">Läs artikel</a>
                        </article>
                <?php
                    }
                }
                ?>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>