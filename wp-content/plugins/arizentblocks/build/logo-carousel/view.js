/******/ (() => { // webpackBootstrap
/*!***********************************!*\
  !*** ./src/logo-carousel/view.js ***!
  \***********************************/
document.addEventListener('DOMContentLoaded', function () {
  var logoWrappers = document.querySelectorAll(".logos");
  logoWrappers.forEach(wrapper => {
    let slide = wrapper.querySelector(".logos-slide");
    let logos = Array.from(slide.children);
    let logoWidth = logos[0].offsetWidth + 40; // Image width + spacing
    let wrapperWidth = wrapper.offsetWidth;
    let numClones = Math.ceil(wrapperWidth / logoWidth); // Ensures the loop remains continuous

    // Clone necessary items to fill space
    for (let i = 0; i < numClones; i++) {
      let clone = logos[i % logos.length].cloneNode(true);
      slide.appendChild(clone);
    }
    let scrollSpeed = 4; // Adjust this value for slower or faster movement

    function loopCarousel() {
      let firstLogo = slide.children[0];

      // Move the first item to the end when it fully exits
      if (slide.getBoundingClientRect().left <= -logoWidth) {
        slide.appendChild(firstLogo); // Move first item to the end
        slide.style.transition = "none"; // Reset transition to prevent snapping
        slide.style.transform = "translateX(0)"; // Reset position
        requestAnimationFrame(() => {
          slide.style.transition = `transform ${scrollSpeed}s linear`; // Slow smooth animation
        });
      }
      requestAnimationFrame(loopCarousel);
    }
    loopCarousel(); // Start the infinite loop
  });
});
/******/ })()
;
//# sourceMappingURL=view.js.map