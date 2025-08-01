jQuery(".container.bg-light").parent("section").addClass("bg-light");
$(document).ready(function () {
  $("ul li a").click(function () {
    $("li a").removeClass("active");
    $(this).addClass("active");
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const swiper = new Swiper(".swiper", {
    slidesPerView: 1,
    spaceBetween: 30,
    loop: true,
    autoplay: {
      delay: 5000,
      disableOnInteraction: false,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
  });
});

const hubSlider = new Swiper(".swiper-container", {
  slidesPerView: 1,
  spaceBetween: 30,
  loop: true,
  autoplay: {
    delay: 5000,
    disableOnInteraction: false,
  },
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
});

// Hero Image Slideshow
document.addEventListener("DOMContentLoaded", function () {
  const heroImages = [
    "fileadmin/user_upload/hero_image.png",
    "fileadmin/user_upload/group_16.png",
  ];

  let currentImageIndex = 0;
  const heroBackgroundImg = document.querySelector(".hero__background");

  if (heroBackgroundImg) {
    function changeImage() {
      // Start fade out
      heroBackgroundImg.style.opacity = "0.8";

      // Change image and fade in after the fade out transition
      setTimeout(() => {
        currentImageIndex = (currentImageIndex + 1) % heroImages.length;

        // Preload next image
        const nextImage = new Image();
        nextImage.src = heroImages[currentImageIndex];

        nextImage.onload = function () {
          heroBackgroundImg.src = heroImages[currentImageIndex];
          heroBackgroundImg.style.opacity = "1";
        };
      }, 500);
    }

    // Initial setup
    heroBackgroundImg.style.opacity = "1";

    // Start slideshow
    setInterval(changeImage, 5000);
  }
});

// Tab Functionality
document.addEventListener("DOMContentLoaded", function () {
  const tabItems = document.querySelectorAll(".about-tabs__item");
  const tabContents = document.querySelectorAll(".about-content__tab");

  tabItems.forEach((tab) => {
    tab.addEventListener("click", (e) => {
      e.preventDefault();

      // Remove active class from all tabs and contents
      tabItems.forEach((item) => item.classList.remove("active"));
      tabContents.forEach((content) => content.classList.remove("active"));

      // Add active class to clicked tab
      tab.classList.add("active");

      // Show corresponding content
      const tabId = tab.getAttribute("data-tab");
      document.getElementById(tabId).classList.add("active");
    });
  });
});

$(document).ready(function() {
  if (window.location.pathname.includes('/publications') || window.location.pathname.includes('/academics')) {
      $('#mainNav').css('background-color', '#010a35');
  }
});

document.addEventListener("DOMContentLoaded", function () {
  const siteRoot = "http://localhost/rca_website/academics";
  const links = document.querySelectorAll(".rca_sub_header_nav a");

  links.forEach(link => {
      link.addEventListener("click", function (event) {
          const href = link.getAttribute("href");
          if (!href.startsWith("http")) {
              event.preventDefault(); 
              let targetPath = href.startsWith("/") ? href : `/${href}`;
              window.location.href = siteRoot + targetPath;
          }
      });
  });
});

