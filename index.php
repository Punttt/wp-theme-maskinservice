<?php
/**
 * Reservmall som används om ingen annan mall passar.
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
        }
    }
    ?>
</main>
<?php get_footer(); ?>