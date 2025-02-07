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
    let speed = 0.5; // Lower values make it move slower (e.g., 0.3, 0.1)
    let position = 0;
    function moveCarousel() {
      position -= speed; // Decrement position slowly
      slide.style.transform = `translateX(${position}px)`;
      if (Math.abs(position) >= logoWidth) {
        slide.appendChild(slide.children[0]); // Move first item to end
        position = 0; // Reset position smoothly
        slide.style.transform = `translateX(${position}px)`;
      }
      requestAnimationFrame(moveCarousel);
    }
    moveCarousel(); // Start animation
  });
});
/******/ })()
;
//# sourceMappingURL=view.js.map