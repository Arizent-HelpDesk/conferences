/******/ (() => { // webpackBootstrap
/*!*********************************!*\
  !*** ./src/speakers-v2/view.js ***!
  \*********************************/
document.addEventListener('DOMContentLoaded', function () {
  const yearDropdown = document.getElementById('speaker-year-selector');
  const tabButtons = document.querySelectorAll('.tab-button');
  const groupWrappers = document.querySelectorAll('.group-wrapper');
  const isTabbed = document.querySelector('.tab-buttons') !== null;
  function updateVisibleGroups() {
    const activeYear = yearDropdown ? yearDropdown.value : null;
    const activeTabIndex = document.querySelector('.tab-button.active')?.dataset.tab;
    groupWrappers.forEach(wrapper => {
      const wrapperYear = wrapper.dataset.yearId;
      const wrapperTerm = wrapper.dataset.termId;
      let isVisible = true;
      if (activeYear && wrapperYear !== activeYear) {
        isVisible = false;
      }
      if (isTabbed && activeTabIndex !== null) {
        const configTabs = document.querySelectorAll('.tab-button');
        const matchingTerm = configTabs[activeTabIndex]?.dataset.termId;
        if (matchingTerm && wrapperTerm !== matchingTerm) {
          isVisible = false;
        }
      }
      wrapper.style.display = isVisible ? 'block' : 'none';
    });
  }
  if (yearDropdown) {
    yearDropdown.addEventListener('change', updateVisibleGroups);
  }
  tabButtons.forEach(button => {
    button.addEventListener('click', function () {
      tabButtons.forEach(btn => btn.classList.remove('active'));
      this.classList.add('active');
      updateVisibleGroups();
    });
  });

  // Initialize with first tab and selected year
  if (tabButtons.length > 0) {
    tabButtons[0].classList.add('active');
  }
  updateVisibleGroups();
});
/******/ })()
;
//# sourceMappingURL=view.js.map