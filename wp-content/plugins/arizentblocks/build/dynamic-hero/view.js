/******/ (() => { // webpackBootstrap
/*!**********************************!*\
  !*** ./src/dynamic-hero/view.js ***!
  \**********************************/
document.addEventListener('DOMContentLoaded', () => {
  const container = document.querySelector('.animated-copy-container');
  const wordsContainer = document.querySelector('.animated-copy-container .words');
  const words = Array.from(wordsContainer.querySelectorAll('span:not(.placeholder)'));
  if (words.length < 2) return;
  let currentIndex = 0;
  container.style.width = words[0].offsetWidth + 'px';
  const cycleWords = () => {
    const current = words[currentIndex];
    current.classList.remove('current');
    currentIndex = (currentIndex + 1) % words.length;
    const next = words[currentIndex];
    words.forEach(w => w.classList.remove('last'));
    current.classList.add('last'); // Fade current out as next
    container.style.width = next.offsetWidth + 'px';
    next.classList.add('current'); // Animate next in
  };

  // Start cycling
  setInterval(cycleWords, 2500);
});
/******/ })()
;
//# sourceMappingURL=view.js.map