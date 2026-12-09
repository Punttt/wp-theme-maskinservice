<?php
/**
 * Template Name: Med sidomeny
 *
 * Sidmall med innehåll till vänster och en widget-area till höger.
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
            <!-- Rubrik och intro från sidans utdrag -->
            <section class="section">
                <div class="container">
                    <h1><?php the_title(); ?></h1>
                    <?php if (has_excerpt()) : ?>
                        <p class="intro"><?php echo esc_html(get_the_excerpt()); ?></p>
                    <?php endif; ?>
                </div>
            </section>

            <!-- Sidans innehåll -->
            <section class="section section--light">
                <div class="container">
                    <div class="grid-aside">
                        <article class="card main-content">
                            <?php the_content(); ?>
                        </article>
                        <!-- Sidopanel med widgets -->
                        <?php if (is_active_sidebar('sidebar-page')) : ?>
                            <aside class="aside-panel">
                                <?php dynamic_sidebar('sidebar-page'); ?>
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