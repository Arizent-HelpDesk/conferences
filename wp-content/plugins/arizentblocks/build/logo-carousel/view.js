/******/ (() => { // webpackBootstrap
/*!***********************************!*\
  !*** ./src/logo-carousel/view.js ***!
  \***********************************/
document.addEventListener('DOMContentLoaded', function () {
  var logoWrappers = document.querySelectorAll(".logos");
  logoWrappers.forEach(wrapper => {
    let slide = wrapper.querySelector(".logos-slide");
    let logos = slide.children;
    let totalWidth = 0;
    let minClones = 2; // Minimum clone set to prevent gaps
    let logoWidth = logos[0].offsetWidth; // Assuming all logos have the same width
    let wrapperWidth = wrapper.offsetWidth;

    // Calculate how many logos are needed to fill the screen
    while (totalWidth < wrapperWidth * 2) {
      for (let i = 0; i < logos.length; i++) {
        let clone = logos[i].cloneNode(true);
        slide.appendChild(clone);
        totalWidth += logoWidth;
        if (totalWidth >= wrapperWidth * 2) break;
      }
    }
  });
});
/******/ })()
;
//# sourceMappingURL=view.js.map