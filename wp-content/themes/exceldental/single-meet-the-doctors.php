<?php get_header(); ?>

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
        <div class="doctor-detail-wrapper flex-center-gap60">
            <div class="doctor-image">
                <?php the_post_thumbnail('full'); ?>
            </div>
            <div class="doctor-content">
                <h1 class="section-title"><?php the_title(); ?></h1>
                <?php the_content(); ?>
                <?php
                $membership_logo = get_field('membership_logo');
                if ($membership_logo):
                    ?>
                    <div class="doctor-membership-logo cmt-40px">
                        <img src="<?php echo esc_url($membership_logo['url']); ?>"
                            alt="<?php echo esc_attr($membership_logo['alt']); ?>">
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>