<?php
$args = [
    'post_type' => 'locations',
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
        <a href="<?php the_permalink(); ?>" class="location-card">
            <img src="<?php echo esc_url($image); ?>" alt="<?php the_title(); ?>" class="img-fluid">
            <div class="location-card-content">
                <?php the_title(); ?>
            </div>
        </a>
        <?php
    endwhile;
    wp_reset_postdata();
endif;
?>