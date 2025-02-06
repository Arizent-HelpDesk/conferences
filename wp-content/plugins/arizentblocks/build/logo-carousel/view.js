/******/ (() => { // webpackBootstrap
/*!***********************************!*\
  !*** ./src/logo-carousel/view.js ***!
  \***********************************/
document.addEventListener('DOMContentLoaded', function () {
  var logoWrapperArr = document.querySelectorAll(".logos");
  console.log(logoWrapperArr);
  for (let i = 0; i < logoWrapperArr.length; i++) {
    console.log(logoWrapperArr[i]);
    let copy = logoWrapperArr[i].children[0].cloneNode(true);
    console.log(i, copy);
    logoWrapperArr[i].appendChild(copy);
  }
});
/******/ })()
;
//# sourceMappingURL=view.js.map