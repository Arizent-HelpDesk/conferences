/******/ (() => { // webpackBootstrap
/*!********************************************!*\
  !*** ./src/standout-benefit-cards/view.js ***!
  \********************************************/
document.addEventListener("DOMContentLoaded", function () {
  var includedLinkArr = document.querySelectorAll('.card-benefit-title-dropdown-wrapper');
  for (let i = 0; i < includedLinkArr.length; i++) {
    includedLinkArr[i].addEventListener("click", function () {
      this.nextElementSibling.classList.toggle('slide-in');
      this.childNodes[3].classList.toggle('rotate');
    });
  }
});
/******/ })()
;
//# sourceMappingURL=view.js.map