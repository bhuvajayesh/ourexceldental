// preloader
jQuery(window).on("load", function () {
  jQuery("#status").fadeOut();
  jQuery("#preloader").fadeOut("slow");
});

// Header Fix
$(window).scroll(function () {
  if ($(this).scrollTop() > 50) {
    $(".header").addClass("header-fixed");
  } else {
    $(".header").removeClass("header-fixed");
  }
});

// arrow appear and scroll to top
$(window).on("scroll", function () {
  if ($(this).scrollTop() > 500) {
    $(".scroll-top-arrow").fadeIn("slow");
  } else {
    $(".scroll-top-arrow").fadeOut("slow");
  }
});
$(document).on("click", ".scroll-top-arrow", function () {
  $("html, body").animate({ scrollTop: 0 }, 800);

  return false;
});

// Toggle hide/show
$(document).ready(function () {
  $(".toggleButton").click(function () {
    $(".custom-nav").toggleClass("menu-open");
  });
});

// Banner video play/pause
jQuery(document).ready(function ($) {
  var $banner = $(document).find(".home-banner");
  var $video = $banner.find("video.home-banner-video");
  var $btn = $banner.find(".home-banner-play");

  if (!$video.length || !$btn.length) return;

  function updateState(isPlaying) {
    if (isPlaying) {
      $banner.addClass("playing");
      $btn.attr("aria-label", "Pause video");
      $btn.find(".icon-play").hide();
      $btn.find(".icon-pause").show();
    } else {
      $banner.removeClass("playing");
      $btn.attr("aria-label", "Play video");
      $btn.find(".icon-play").show();
      $btn.find(".icon-pause").hide();
    }
  }

  // Start muted by default but do not autoplay; clicking will play
  $btn.on("click", function (e) {
    e.preventDefault();
    if ($video.get(0).paused) {
      $video.get(0).play();
      updateState(true);
    } else {
      $video.get(0).pause();
      updateState(false);
    }
  });

  // Sync state when video ends or is paused via controls
  $video.on("pause", function () {
    updateState(false);
  });
  $video.on("play", function () {
    updateState(true);
  });
});

// Start count animation after preloader fades out
$(window).on("load", function () {
  $("#preloader").fadeOut(500);
});

// Welcome Count
document.addEventListener("DOMContentLoaded", () => {
  const counters = document.querySelectorAll(".counter");
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const counter = entry.target;
        const target = parseFloat(counter.dataset.target);
        const suffix = counter.dataset.suffix || "";
        let current = 0;
        const increment = target / 80;
        const updateCounter = () => {
          current += increment;
          if (current < target) {
            if (target % 1 !== 0) {
              counter.innerText = current.toFixed(1) + suffix;
            } else {
              counter.innerText = Math.ceil(current).toLocaleString() + suffix;
            }
            requestAnimationFrame(updateCounter);
          } else {
            counter.innerText = target.toLocaleString() + suffix;
          }
        };
        updateCounter();
        observer.unobserve(counter);
      });
    },
    {
      threshold: 0.5,
    },
  );
  counters.forEach((counter) => observer.observe(counter));
});
