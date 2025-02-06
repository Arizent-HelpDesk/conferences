/******/ (() => { // webpackBootstrap
/*!***********************************!*\
  !*** ./src/logo-carousel/view.js ***!
  \***********************************/
document.addEventListener('DOMContentLoaded', function () {
  var logoWrapperArr = document.querySelectorAll(".logos");
  logoWrapperArr.forEach(wrapper => {
    let slide = wrapper.querySelector(".logos-slide");
    let clone = slide.cloneNode(true);
    clone.classList.add("clone");
    wrapper.appendChild(clone);
  });
});
/******/ })()
;
//# sourceMappingURL=view.js.map