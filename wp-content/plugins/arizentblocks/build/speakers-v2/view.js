/******/ (() => { // webpackBootstrap
/*!*********************************!*\
  !*** ./src/speakers-v2/view.js ***!
  \*********************************/
document.addEventListener('DOMContentLoaded', function () {
  const yearSelect = document.querySelector('.speaker-year-select');
  const tabButtons = document.querySelectorAll('.tab-navigation .tab');
  const yearGroups = document.querySelectorAll('.speaker-year-group');
  function showRelevantGroups(selectedYearId, selectedGroupId = null) {
    yearGroups.forEach(yearGroup => {
      const yearId = yearGroup.dataset.yearId;
      const isYearMatch = yearId === selectedYearId;
      yearGroup.style.display = isYearMatch ? '' : 'none';
      if (isYearMatch) {
        const groupWrappers = yearGroup.querySelectorAll('.group-wrapper');
        groupWrappers.forEach(wrapper => {
          const groupId = wrapper.dataset.groupId;
          const show = !selectedGroupId || groupId === selectedGroupId;
          wrapper.style.display = show ? '' : 'none';
          wrapper.classList.remove('js-hidden');
        });
      }
    });
  }
  if (yearSelect) {
    yearSelect.addEventListener('change', () => {
      const selectedYearId = yearSelect.value;
      const activeTab = document.querySelector('.tab-navigation .tab.active');
      const selectedGroupId = activeTab ? activeTab.dataset.groupId : null;
      showRelevantGroups(selectedYearId, selectedGroupId);
    });
  }
  if (tabButtons.length) {
    tabButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        tabButtons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const selectedYearId = yearSelect ? yearSelect.value : document.querySelector('.speaker-year-group')?.dataset.yearId;
        const selectedGroupId = btn.dataset.groupId;
        showRelevantGroups(selectedYearId, selectedGroupId);
      });
    });
    tabButtons[0]?.click();
  } else if (yearSelect) {
    showRelevantGroups(yearSelect.value);
  }
});
/******/ })()
;
//# sourceMappingURL=view.js.map