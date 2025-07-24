/******/ (() => { // webpackBootstrap
/*!**********************************!*\
  !*** ./src/dynamic-hero/view.js ***!
  \**********************************/
document.addEventListener('DOMContentLoaded', function () {
  const container = document.querySelector('.hero-block');
  const animatedContainer = container.querySelector('.animated-copy-text');
  const raw = container.getAttribute('data-animated-options');
  let copyOptions = [];
  try {
    copyOptions = JSON.parse(raw);
  } catch (e) {
    console.error('Invalid JSON in data-animated-options:', e);
    return;
  }
  if (!animatedContainer || copyOptions.length === 0) return;
  let index = 0;
  const animateText = () => {
    animatedContainer.classList.remove('animate');

    // Force reflow to restart animation
    void animatedContainer.offsetWidth;
    animatedContainer.textContent = copyOptions[index];
    animatedContainer.classList.add('animate');
    index = (index + 1) % copyOptions.length;
  };

  // Animate the first word immediately
  animateText();

  // Then cycle the rest starting after delay
  setInterval(() => {
    animateText();
  }, 4000);
});
/******/ })()
;
//# sourceMappingURL=view.js.map