<?php
// Template Name: Meet The Doctors
get_header();
?>

<?php get_template_part('template-parts/inner-banner'); ?>
<section class="bg-white">
    <div class="container">
        <nav class="inner-banner-breadcrumbs" aria-label="Breadcrumb">
            <a href="<?php echo site_url(); ?>">Home</a>
            <span class="sep"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/nav-arrow-right.svg"
                    alt=""></span>
            <a class="no-click-breadcrumbs" href="#">About</a>
            <span class="sep"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/nav-arrow-right.svg"
                    alt=""></span>
            <span><?php the_title(); ?></span>
        </nav>
    </div>
</section>

<section class="cpy-80px bg-light">
    <div class="container">
        <div class="text-center">
            <div class="section-small-title">Patient</div>
            <h1 class="section-title">Meet The Doctors</h1>
            <p class="mb-0">All professionals at Excel Dental maintain the highest levels of accreditation and pursue
                ongoing education to stay abreast of the latest trends in the medical field. Read on to learn more
                <br class="d-none d-xxl-block" /> about our staff’s experience and training.
            </p>
        </div>
        <div class="doctors-list cmt-40px">
            <?php
            $args = [
                'post_type' => 'meet-the-doctors',
                'posts_per_page' => -1,
                'post_status' => 'publish',
                'orderby' => 'date',
                'order' => 'ASC'
            ];
            $locations = new WP_Query($args);
            if ($locations->have_posts()):
                while ($locations->have_posts()):
                    $locations->the_post();
                    $image = get_the_post_thumbnail_url(get_the_ID(), 'full');
                    ?>
                    <a href="<?php the_permalink(); ?>" class="doctors-card">
                        <img src="<?php echo esc_url($image); ?>" alt="<?php the_title(); ?>" class="img-fluid">
                        <div class="doctors-content">
                            <h2><?php the_title(); ?></h2>
                            <p><?php echo get_the_excerpt(); ?></p>
                        </div>
                    </a>
                    <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
</section>

<section class="cpy-80px">
    <div class="container">
        <?php get_template_part('template-parts/welcoming-new-patients'); ?>
    </div>
</section>

<?php get_footer(); ?>