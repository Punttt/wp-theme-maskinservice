<?php get_header(); ?>
<main>
    <?php
    if (have_posts()) {
        while (have_posts()) {
            the_post();
    ?>
            <section class="section">
                <div class="container-md">
                    <span class="eyebrow"><time><?php echo get_the_date(); ?></time></span>
                    <h1><?php the_title(); ?></h1>
                    <?php if (has_excerpt()) : ?>
                        <p class="intro"><?php echo esc_html(get_the_excerpt()); ?></p>
                    <?php endif; ?>
                </div>
            </section>

            <section class="section section--light">
                <div class="container">
                    <div class="grid-aside">
                        <article class="card main-content">
                            <?php the_content(); ?>
                        </article>
                        <aside class="card aside-panel">
                            <h3>Innehållsförteckning</h3>
                            <ul>
                                <li><a href="#">Snabbare och skonsammare</a></li>
                                <li><a href="#">Bättre för miljön</a></li>
                                <li><a href="#">Boka in vårens projekt redan nu</a></li>
                            </ul>
                        </aside>
                    </div>
                </div>
            </section>
    <?php
        }
    }
    ?>
</main>
<?php get_footer(); ?>