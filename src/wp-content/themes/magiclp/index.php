<?php
/**
 * Main template file.
 *
 * @package magiclp
 */

get_header();
?>

<main class="container-page py-12">
    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article <?php post_class( 'prose prose-invert max-w-none' ); ?>>
                <?php the_content(); ?>
            </article>
        <?php endwhile; ?>
    <?php else : ?>
        <p><?php esc_html_e( 'No content found.', 'magiclp' ); ?></p>
    <?php endif; ?>
</main>

<?php
get_footer();
