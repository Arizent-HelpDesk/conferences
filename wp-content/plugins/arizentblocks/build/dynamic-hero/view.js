/******/ (() => { // webpackBootstrap
/*!**********************************!*\
  !*** ./src/dynamic-hero/view.js ***!
  \**********************************/
document.addEventListener('DOMContentLoaded', () => {
  const container = document.querySelector('.animated-copy-container .words');
  const words = Array.from(container.querySelectorAll('span'));
  if (words.length < 2) return;
  let currentIndex = 0;
  const cycleWords = () => {
    const current = words[currentIndex];
    current.classList.remove('current');
    currentIndex = (currentIndex + 1) % words.length;
    const next = words[currentIndex];
    words.forEach(w => w.classList.remove('next'));
    current.classList.add('next'); // Fade current out as next
    next.classList.add('current'); // Animate next in
  };

  // Start cycling
  setInterval(cycleWords, 4000);
});
/******/ })()
;
//# sourceMappingURL=view.js.map