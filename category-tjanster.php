<?php
/**
 * Mall för kategorin Tjänster.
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
        <div class="container-md">
            <div class="stack">
                <?php
                if (have_posts()) {
                    while (have_posts()) {
                        the_post();
                ?>
                        <article class="card">
                            <h3><?php the_title(); ?></h3>
                            <?php
                            if (has_post_thumbnail()) {
                                the_post_thumbnail("large");
                            }
                            ?>
                            <?php the_content(); ?>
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