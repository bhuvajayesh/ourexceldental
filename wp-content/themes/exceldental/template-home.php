<?php
// Template Name: Home
get_header();
?>

<section class="">
    <?php
    $video_mod = get_theme_mod('exceldental_home_banner_video', '');
    $poster_mod = get_theme_mod('exceldental_home_banner_poster', '');
    function exceldental_resolve_media_url($val)
    {
        if (empty($val)) {
            return '';
        }
        if (is_array($val)) {
            if (!empty($val['url'])) {
                return $val['url'];
            }
            if (!empty($val['id'])) {
                $url = wp_get_attachment_url(intval($val['id']));
                if ($url)
                    return $url;
            }
            if (!empty($val[0]))
                return $val[0];
        }
        if (is_numeric($val) && ctype_digit((string) $val)) {
            $url = wp_get_attachment_url(intval($val));
            if ($url)
                return $url;
        }
        if (is_string($val) && preg_match('#^https?://(\d+)$#', $val, $m)) {
            $url = wp_get_attachment_url(intval($m[1]));
            if ($url)
                return $url;
        }
        return $val;
    }

    $video_src = exceldental_resolve_media_url($video_mod);
    $poster = exceldental_resolve_media_url($poster_mod);
    ?>
    <div class="home-banner home-banner--video">
        <?php if ($video_src): ?>
            <video class="home-banner-video" muted playsinline controls preload="metadata" controlsList="nodownload"
                poster="<?php echo esc_url($poster); ?>">
                <source src="<?php echo esc_url($video_src); ?>" type="video/mp4">
            </video>
            <button class="home-banner-play" aria-label="Play video">
                <svg class="icon-play" width="56" height="56" viewBox="0 0 56 56" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <circle cx="28" cy="28" r="28" fill="rgba(0,0,0,0.6)" />
                    <path d="M22 19L38 28L22 37V19Z" fill="white" />
                </svg>
                <svg class="icon-pause" width="56" height="56" viewBox="0 0 56 56" fill="none"
                    xmlns="http://www.w3.org/2000/svg" style="display:none;">
                    <circle cx="28" cy="28" r="28" fill="rgba(0,0,0,0.6)" />
                    <rect x="20" y="18" width="5" height="20" rx="1" fill="white" />
                    <rect x="31" y="18" width="5" height="20" rx="1" fill="white" />
                </svg>
            </button>
        <?php elseif ($poster): ?>
            <img class="home-banner-poster" src="<?php echo esc_url($poster); ?>" alt="">
        <?php endif; ?>
        <div class="home-banner-overlay"></div>
    </div>
</section>

<section class="cpy-120px">
    <div class="container">
        <div class="welcome-section flex-center-gap60">
            <div class="welcome-left">
                <div class="section-small-title">Welcome to Excel Dental</div>
                <h1 class="section-title">Your Trusted Family Dentist in Massachusetts</h1>
                <p class="mb-0">At Excel Dental, we value our patient relationships, making it our priority to deliver
                    gentle compassionate care that you deserve. We work hard to make you feel at ease by providing
                    exceptional patient care in a relaxed, convenient atmosphere. We strive to develop lifelong
                    relationships with our patients by combining the latest dental technology with a professional and
                    compassionate staff. The result is a beautiful, healthy smile that lasts a lifetime.</p>
                <div class="welcome-count-grid">
                    <?php
                    $welcome_count = get_field('home_welcome');
                    if ($welcome_count):
                        ?>
                        <div class="welcome-count">
                            <div class="icon">
                                <img src="<?php echo esc_url($welcome_count['welcome_icon1']['url']); ?>"
                                    alt="<?php echo esc_attr($welcome_count['welcome_text1']); ?>">
                            </div>
                            <div class="count-info">
                                <h2 class="stat-count counter"
                                    data-target="<?php echo esc_attr($welcome_count['welcome_count_text1']); ?>"
                                    data-suffix="+">
                                    0
                                </h2>
                                <p class="stat-title m-0">
                                    <?php echo esc_html($welcome_count['welcome_text1']); ?>
                                </p>
                            </div>
                        </div>
                        <div class="welcome-count">
                            <div class="icon">
                                <img src="<?php echo esc_url($welcome_count['welcome_icon2']['url']); ?>"
                                    alt="<?php echo esc_attr($welcome_count['welcome_text2']); ?>">
                            </div>
                            <div class="count-info">
                                <h2 class="stat-count counter"
                                    data-target="<?php echo esc_attr($welcome_count['welcome_count_text2']); ?>"
                                    data-suffix="+">
                                    0
                                </h2>
                                <p class="stat-title m-0">
                                    <?php echo esc_html($welcome_count['welcome_text2']); ?>
                                </p>
                            </div>
                        </div>
                        <div class="welcome-count">
                            <div class="icon">
                                <img src="<?php echo esc_url($welcome_count['welcome_icon3']['url']); ?>"
                                    alt="<?php echo esc_attr($welcome_count['welcome_text3']); ?>">
                            </div>
                            <div class="count-info">
                                <h2 class="stat-count counter"
                                    data-target="<?php echo esc_attr($welcome_count['welcome_count_text3']); ?>"
                                    data-suffix="+">
                                    0
                                </h2>
                                <p class="stat-title m-0">
                                    <?php echo esc_html($welcome_count['welcome_text3']); ?>
                                </p>
                            </div>
                        </div>
                        <div class="welcome-count">
                            <div class="icon">
                                <img src="<?php echo esc_url($welcome_count['welcome_icon4']['url']); ?>"
                                    alt="<?php echo esc_attr($welcome_count['welcome_text4']); ?>">
                            </div>
                            <div class="count-info">
                                <h2 class="stat-count counter"
                                    data-target="<?php echo esc_attr($welcome_count['welcome_count_text4']); ?>">
                                    0
                                </h2>
                                <p class="stat-title m-0">
                                    <?php echo esc_html($welcome_count['welcome_text4']); ?>
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <a href="" class="default-btn-theme">See More</a>
            </div>
            <div class="welcome-right text-image-fix">
                <?php
                $image = get_field('welcome_pic');
                if ($image):
                    ?>
                    <img class="img-fluid" src="<?php echo esc_url($image['url']); ?>"
                        alt="<?php echo esc_attr($image['alt'] ?: $image['title']); ?>">
                <?php endif; ?>
                <div class="badge-logo">
                    <?php include get_template_directory() . '/template-parts/badge-logo.php'; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="home-service cpy-120px bg-light-linear">
    <div class="container">
        <div class="title-section-head">
            <div class="flex-1">
                <div class="section-small-title">Our Best Dental Services</div>
                <h2 class="section-title">Affordable Dental Care for the Whole Family</h2>
                <p class="mb-0">Get the perfect smile you deserve with our featured services!</p>
            </div>
            <div>
                <a href="#" class="default-btn-theme">All Services</a>
            </div>
        </div>
        <div class="service-list cmt-40px">
            <?php
            $args = [
                'post_type' => 'services',
                'posts_per_page' => 5,
                'post_status' => 'publish',
                'orderby' => 'date',
                'order' => 'ASC'
            ];
            $services = new WP_Query($args);
            if ($services->have_posts()):
                while ($services->have_posts()):
                    $services->the_post();
                    $image = get_the_post_thumbnail_url(get_the_ID(), 'full');
                    ?>
                    <a href="<?php the_permalink(); ?>" class="service-card">
                        <img src="<?php echo esc_url($image); ?>" alt="<?php the_title(); ?>">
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

<section class="excel-dental-difference cpy-120px position-relative">
    <div class="container">
        <div class="dental-difference-row flex-center-gap60">
            <div class="difference-left text-image-fix">
                <?php
                $image = get_field('difference_image1');
                if ($image):
                    ?>
                    <img class="img-fluid" src="<?php echo esc_url($image['url']); ?>"
                        alt="<?php echo esc_attr($image['alt'] ?: $image['title']); ?>">
                <?php endif; ?>
            </div>
            <div class="difference-right flex-1">
                <?php
                $image = get_field('difference_image2');
                if ($image):
                    ?>
                    <img class="img-fluid fix-teeth" src="<?php echo esc_url($image['url']); ?>"
                        alt="<?php echo esc_attr($image['alt'] ?: $image['title']); ?>">
                <?php endif; ?>
                <div class="section-small-title text-light-green">Excel Dental</div>
                <h2 class="section-title text-white">Difference</h2>
                <p class="mb-0 text-white">Relax in our comfortable office while we take care of your smile.</p>
                <ul class="list-with-icon cmt-40px">
                    <li>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/difference-icon1.svg"
                            alt="Icon" class="img-fluid">
                        We are Honest
                    </li>
                    <li>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/difference-icon2.svg"
                            alt="Icon" class="img-fluid">
                        100% Locally Owned and Operated
                    </li>
                    <li>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/difference-icon3.svg"
                            alt="Icon" class="img-fluid">
                        Transparent Pricing
                    </li>
                    <li>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/difference-icon4.svg"
                            alt="Icon" class="img-fluid">
                        Judgement free offices and staff
                    </li>
                    <li>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/difference-icon5.svg"
                            alt="Icon" class="img-fluid">
                        Modern Office
                    </li>
                    <li>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/difference-icon6.svg"
                            alt="Icon" class="img-fluid">
                        Evening hours
                    </li>
                    <li>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/difference-icon7.svg"
                            alt="Icon" class="img-fluid">
                        Financing
                    </li>
                    <li>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/difference-icon8.svg"
                            alt="Icon" class="img-fluid">
                        Thousands of 5 star reviews
                    </li>
                    <li>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/difference-icon9.svg"
                            alt="Icon" class="img-fluid">
                        In Network with Majority of Dental PPO's and MassHealth Plans
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="cpy-120px">
    <div class="container">
        <?php get_template_part('template-parts/welcoming-new-patients'); ?>
    </div>
</section>

<section class="cpy-120px bg-light-linear">
    <div class="container text-center">
        <div class="section-small-title">Visit Us</div>
        <h2 class="section-title mb-0">9 Convenient Locations Across Massachusetts</h2>
        <div class="location-row cmt-40px">
            <?php get_template_part('template-parts/locations-card'); ?>
        </div>
    </div>
</section>

<section class="review-section cpy-80px">
    <div class="container">
        <script type="text/javascript" src="https://birdeye.com/embed/v7/154706230386213/11/987654321301125183528146"
            async></script>
        <div id="bf-revz-widget-987654321301125183528146"></div>
    </div>
</section>

<section class="cpy-120px">
    <div class="container">
        <div class="faqs-section-row flex-center-gap60">
            <div class="flex-1">
                <div class="section-small-title">FAQs</div>
                <h2 class="section-title">Everything you need to know about dental care</h2>
                <p>Find quick answers to common questions about our dental services, procedures, and patient care in our
                    FAQ section.</p>
            </div>
            <div class="faqs-accordion">
                <div class="accordion" id="accordionExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                How can i whiten my teeth at home?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                At-home whitening options include over-the-counter whitening strips, gels, toothpaste,
                                and custom trays provided by your dentist.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                How often should I visit the dentist for preventive care?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Lorem ipsum dolor, sit amet consectetur adipisicing elit. Officiis, veniam qui quos
                                ullam praesentium nesciunt hic harum delectus perspiciatis repudiandae numquam sequi
                                aperiam cupiditate voluptatem, vel tempora, necessitatibus commodi earum.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                What are the signs of gum disease and how can it be prevented?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Lorem ipsum dolor, sit amet consectetur adipisicing elit. Officiis, veniam qui quos
                                ullam praesentium nesciunt hic harum delectus perspiciatis repudiandae numquam sequi
                                aperiam cupiditate voluptatem, vel tempora, necessitatibus commodi earum.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                What are dental fillings and when are they needed?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Lorem ipsum dolor, sit amet consectetur adipisicing elit. Officiis, veniam qui quos
                                ullam praesentium nesciunt hic harum delectus perspiciatis repudiandae numquam sequi
                                aperiam cupiditate voluptatem, vel tempora, necessitatibus commodi earum.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                What is the difference between partial and full dentures?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Lorem ipsum dolor, sit amet consectetur adipisicing elit. Officiis, veniam qui quos
                                ullam praesentium nesciunt hic harum delectus perspiciatis repudiandae numquam sequi
                                aperiam cupiditate voluptatem, vel tempora, necessitatibus commodi earum.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingSix">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                What is a dental crown and why might I need one?
                            </button>
                        </h2>
                        <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Lorem ipsum dolor, sit amet consectetur adipisicing elit. Officiis, veniam qui quos
                                ullam praesentium nesciunt hic harum delectus perspiciatis repudiandae numquam sequi
                                aperiam cupiditate voluptatem, vel tempora, necessitatibus commodi earum.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingSeven">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                                Are restorative dental procedures painful?
                            </button>
                        </h2>
                        <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Lorem ipsum dolor, sit amet consectetur adipisicing elit. Officiis, veniam qui quos
                                ullam praesentium nesciunt hic harum delectus perspiciatis repudiandae numquam sequi
                                aperiam cupiditate voluptatem, vel tempora, necessitatibus commodi earum.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingEight">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                                How can I care for my restorations to ensure they last?
                            </button>
                        </h2>
                        <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                Lorem ipsum dolor, sit amet consectetur adipisicing elit. Officiis, veniam qui quos
                                ullam praesentium nesciunt hic harum delectus perspiciatis repudiandae numquam sequi
                                aperiam cupiditate voluptatem, vel tempora, necessitatibus commodi earum.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<section class="cpy-120px bg-light-linear">
    <div class="container">
        <div class="title-section-head">
            <div class="flex-1">
                <div class="section-small-title">Blogs</div>
                <h2 class="section-title">Check Our Latest Articles</h2>
                <p class="mb-0">We are committed to sustainability. eco-friendly initiatives.</p>
            </div>
            <div>
                <a href="#" class="default-btn-theme">See All</a>
            </div>
        </div>
        <div class="cmt-40px">
            Blog list
        </div>
    </div>
</section>

<?php get_footer(); ?>