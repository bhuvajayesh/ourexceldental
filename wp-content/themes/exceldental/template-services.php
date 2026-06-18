<?php
// Template Name: Services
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

<section class="cpy-80px bg-light">
    <div class="container">
        <div class="service-list">
            <?php
            $args = [
                'post_type' => 'services',
                'posts_per_page' => -1,
                'meta_query' => [
                    [
                        'key' => 'show_on_services_listing',
                        'value' => '1',
                        'compare' => '='
                    ]
                ]
            ];
            $services = new WP_Query($args);
            if ($services->have_posts()):
                while ($services->have_posts()):
                    $services->the_post();
                    ?>
                    <a href="<?php the_permalink(); ?>" class="service-card">
                        <?php the_post_thumbnail('full'); ?>
                        <div class="service-content">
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

<section class="cpy-120px">
    <div class="container">
        <div class="flex-center-gap60">
            <div class="flex-1">
                <div class="section-small-title">Excel Dental</div>
                <h2 class="section-title">Emergency Dental Treatment</h2>
                <p class="mb-0">If you have a life-threatening or severe injury, call 911 or go directly to
                    the nearest hospital emergency room. We can treat a variety of traumatic dental injuries, including
                    teeth that have been chipped, moved, or knocked out entirely. Please call our office for assistance.
                </p>
            </div>
            <div class="text-image-fix">
                <?php
                $image = get_field('emergency_pic');
                if ($image):
                    ?>
                    <img class="img-fluid" src="<?php echo esc_url($image['url']); ?>"
                        alt="<?php echo esc_attr($image['alt'] ?: $image['title']); ?>">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>