/******/ (() => { // webpackBootstrap
/*!*****************************!*\
  !*** ./src/q-and-a/view.js ***!
  \*****************************/
document.addEventListener('DOMContentLoaded', function () {
  var accordionArr = document.querySelectorAll('#faqAccordion');
  for (let i = 0; i < accordionArr.length; i++) {
    accordionArr[i].addEventListener("click", function () {
      this.nextElementSibling.classList.toggle('faq-slide-in');
      this.childNodes[3].classList.toggle('rotate');
    });
  }
});
/******/ })()
;
//# sourceMappingURL=view.js.map