/******/ (() => { // webpackBootstrap
/*!*********************************!*\
  !*** ./src/speakers-v2/view.js ***!
  \*********************************/
document.addEventListener('DOMContentLoaded', function () {
  const tabButtons = document.querySelectorAll('.tab-button');
  const tabPanels = document.querySelectorAll('.speaker-tab-panel');
  if (tabButtons.length && tabPanels.length) {
    // Hide all panels except the first
    tabPanels.forEach((panel, index) => {
      panel.style.display = index === 0 ? 'block' : 'none';
    });

    // Activate first tab
    tabButtons[0].classList.add('active');
    tabButtons.forEach((button, index) => {
      button.addEventListener('click', function () {
        // Remove active class and hide all panels
        tabButtons.forEach(btn => btn.classList.remove('active'));
        tabPanels.forEach(panel => panel.style.display = 'none');

        // Add active class to clicked tab and show the panel
        this.classList.add('active');
        tabPanels[index].style.display = 'block';
      });
    });
  }
});
/******/ })()
;
//# sourceMappingURL=view.js.map