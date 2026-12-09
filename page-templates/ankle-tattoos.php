<?php
/**
 * Template Name: Ankle Tattoos
 */

get_header();
?>

<div id="content">
        <?php
        while ( have_posts() ) :
            the_post();

            the_content();

        endwhile;
        ?>

</div><!-- #content -->

<?php get_footer(); ?>