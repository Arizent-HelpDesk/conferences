/******/ (() => { // webpackBootstrap
/*!*****************************************!*\
  !*** ./src/splash-testimonials/view.js ***!
  \*****************************************/
document.addEventListener("DOMContentLoaded", function () {
  const carouselWrapper = document.querySelector(".splash-testimonial-items-wrapper");
  const slides = document.querySelectorAll(".splash-testimonial-item");
  const prevButton = document.querySelector(".testimonial-arrow-svg-wrapper.back");
  const nextButton = document.querySelector(".testimonial-arrow-svg-wrapper.forward");
  const dots = document.querySelectorAll(".splash-dot");
  let currentIndex = 0;
  let autoPlayInterval;
  const slideCount = slides.length;
  const slideWidth = slides[0].offsetWidth; // Get width of one slide

  // Function to update carousel position
  const updateCarousel = () => {
    const offset = -currentIndex * slideWidth;
    carouselWrapper.style.transform = `translateX(${offset}px)`;
    updateDots();
  };

  // Function to update active dot
  const updateDots = () => {
    dots.forEach((dot, idx) => {
      dot.classList.toggle("active", idx === currentIndex);
    });
  };

  // Function to go to next slide
  const goToNext = () => {
    currentIndex = (currentIndex + 1) % slideCount;
    updateCarousel();
    resetAutoPlay();
  };

  // Function to go to previous slide
  const goToPrevious = () => {
    currentIndex = (currentIndex - 1 + slideCount) % slideCount;
    updateCarousel();
    resetAutoPlay();
  };

  // Click event for next button
  nextButton.addEventListener("click", goToNext);

  // Click event for previous button
  prevButton.addEventListener("click", goToPrevious);

  // Click event for dots
  dots.forEach((dot, index) => {
    dot.addEventListener("click", () => {
      currentIndex = index;
      updateCarousel();
      resetAutoPlay();
    });
  });

  // Auto-play function
  const startAutoPlay = () => {
    autoPlayInterval = setInterval(goToNext, 5000);
  };

  // Reset auto-play on user interaction
  const resetAutoPlay = () => {
    clearInterval(autoPlayInterval);
    startAutoPlay();
  };

  // Initialize the carousel
  updateCarousel();
  startAutoPlay();

  // Update slide width on window resize
  window.addEventListener("resize", () => {
    const newWidth = slides[0].offsetWidth;
    carouselWrapper.style.transform = `translateX(${-currentIndex * newWidth}px)`;
  });
});
/******/ })()
;
//# sourceMappingURL=view.js.map