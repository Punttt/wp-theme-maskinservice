<?php get_header(); ?>
<main>
    <?php
    if (have_posts()) {
        while (have_posts()) {
            the_post();
    ?>
            <section class="section">
                <div class="container-md">
                    <span class="eyebrow">Vad vi erbjuder</span>
                    <h1><?php the_title(); ?></h1>
                    <p class="intro"><?php the_excerpt(); ?></p>
                </div>
            </section>

            <!-- 2. Tjänster -->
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