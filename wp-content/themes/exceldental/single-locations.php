<?php get_header(); ?>

<?php get_template_part('template-parts/inner-banner'); ?>
<section class="bg-white">
    <div class="container">
        <nav class="inner-banner-breadcrumbs" aria-label="Breadcrumb">
            <a href="<?php echo site_url(); ?>">Home</a>
            <span class="sep"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/nav-arrow-right.svg"
                    alt=""></span>
            <a href="<?php echo site_url(); ?>/locations">Locations</a>
            <span class="sep"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/nav-arrow-right.svg"
                    alt=""></span>
            <span><?php the_title(); ?></span>
        </nav>
    </div>
</section>

<section class="location-detail-hero cpy-80px bg-light">
    <div class="container">
        <div class="row align-items-center">
            <?php
            $hero = get_field('hero_section');
            ?>
            <div class="col-lg-6">
                <h1 class="section-title mb-4">
                    <?php echo wp_kses_post($hero['title']); ?>
                </h1>
                <div class="location-description mb-4">
                    <?php echo wpautop($hero['description'] ?? ''); ?>
                </div>
                <?php if (!empty($hero['address'])): ?>
                    <div class="d-flex align-items-center mb-3">
                        <span class="me-3">
                            <i class="fas fa-map-marker-alt"></i>
                        </span>
                        <span><?php echo esc_html($hero['address']); ?></span>
                    </div>
                <?php endif; ?>
                <?php if (!empty($hero['phone_number_1'])): ?>
                    <div class="d-flex align-items-center mb-3">
                        <span class="me-3">
                            <i class="fas fa-phone"></i>
                        </span>
                        <a
                            href="tel:<?php echo esc_html($hero['phone_number_1']); ?>"><?php echo esc_html($hero['phone_number_1']); ?></a>
                    </div>
                <?php endif; ?>
                <?php if (!empty($hero['fax_number'])): ?>
                    <div class="d-flex align-items-center mb-3">
                        <span class="me-3">
                            <i class="fas fa-fax"></i>
                        </span>
                        <span><?php echo esc_html($hero['fax_number']); ?></span>
                    </div>
                <?php endif; ?>
                <?php if (!empty($hero['email_address'])): ?>
                    <div class="d-flex align-items-center mb-4">
                        <span class="me-3">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <a
                            href="mailto:<?php echo esc_html($hero['email_address']); ?>"><?php echo esc_html($hero['email_address']); ?></a>
                    </div>
                <?php endif; ?>
                <?php
                $rating = !empty($hero['rating']) ? floatval($hero['rating']) : 0;
                ?>
                <div class="location-rating d-flex align-items-center gap-2 mb-4">
                    <div class="rating-stars">
                        <?php
                        for ($i = 1; $i <= 5; $i++) {
                            if ($rating >= $i) {
                                // Full Star
                                echo '<i class="fas fa-star"></i>';
                            } elseif ($rating >= ($i - 0.5)) {
                                // Half Star
                                echo '<i class="fas fa-star-half-alt"></i>';
                            } else {
                                // Empty Star
                                echo '<i class="far fa-star"></i>';
                            }
                        }
                        ?>
                    </div>
                    <span class="rating-number">
                        <?php echo esc_html($hero['rating']); ?>
                    </span>
                    <span class="reviews-count">
                        (<?php echo esc_html($hero['reviews_count']); ?> reviews)
                    </span>
                </div>
                <div class="d-flex gap-3">
                    <?php
                    $book_now = $hero['book_now_url'];
                    if (!empty($book_now)): ?>
                        <a href="<?php echo esc_url($book_now['url']); ?>"
                            target="<?php echo esc_attr($book_now['target'] ?: '_self'); ?>" class="default-btn-theme">
                            <?php echo esc_html($book_now['title']); ?>
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($hero['call_us_url'])): ?>
                        <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $hero['call_us_url']); ?>"
                            class="btn btn-outline-primary">
                            Call Us
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-6">
                <?php if (!empty($hero['hero_image'])): ?>
                    <img src="<?php echo esc_url($hero['hero_image']['url']); ?>"
                        alt="<?php echo esc_attr(!empty($hero['hero_image']['alt']) ? $hero['hero_image']['alt'] : get_the_title()); ?>"
                        class="img-fluid">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="office-gallery-section cpy-80px">
    <div class="container">
        <?php
        $gallery = get_field('office_gallery_section');
        ?>
        <div class="text-center mb-5">

            <?php if (!empty($gallery['title'])): ?>
                <h2 class="section-title">
                    <?php echo esc_html($gallery['title']); ?>
                </h2>
            <?php endif; ?>

            <?php if (!empty($gallery['description_1'])): ?>
                <p>
                    <?php echo nl2br(esc_html($gallery['description_1'])); ?>
                </p>
            <?php endif; ?>

            <?php if (!empty($gallery['description_2'])): ?>
                <p>
                    <?php echo nl2br(esc_html($gallery['description_2'])); ?>
                </p>
            <?php endif; ?>

        </div>

        <div class="row g-4">

            <?php
            for ($i = 1; $i <= 10; $i++):

                if (!empty($gallery['gallery_image_' . $i])):

                    $image = $gallery['gallery_image_' . $i];
                    ?>

                    <div class="col-lg-4 col-md-6">
                        <img src="<?php echo esc_url($image['url']); ?>"
                            alt="<?php echo esc_attr($image['alt'] ?: get_the_title()); ?>" class="img-fluid rounded-4 w-100">
                    </div>

                    <?php
                endif;

            endfor;
            ?>

        </div>
    </div>
</section>

<section class="services-section cpy-80px">
    <div class="container">
        <?php
        $services_section = get_field('our_best_dental_services');
        ?>
        <div class="text-center mb-5">
            <?php if (!empty($services_section['small_title'])): ?>
                <div class="section-small-title">
                    <?php echo esc_html($services_section['small_title']); ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($services_section['title'])): ?>
                <h2 class="section-title">
                    <?php echo esc_html($services_section['title']); ?>
                </h2>
            <?php endif; ?>
            <?php if (!empty($services_section['description_1'])): ?>
                <p>
                    <?php echo esc_html($services_section['description_1']); ?>
                </p>
            <?php endif; ?>
            <?php if (!empty($services_section['description_2'])): ?>
                <p>
                    <?php echo esc_html($services_section['description_2']); ?>
                </p>
            <?php endif; ?>

        </div>
        <div class="row g-3">

            <?php

            $args = [
                'post_type' => 'services',
                'posts_per_page' => -1,
                'meta_query' => [
                    [
                        'key' => 'show_on_location_detail',
                        'value' => '1',
                        'compare' => '='
                    ]
                ],
                'meta_key' => 'location_order',
                'orderby' => 'meta_value_num',
                'order' => 'ASC'
            ];

            $services = new WP_Query($args);

            if ($services->have_posts()):

                while ($services->have_posts()):
                    $services->the_post();

                    $service_icon = get_field('service_icon');
                    ?>

                    <div class="col-lg-3 col-md-6">

                        <a href="<?php the_permalink(); ?>" class="service-card d-block">

                            <?php if (!empty($service_icon)): ?>
                                <div class="service-icon">
                                    <img src="<?php echo esc_url($service_icon['url']); ?>"
                                        alt="<?php echo esc_attr($service_icon['alt']); ?>">
                                </div>
                            <?php endif; ?>

                            <h3>
                                <?php the_title(); ?>
                            </h3>

                            <p>
                                <?php echo wp_trim_words(get_the_excerpt(), 18); ?>
                            </p>

                        </a>

                    </div>

                    <?php
                endwhile;

                wp_reset_postdata();

            endif;
            ?>

        </div>

    </div>
</section>

<section class="location-cta-section py-5">
    <div class="container">
        <?php
        $cta = get_field('cta_section');
        ?>
        <div class="row g-4">

            <!-- Appointment Card -->
            <div class="col-lg-6">

                <div class="cta-card position-relative overflow-hidden rounded-4 h-100">

                    <?php if (!empty($cta['appointment_image'])): ?>
                        <img src="<?php echo esc_url($cta['appointment_image']['url']); ?>"
                            alt="<?php echo esc_attr($cta['appointment_image']['alt']); ?>"
                            class="w-100 h-100 object-fit-cover position-absolute top-0 start-0">
                    <?php endif; ?>

                    <div class="cta-overlay appointment-overlay"></div>

                    <div class="position-relative z-1 p-5 text-white">

                        <?php if (!empty($cta['appointment_title'])): ?>
                            <h2 class="mb-3">
                                <?php echo esc_html($cta['appointment_title']); ?>
                            </h2>
                        <?php endif; ?>

                        <?php if (!empty($cta['appointment_description'])): ?>
                            <p class="mb-4">
                                <?php echo esc_html($cta['appointment_description']); ?>
                            </p>
                        <?php endif; ?>

                        <?php
                        $appointment_btn = $cta['appointment_button'] ?? '';
                        if (!empty($appointment_btn)):
                            ?>
                            <a href="<?php echo esc_url($appointment_btn['url']); ?>"
                                target="<?php echo esc_attr($appointment_btn['target'] ?: '_self'); ?>"
                                class="btn btn-light rounded-pill px-4">
                                <?php echo esc_html($appointment_btn['title']); ?>
                            </a>
                        <?php endif; ?>

                    </div>

                </div>

            </div>

            <!-- Registration Card -->
            <div class="col-lg-6">

                <div class="cta-card position-relative overflow-hidden rounded-4 h-100">

                    <?php if (!empty($cta['registration_image'])): ?>
                        <img src="<?php echo esc_url($cta['registration_image']['url']); ?>"
                            alt="<?php echo esc_attr($cta['registration_image']['alt']); ?>"
                            class="w-100 h-100 object-fit-cover position-absolute top-0 start-0">
                    <?php endif; ?>

                    <div class="cta-overlay registration-overlay"></div>

                    <div class="position-relative z-1 p-5 text-white">

                        <?php if (!empty($cta['registration_title'])): ?>
                            <h2 class="mb-3">
                                <?php echo esc_html($cta['registration_title']); ?>
                            </h2>
                        <?php endif; ?>

                        <?php if (!empty($cta['registration_description'])): ?>
                            <p class="mb-4">
                                <?php echo esc_html($cta['registration_description']); ?>
                            </p>
                        <?php endif; ?>

                        <div class="d-flex align-items-center gap-3 flex-wrap">

                            <?php
                            $register_btn = $cta['registration_button'] ?? '';

                            if (!empty($register_btn)):
                                ?>
                                <a href="<?php echo esc_url($register_btn['url']); ?>"
                                    target="<?php echo esc_attr($register_btn['target'] ?: '_self'); ?>"
                                    class="btn btn-light rounded-pill px-4">
                                    <?php echo esc_html($register_btn['title']); ?>
                                </a>
                            <?php endif; ?>

                            <span class="fw-bold">OR</span>

                            <?php
                            $pdf_btn = $cta['pdf_button'] ?? '';

                            if (!empty($pdf_btn)):
                                ?>
                                <a href="<?php echo esc_url($pdf_btn['url']); ?>"
                                    target="<?php echo esc_attr($pdf_btn['target'] ?: '_self'); ?>"
                                    class="btn btn-outline-light rounded-pill px-4">
                                    <?php echo esc_html($pdf_btn['title']); ?>
                                </a>
                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
</section>

<section class="finance-section py-5">

    <div class="container">
        <?php
        $finance = get_field('finance_section');
        if (!empty($finance)):
            ?>
            <div class="row align-items-center">

                <!-- Left Content -->
                <div class="col-lg-4">

                    <?php if (!empty($finance['small_title'])): ?>
                        <span class="finance-small-title d-block mb-2">
                            <?php echo esc_html($finance['small_title']); ?>
                        </span>
                    <?php endif; ?>

                    <?php if (!empty($finance['section_title'])): ?>
                        <h2 class="finance-title mb-3">
                            <?php echo esc_html($finance['section_title']); ?>
                        </h2>
                    <?php endif; ?>

                    <?php if (!empty($finance['description'])): ?>
                        <p class="finance-description mb-4">
                            <?php echo esc_html($finance['description']); ?>
                        </p>
                    <?php endif; ?>

                    <?php
                    $apply_button = $finance['apply_button'];

                    if (!empty($apply_button)):
                        ?>
                        <a href="<?php echo esc_url($apply_button['url']); ?>"
                            target="<?php echo esc_attr($apply_button['target'] ?: '_self'); ?>" class="btn btn-primary">

                            <?php echo esc_html($apply_button['title']); ?>

                        </a>
                    <?php endif; ?>

                </div>

                <!-- Center Image -->
                <div class="col-lg-4 text-center">

                    <?php if (!empty($finance['patient_image'])): ?>

                        <img src="<?php echo esc_url($finance['patient_image']['url']); ?>"
                            alt="<?php echo esc_attr($finance['patient_image']['alt']); ?>" class="img-fluid">

                    <?php endif; ?>

                </div>

                <!-- Right Content -->
                <div class="col-lg-4 text-center">

                    <?php if (!empty($finance['provider_logo'])): ?>

                        <img src="<?php echo esc_url($finance['provider_logo']['url']); ?>"
                            alt="<?php echo esc_attr($finance['provider_logo']['alt']); ?>" class="img-fluid mb-4">

                    <?php endif; ?>

                    <?php if (!empty($finance['provider_description'])): ?>

                        <p class="provider-description mb-0">
                            <?php echo esc_html($finance['provider_description']); ?>
                        </p>

                    <?php endif; ?>

                </div>

            </div>
        <?php endif; ?>
    </div>

</section>



<section class="pay-later-section">

    <div class="container">
        <?php
        $pay_later = get_field('pay_later_section');

        if (!empty($pay_later)):
            ?>
            <div class="row align-items-center">

                <div class="col-lg-6">

                    <?php if (!empty($pay_later['title'])): ?>
                        <h2>
                            <?php echo esc_html($pay_later['title']); ?>
                        </h2>
                    <?php endif; ?>

                    <?php if (!empty($pay_later['description'])): ?>
                        <p>
                            <?php echo esc_html($pay_later['description']); ?>
                        </p>
                    <?php endif; ?>

                    <?php
                    if (!empty($pay_later['apply_button'])):
                        $button = $pay_later['apply_button'];
                        ?>
                        <a href="<?php echo esc_url($button['url']); ?>"
                            target="<?php echo esc_attr($button['target'] ?: '_self'); ?>" class="btn btn-primary">

                            <?php echo esc_html($button['title']); ?>

                        </a>
                    <?php endif; ?>

                </div>

                <div class="col-lg-6 text-end">

                    <?php if (!empty($pay_later['pay_later_image'])): ?>

                        <img src="<?php echo esc_url($pay_later['pay_later_image']['url']); ?>"
                            alt="<?php echo esc_attr($pay_later['pay_later_image']['alt']); ?>" class="img-fluid">

                    <?php endif; ?>

                </div>

            </div>
        <?php endif; ?>
    </div>

</section>




<section class="facilities-section py-5">

    <div class="container">
        <?php
        $facilities = get_field('facilities_section');

        if (!empty($facilities)):
            ?>

            <div class="row align-items-center">

                <!-- Left Image -->
                <div class="col-lg-6 position-relative">

                    <?php if (!empty($facilities['main_image'])): ?>
                        <img src="<?php echo esc_url($facilities['main_image']['url']); ?>"
                            alt="<?php echo esc_attr($facilities['main_image']['alt']); ?>" class="img-fluid rounded">
                    <?php endif; ?>

                </div>

                <!-- Right Content -->
                <div class="col-lg-6">

                    <?php if (!empty($facilities['small_title'])): ?>
                        <span class="small-title">
                            <?php echo esc_html($facilities['small_title']); ?>
                        </span>
                    <?php endif; ?>

                    <?php if (!empty($facilities['main_title'])): ?>
                        <h2 class="section-title mb-4">
                            <?php echo esc_html($facilities['main_title']); ?>
                        </h2>
                    <?php endif; ?>

                    <div class="row g-3">

                        <?php for ($i = 1; $i <= 6; $i++): ?>

                            <?php
                            $title = $facilities["equipment_{$i}_title"] ?? '';
                            $image = $facilities["equipment_{$i}_image"] ?? '';
                            ?>

                            <?php if (!empty($title)): ?>

                                <div class="col-md-6">

                                    <div class="equipment-item d-flex align-items-center">

                                        <?php if (!empty($image)): ?>
                                            <img src="<?php echo esc_url($image['url']); ?>"
                                                alt="<?php echo esc_attr($image['alt']); ?>" width="60" height="60">
                                        <?php endif; ?>

                                        <span class="ms-3">
                                            <?php echo esc_html($title); ?>
                                        </span>

                                    </div>

                                </div>

                            <?php endif; ?>

                        <?php endfor; ?>

                    </div>

                </div>

            </div>
        <?php endif; ?>
    </div>

</section>



<section class="map-hours-section py-5">

    <div class="container">
        <?php
        $map_hours = get_field('map_hours_section');

        if (!empty($map_hours)):
            ?>
            <div class="row">

                <div class="col-lg-8">

                    <?php if (!empty($map_hours['map_embed'])): ?>

                        <div class="map-wrapper">

                            <?php echo $map_hours['map_embed']; ?>

                        </div>

                    <?php endif; ?>

                </div>

                <div class="col-lg-4">

                    <div class="hours-box">

                        <h3>Open Hours</h3>

                        <ul class="hours-list">

                            <li>
                                <span>Monday</span>
                                <span><?php echo esc_html($map_hours['monday_hours']); ?></span>
                            </li>

                            <li>
                                <span>Tuesday</span>
                                <span><?php echo esc_html($map_hours['tuesday_hours']); ?></span>
                            </li>

                            <li>
                                <span>Wednesday</span>
                                <span><?php echo esc_html($map_hours['wednesday_hours']); ?></span>
                            </li>

                            <li>
                                <span>Thursday</span>
                                <span><?php echo esc_html($map_hours['thursday_hours']); ?></span>
                            </li>

                            <li>
                                <span>Friday</span>
                                <span><?php echo esc_html($map_hours['friday_hours']); ?></span>
                            </li>

                            <li>
                                <span>Saturday</span>
                                <span><?php echo esc_html($map_hours['saturday_hours']); ?></span>
                            </li>

                            <li>
                                <span>Sunday</span>
                                <span><?php echo esc_html($map_hours['sunday_hours']); ?></span>
                            </li>

                        </ul>

                        <?php if (!empty($map_hours['bottom_note'])): ?>

                            <div class="hours-note">

                                <?php echo esc_html($map_hours['bottom_note']); ?>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        <?php endif; ?>
    </div>

</section>

<section class="review-section cpy-80px">
    <div class="container">
        <script type="text/javascript" src="https://birdeye.com/embed/v7/154706230386213/11/987654321301125183528146"
            async></script>
        <div id="bf-revz-widget-987654321301125183528146"></div>
    </div>
</section>



<section class="faq-section py-5">

    <div class="container">
        <?php
        $faq = get_field('faq_section');

        if (!empty($faq)):
            ?>
            <div class="row">

                <div class="col-lg-4">

                    <?php if (!empty($faq['small_title'])): ?>
                        <span><?php echo esc_html($faq['small_title']); ?></span>
                    <?php endif; ?>

                    <?php if (!empty($faq['main_title'])): ?>
                        <h2><?php echo nl2br(esc_html($faq['main_title'])); ?></h2>
                    <?php endif; ?>

                    <?php if (!empty($faq['description'])): ?>
                        <p><?php echo esc_html($faq['description']); ?></p>
                    <?php endif; ?>

                    <?php
                    if (!empty($faq['button'])):
                        $button = $faq['button'];
                        ?>
                        <a href="<?php echo esc_url($button['url']); ?>"
                            target="<?php echo esc_attr($button['target'] ?: '_self'); ?>" class="btn btn-primary">
                            <?php echo esc_html($button['title']); ?>
                        </a>
                    <?php endif; ?>

                </div>

                <div class="col-lg-8">

                    <?php

                    $faq_query = new WP_Query([
                        'post_type' => 'faq',
                        'posts_per_page' => -1,
                        'post_status' => 'publish',
                        'order' => 'ASC'
                    ]);

                    if ($faq_query->have_posts()):
                        ?>

                        <div class="accordion" id="faqAccordion">

                            <?php
                            $count = 1;

                            while ($faq_query->have_posts()):
                                $faq_query->the_post();
                                ?>

                                <div class="accordion-item">

                                    <h2 class="accordion-header">

                                        <button class="accordion-button <?php echo ($count > 1) ? 'collapsed' : ''; ?>"
                                            type="button" data-bs-toggle="collapse" data-bs-target="#faq-<?php the_ID(); ?>">

                                            <?php the_title(); ?>

                                        </button>

                                    </h2>

                                    <div id="faq-<?php the_ID(); ?>"
                                        class="accordion-collapse collapse <?php echo ($count == 1) ? 'show' : ''; ?>"
                                        data-bs-parent="#faqAccordion">

                                        <div class="accordion-body">

                                            <?php echo wp_kses_post(get_field('faq_details')['answer']); ?>

                                        </div>

                                    </div>

                                </div>

                                <?php
                                $count++;
                            endwhile;

                            wp_reset_postdata();
                            ?>

                        </div>

                        <?php
                    endif;

                    wp_reset_postdata();
                    ?>

                </div>

            </div>

        <?php endif; ?>
    </div>

</section>


<?php get_footer(); ?>