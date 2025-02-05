/******/ (() => { // webpackBootstrap
/*!***************************************!*\
  !*** ./src/stats-at-a-glance/view.js ***!
  \***************************************/
document.addEventListener('DOMContentLoaded', () => {
  const statElements = document.querySelectorAll('.stats-module-data-item-num');
  const startCounting = element => {
    const targetValue = parseInt(element.dataset.target, 10);
    const suffix = element.dataset.suffix || '';
    let currentNumber = 0;
    const duration = 1500;
    const increment = Math.ceil(targetValue / (duration / 16)); // Roughly 60 FPS

    const counter = setInterval(() => {
      currentNumber += increment;
      if (currentNumber >= targetValue) {
        currentNumber = targetValue; // Ensure we hit the exact target
        clearInterval(counter);
      }
      element.querySelector('.number').textContent = currentNumber;
    }, 16);
  };
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        startCounting(entry.target);
        observer.unobserve(entry.target); // Stop observing once animation starts
      }
    });
  }, {
    threshold: 0.5
  });
  statElements.forEach(element => observer.observe(element));
});
/******/ })()
;
//# sourceMappingURL=view.js.map