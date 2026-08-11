<?php
/**
 * Default index template (fallback)
 *
 * @package Elevate_PT
 */

get_header();
?>

<section class="page-hero">
    <div class="container">
        <h1 class="page-hero__title"><?php wp_title(''); ?></h1>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <article>
                <h2><?php the_title(); ?></h2>
                <?php the_content(); ?>
            </article>
        <?php endwhile; else : ?>
            <p>No content found.</p>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
