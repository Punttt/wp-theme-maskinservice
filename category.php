<?php
/**
 * Kategorimall, används för bland annat Nyheter.
 *
 * @package Maskinservice
 */

get_header();
?>
<main>
    <!-- Kategorins namn och beskrivning -->
    <section class="section">
        <div class="container-md">
            <h1><?php single_cat_title(); ?></h1>
            <div class="intro"><?php echo category_description(); ?></div>
        </div>
    </section>

    <!-- Inläggen i kategorin -->
    <section class="section  section--light">
        <div class="container">
            <div class="grid">
                <?php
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
                            <time datetime="2026-11-20">20 november 2026</time>
                            <h3><?php the_title(); ?></h3>
                            <p><?php the_excerpt(); ?></p>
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