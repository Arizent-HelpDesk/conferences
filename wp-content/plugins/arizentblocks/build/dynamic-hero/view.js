/******/ (() => { // webpackBootstrap
/*!**********************************!*\
  !*** ./src/dynamic-hero/view.js ***!
  \**********************************/
document.addEventListener('DOMContentLoaded', function () {
  const container = document.querySelector('.hero-block');
  const animatedContainer = container.querySelector('.animated-copy-text');
  const copyOptions = JSON.parse(container.dataset.animatedOptions || '[]');
  if (!animatedContainer || copyOptions.length < 2) return;
  let index = 1; // Start at 1 since [0] is already rendered by PHP

  const animateText = () => {
    animatedContainer.classList.remove('animate');

    // Force reflow to restart animation
    void animatedContainer.offsetWidth;
    animatedContainer.textContent = copyOptions[index];
    animatedContainer.classList.add('animate');
    index = (index + 1) % copyOptions.length;
  };
  setInterval(animateText, 4000);
});
/******/ })()
;
//# sourceMappingURL=view.js.map