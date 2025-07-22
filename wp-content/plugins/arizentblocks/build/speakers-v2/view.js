/******/ (() => { // webpackBootstrap
/*!*********************************!*\
  !*** ./src/speakers-v2/view.js ***!
  \*********************************/
document.addEventListener('DOMContentLoaded', function () {
  const yearMode = document.querySelector('.speaker-block-wrapper')?.dataset.yearMode;
  const yearSelect = document.querySelector('.speaker-year-dropdown');
  const tabs = document.querySelectorAll('.speaker-tab');
  const wrappers = document.querySelectorAll('.group-wrapper');
  function updateVisibleGroups(selectedYear, selectedGroup = null) {
    wrappers.forEach(wrapper => {
      const yearMatch = wrapper.dataset.year === selectedYear;
      const groupMatch = selectedGroup ? wrapper.dataset.group === selectedGroup : true;
      wrapper.style.display = yearMatch && groupMatch ? '' : 'none';
    });
  }
  if (yearSelect) {
    yearSelect.addEventListener('change', e => {
      const year = e.target.value;
      const activeTab = document.querySelector('.speaker-tab.active');
      const group = activeTab ? activeTab.dataset.group : null;
      updateVisibleGroups(year, group);
    });
  }
  if (tabs.length) {
    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        const year = yearSelect ? yearSelect.value : document.querySelector('.group-wrapper')?.dataset.year;
        updateVisibleGroups(year, tab.dataset.group);
      });
    });

    // Trigger default tab on load
    tabs[0]?.click();
  } else if (yearSelect) {
    // No tabs? Filter by year only
    updateVisibleGroups(yearSelect.value);
  }
});
/******/ })()
;
//# sourceMappingURL=view.js.map