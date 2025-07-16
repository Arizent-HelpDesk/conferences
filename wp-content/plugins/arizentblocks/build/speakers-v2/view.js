/******/ (() => { // webpackBootstrap
/*!*********************************!*\
  !*** ./src/speakers-v2/view.js ***!
  \*********************************/
document.addEventListener('DOMContentLoaded', function () {
  const tabButtons = document.querySelectorAll('.tab-button');
  const tabPanels = document.querySelectorAll('.speaker-tab-panel');
  if (!tabButtons.length || !tabPanels.length) return;
  let currentIndex = 0;
  tabButtons[currentIndex].classList.add('active');
  tabPanels[currentIndex].classList.add('active', 'fade-in');
  tabButtons.forEach((button, index) => {
    button.addEventListener('click', function () {
      if (index === currentIndex) return; // Skip if same tab

      // Buttons
      tabButtons.forEach(btn => btn.classList.remove('active'));
      button.classList.add('active');

      // Panels
      const currentPanel = tabPanels[currentIndex];
      const nextPanel = tabPanels[index];
      currentPanel.classList.remove('fade-in');
      currentPanel.classList.add('fade-out');

      // Wait for fade-out before switching
      setTimeout(() => {
        currentPanel.classList.remove('active', 'fade-out');
        nextPanel.classList.add('active', 'fade-in');
        currentIndex = index;
      }, 200); // match fade-out duration
    });
  });
});
/******/ })()
;
//# sourceMappingURL=view.js.map