<?php
// Template Name: locations
get_header();
?>

<?php get_template_part('template-parts/inner-banner'); ?>
<section class="bg-white">
    <div class="container">
        <nav class="inner-banner-breadcrumbs" aria-label="Breadcrumb">
            <a href="<?php echo site_url(); ?>">Home</a>
            <span class="sep"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/nav-arrow-right.svg"
                    alt=""></span>
            <span><?php the_title(); ?></span>
        </nav>
    </div>
</section>

<section class="cpy-80px bg-light-linear">
    <div class="container text-center">
        <div class="location-row">
            <?php get_template_part('template-parts/locations-card'); ?>
        </div>
    </div>
</section>


<?php get_footer(); ?>