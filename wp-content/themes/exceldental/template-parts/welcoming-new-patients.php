<div class="new-patients-section">
    <div class="new-patients-left">
        <div class="section-small-title text-light-green">Welcoming</div>
        <h2 class="section-title text-white">New Patient Special – Exam, X-Rays & Cleaning for $99</h2>
        <p class="mb-0 text-white">We’re proud to always welcome patients into our practices. Whether you’re new
            to town, need to restart your dental care, or are looking for a more convenient dentist, our New
            Patient Offer is a great introduction to our practice. New patients receive an exam, all necessary
            x-rays, a cleaning, and a personalized treatment plan for $99.</p>
        <div class="cmt-40px flex-center-gap24">
            <a href="" class="default-btn-theme">New Patients</a>
            <a href="" class="link-btn-theme text-white">Patient Must be free of Gum Disease</a>
        </div>
    </div>
    <div class="new-patients-info">
        <h2 class="text-light-green"><small>$</small>99</h2>
        <ul>
            <li>Exam</li>
            <li>X-Rays</li>
            <li>Cleanings</li>
            <li>Treatment Plan</li>
        </ul>
    </div>
    <?php
    $image = get_field('new_patients_pic');
    if ($image):
        ?>
        <img class="img-fluid new-patients-pic" src="<?php echo esc_url($image['url']); ?>"
            alt="<?php echo esc_attr($image['alt'] ?: $image['title']); ?>">
    <?php endif; ?>
</div>