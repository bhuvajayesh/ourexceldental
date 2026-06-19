<?php
// Template Name: Patients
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
            <h1 class="section-title">New Patients Resources</h1>
            <p class="mb-0">Your first visit to Excel Dental establishes a vital foundation for our relationship with
                you. During the first visit, we make sure to obtain important background information, like your medical
                history, and give you time to get to know your doctor. To understand what to expect for your first visit
                to our practice, please read through this page. You’ll find all the practical information you need, such
                as a map and directions to our office, practice hours, payment policies and more. There’s also
                background information about our committed staff and our first visit procedures. You can even save some
                time at your first visit by printing out and completing the patient forms in advance of your
                appointment.</p>
            <div class="cmt-40px">
                <a href="" class="default-btn-theme">New Patient Registration</a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>