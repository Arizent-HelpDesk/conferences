/******/ (() => { // webpackBootstrap
/*!******************************************!*\
  !*** ./src/stats-at-a-glance-v2/view.js ***!
  \******************************************/
document.addEventListener('DOMContentLoaded', () => {
  const statElements = document.querySelectorAll('.stats-module-data-item-num');
  const startCounting = element => {
    const targetValue = parseInt(element.dataset.target, 10);
    const suffix = element.dataset.suffix || '';
    let currentNumber = 0;
    const duration = 1500;
    const frameRate = 16;
    const totalFrames = duration / frameRate;
    const increment = targetValue / totalFrames;
    const numberElement = element.querySelector('.number');
    let frame = 0;
    const counter = setInterval(() => {
      frame++;
      currentNumber += increment;
      if (frame >= totalFrames || currentNumber >= targetValue) {
        currentNumber = targetValue;
        clearInterval(counter);
      }
      numberElement.textContent = Math.round(currentNumber).toLocaleString();
    }, frameRate);
  };
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        startCounting(entry.target);
        observer.unobserve(entry.target); // Only animate once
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