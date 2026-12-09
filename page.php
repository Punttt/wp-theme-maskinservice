<?php
/**
 * Standardmall för sidor.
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
                <div class="container-md">
                    <h1><?php the_title(); ?></h1>
                    <?php if (has_excerpt()) : ?>
                        <p class="intro"><?php echo esc_html(get_the_excerpt()); ?></p>
                    <?php endif; ?>
                </div>
            </section>

            <!-- Sidans innehåll -->
            <section class="section section--light">
                <div class="container-md">
                    <div class="stack">
                        <article class="card">
                            <?php the_content(); ?>
                        </article>
                    </div>
                </div>
            </section>
    <?php
        }
    }
    ?>
</main>
<?php get_footer(); ?>