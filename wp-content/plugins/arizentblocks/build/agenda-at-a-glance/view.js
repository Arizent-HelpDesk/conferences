/******/ (() => { // webpackBootstrap
/*!****************************************!*\
  !*** ./src/agenda-at-a-glance/view.js ***!
  \****************************************/
document.querySelectorAll('.agenda-tab').forEach(tab => {
  tab.addEventListener('click', function () {
    // Remove active class from all tabs and days
    document.querySelectorAll('.agenda-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.agenda-day').forEach(day => day.classList.remove('active'));

    // Add active class to the clicked tab and corresponding agenda-day
    this.classList.add('active');
    const date = this.dataset.date;
    const activeDay = document.querySelector(`.agenda-day[data-date="${date}"]`);
    if (activeDay) {
      activeDay.classList.add('active');
    }
  });
});
/******/ })()
;
//# sourceMappingURL=view.js.map