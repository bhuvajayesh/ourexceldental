<!DOCTYPE html>
<html lang="en-US" prefix="og: http://ogp.me/ns#">

<head>
    <?php wp_head(); ?>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <title><?php bloginfo('name'); ?> <?php wp_title(); ?>
        <?php if (is_front_page()) {
            echo "| ";
            bloginfo('description');
        } ?>
    </title>
    <link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/assets/images/favicon.ico" />
    <link type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/bootstrap.min.css"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.5.3/build/css/intlTelInput.css">
    <link type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/footer.css" rel="stylesheet">
    <link type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/header.css" rel="stylesheet">
    <link type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/custom-style.css"
        rel="stylesheet">
    <link type="text/css" href="<?php echo get_template_directory_uri(); ?>/assets/css/custom-media.css"
        rel="stylesheet">
</head>

<body>
    <div id="preloader">
        <div id="status"><span></span></div>
    </div>
    <?php wp_body_open(); ?>
    <header class="headermain">
        <div class="site-header" role="banner">
            <div class="header-inner">
                <div class="logo">
                    <a href="<?php echo site_url(); ?>" class="d-inline-block">
                        <?php $logoimg = get_header_image(); ?>
                        <img src="<?php echo $logoimg; ?>" alt="Logo" class="logo-icon">
                    </a>
                </div>

                <button class="toggleButton d-xl-none" aria-label="Toggle menu" aria-expanded="false">
                    <span class="one"></span>
                    <span class="two"></span>
                    <span class="three"></span>
                </button>

                <nav class="primary-navigation custom-nav" role="navigation" aria-label="Primary Navigation">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary_menu',
                        'container' => 'nav',
                        'menu_class' => 'ourexceldental-menu',
                    ));
                    ?>
                </nav>

                <div class="header-actions">
                    <div class="header-dropdown position-relative">
                        <button class="default-btn-theme">
                            Pay Your Bill
                        </button>
                        <div class="header-dropdown-menu">
                            <a href="https://weavebillpay.com/cae4722f" target="_blank">Excel Dental Bridge St.</a>
                            <a href="https://weavebillpay.com/c7d70f4e" target="_blank">Excel Dental Lowell</a>
                            <a href="https://weavebillpay.com/3f595e6c" target="_blank">Excel Dental Billerica</a>
                            <a href="https://weavebillpay.com/24c49713" target="_blank">Excel Dental Methuen</a>
                            <a href="https://weavebillpay.com/13186a06" target="_blank">Excel Dental Haverhill</a>
                            <a href="https://weavebillpay.com/0fe71049" target="_blank">Excel Dental Everett</a>
                            <a href="https://weavebillpay.com/e07487ee" target="_blank">Excel Dental Chelsea</a>
                            <a href="https://weavebillpay.com/4cbcb96c" target="_blank">Excel Dental Lynn</a>
                            <a href="https://weavebillpay.com/243e9f5c" target="_blank">Excel Dental Revere</a>
                        </div>
                    </div>
                    <a href="#" class="default-btn-theme">Book Now</a>
                    <div class="header-dropdown position-relative">
                        <button class="default-btn-theme circle">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12.8184 2.83604C12.8184 2.61466 12.9063 2.40235 13.0629 2.24581C13.2194 2.08927 13.4317 2.00133 13.6531 2.00133C15.8661 2.00376 17.9877 2.88396 19.5526 4.44881C21.1174 6.01366 21.9976 8.13535 22 10.3484C22 10.5698 21.9121 10.7821 21.7555 10.9386C21.599 11.0951 21.3867 11.1831 21.1653 11.1831C20.9439 11.1831 20.7316 11.0951 20.5751 10.9386C20.4186 10.7821 20.3306 10.5698 20.3306 10.3484C20.3286 8.57797 19.6245 6.88064 18.3726 5.62877C17.1208 4.3769 15.4235 3.67273 13.6531 3.67074C13.4317 3.67074 13.2194 3.5828 13.0629 3.42626C12.9063 3.26973 12.8184 3.05741 12.8184 2.83604ZM13.6531 7.00956C14.5386 7.00956 15.3878 7.36133 16.0139 7.98748C16.6401 8.61363 16.9918 9.46287 16.9918 10.3484C16.9918 10.5698 17.0798 10.7821 17.2363 10.9386C17.3929 11.0951 17.6052 11.1831 17.8265 11.1831C18.0479 11.1831 18.2602 11.0951 18.4168 10.9386C18.5733 10.7821 18.6612 10.5698 18.6612 10.3484C18.6599 9.02052 18.1318 7.74743 17.1929 6.80849C16.254 5.86955 14.9809 5.34148 13.6531 5.34015C13.4317 5.34015 13.2194 5.42809 13.0629 5.58463C12.9063 5.74117 12.8184 5.95348 12.8184 6.17486C12.8184 6.39623 12.9063 6.60854 13.0629 6.76508C13.2194 6.92162 13.4317 7.00956 13.6531 7.00956ZM21.2429 15.9735C21.7266 16.4585 21.9983 17.1156 21.9983 17.8006C21.9983 18.4856 21.7266 19.1427 21.2429 19.6278L20.4834 20.5034C13.6472 27.0483 -2.98819 10.4168 3.45564 3.55889L4.41554 2.72419C4.90113 2.25398 5.55233 1.99386 6.22824 2.00011C6.90415 2.00636 7.55043 2.27847 8.02725 2.75758C8.05313 2.78345 9.59981 4.79258 9.59981 4.79258C10.0587 5.27473 10.3142 5.9152 10.3131 6.58086C10.3121 7.24651 10.0545 7.88614 9.59397 8.36679L8.62739 9.58212C9.1623 10.8818 9.94876 12.0631 10.9416 13.0579C11.9344 14.0527 13.114 14.8416 14.4126 15.3791L15.6355 14.4067C16.1162 13.9466 16.7557 13.6893 17.4211 13.6883C18.0866 13.6874 18.7268 13.9429 19.2088 14.4017C19.2088 14.4017 21.2171 15.9476 21.2429 15.9735ZM20.0944 17.1871C20.0944 17.1871 18.097 15.6504 18.0711 15.6245C17.8991 15.454 17.6668 15.3584 17.4246 15.3584C17.1825 15.3584 16.9501 15.454 16.7782 15.6245C16.7556 15.6479 15.0721 16.9893 15.0721 16.9893C14.9586 17.0796 14.8236 17.1388 14.6803 17.161C14.537 17.1833 14.3904 17.1678 14.2549 17.1162C12.5725 16.4898 11.0444 15.5091 9.77412 14.2407C8.5038 12.9722 7.52093 11.4455 6.89207 9.76408C6.83631 9.62674 6.81813 9.47702 6.8394 9.33032C6.86067 9.18362 6.92063 9.04523 7.0131 8.92938C7.0131 8.92938 8.35445 7.24495 8.37699 7.22324C8.54749 7.05128 8.64315 6.81893 8.64315 6.57677C8.64315 6.3346 8.54749 6.10225 8.37699 5.93029C8.35111 5.90525 6.81444 3.90613 6.81444 3.90613C6.63991 3.74963 6.41212 3.66581 6.17778 3.67187C5.94343 3.67792 5.72028 3.77338 5.55406 3.93868L4.59416 4.77339C-0.115175 10.436 14.3008 24.0526 19.263 19.3632L20.0234 18.4867C20.2016 18.3217 20.3087 18.0938 20.3219 17.8513C20.3351 17.6088 20.2536 17.3706 20.0944 17.1871Z"
                                    fill="white" />
                            </svg>
                        </button>
                        <div class="header-dropdown-menu">
                            <a href="tel:+19782888260">Lowell- Bridge Street</a>
                            <a href="tel:+19786772114">Lowell Dental Office</a>
                            <a href="tel:+19783621970">Billerica Dental Office</a>
                            <a href="tel:+19782582377">Methuen Dental Office</a>
                            <a href="tel:+19789146333">Haverhill Dental Office</a>
                            <a href="tel:+16172942600">Everett Dental Office</a>
                            <a href="tel:+16174662277">Chelsea Dental Office</a>
                            <a href="tel:+17816715005">Lynn Dental Office</a>
                            <a href="tel:+1781-757-2488">Revere Dental Office</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>