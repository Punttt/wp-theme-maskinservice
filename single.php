<?php
/**
 * Mall för en enskild nyhet.
 *
 * @package Maskinservice
 */

get_header();
?>
<main>
    <?php
    if (have_posts()) {
        while (have_posts()) {
            the_post();
    ?>
            <!-- Datum, rubrik och intro -->
            <section class="section">
                <div class="container-md">
                    <span class="eyebrow"><time><?php echo esc_html( get_the_date() ); ?></time></span>
                    <h1><?php the_title(); ?></h1>
                    <?php if (has_excerpt()) : ?>
                        <p class="intro"><?php echo esc_html(get_the_excerpt()); ?></p>
                    <?php endif; ?>
                </div>
            </section>

            <section class="section section--light">
                <div class="container">
                    <div class="grid-aside">
                        <!-- Artikel med utvald bild -->
                        <article class="card main-content">
                            <?php
                            if (has_post_thumbnail()) {
                                the_post_thumbnail("large");
                            }
                            ?>
                            <?php the_content(); ?>
                        </article>
                        <!-- Sidopanel med widgets -->
                        <?php if (is_active_sidebar('sidebar-news')) : ?>
                            <aside class="card aside-panel">
                                <?php dynamic_sidebar('sidebar-news'); ?>
                            </aside>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
    <?php
        }
    }
    ?>
</main>
<?php get_footer(); ?>