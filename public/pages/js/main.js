document.addEventListener("DOMContentLoaded", function () {
  const accordionItems = document.querySelectorAll(".accordion-item");

  accordionItems.forEach((item, index) => {
    const header = item.querySelector(".accordion-header");
    const content = item.querySelector(".accordion-content");

    // Add transition property to accordion content
    content.style.transition = "height 0.3s ease";

    const toggleAccordion = () => {
      const isActive = item.classList.contains("active");

      if (!isActive) {
        // Case 1: When a closed accordion item is clicked
        closeOtherAccordions();
        closeAccordion();
        setTimeout(openAccordion, 0); // Delay opening to prevent overlap
      } else {
        // Case 2: When an open accordion item is clicked
        closeAccordion();
        setTimeout(openOtherAccordions, 0); // Delay opening to prevent overlap
      }
    };

    const closeOtherAccordions = () => {
      accordionItems.forEach((accItem) => {
        if (accItem !== item && accItem.classList.contains("active")) {
          accItem.classList.remove("active");
          accItem.querySelector(".accordion-content").classList.remove("open", "pt-[18px]");
        }
      });
    };

    const closeAccordion = () => {
      item.classList.remove("active");
      content.classList.remove("open", "pt-[18px]");
    };

    const openAccordion = () => {
      item.classList.add("active");
      content.classList.add("open", "pt-[18px]");
    };

    const openOtherAccordions = () => {
      accordionItems.forEach((accItem) => {
        if (accItem !== item && !accItem.classList.contains("active")) {
          accItem.classList.add("active");
          accItem.querySelector(".accordion-content").classList.add("open", "pt-[18px]");
        }
      });
    };

    header.addEventListener("click", toggleAccordion);

    if (index === 0) {
      // Open the first accordion item by default
      openAccordion();
    }
  });
});

// <!-- Carousel Script -->
document.addEventListener("DOMContentLoaded", function () {
  const carouselContainer = document.getElementById("carousel_container");
  const leftButton = document.getElementById("carousel_left_button");
  const rightButton = document.getElementById("carousel_right_button");
  const scrollDistance = 320; // Adjust as needed
  let scrollPosition = 0;

  leftButton.addEventListener("click", function () {
    scrollPosition -= scrollDistance;
    if (scrollPosition < 0) {
      scrollPosition = 0;
    }
    carouselContainer.scrollTo({
      left: scrollPosition,
      behavior: "smooth"
    });
  });

  rightButton.addEventListener("click", function () {
    scrollPosition += scrollDistance;
    if (scrollPosition > carouselContainer.scrollWidth - carouselContainer.clientWidth) {
      scrollPosition = carouselContainer.scrollWidth - carouselContainer.clientWidth;
    }
    carouselContainer.scrollTo({
      left: scrollPosition,
      behavior: "smooth"
    });
  });
});