/******/ (() => { // webpackBootstrap
/*!*********************************!*\
  !*** ./src/speakers-v2/view.js ***!
  \*********************************/
function showGroupsForActiveTab(tabIndex, activeYearId) {
  document.querySelectorAll('.group-wrapper').forEach(wrapper => {
    const metadata = JSON.parse(wrapper.dataset.groupInfo);
    const matchesYear = metadata.year_id == activeYearId;
    const matchesTab = wrapper.dataset.tabIndex == tabIndex;
    wrapper.style.display = matchesYear && matchesTab ? 'block' : 'none';
  });
}
function showGroupsForListView(activeYearId) {
  document.querySelectorAll('.group-wrapper').forEach(wrapper => {
    const metadata = JSON.parse(wrapper.dataset.groupInfo);
    wrapper.style.display = metadata.year_id == activeYearId ? 'block' : 'none';
  });
}
function handleTabClicks(activeYearId) {
  document.querySelectorAll('.tab-button').forEach(button => {
    button.addEventListener('click', () => {
      const tabIndex = button.dataset.tab;
      document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
      button.classList.add('active');
      showGroupsForActiveTab(tabIndex, activeYearId);
    });
  });
}
function handleYearDropdownChange(showTabs) {
  const yearSelector = document.getElementById('speaker-year-selector');
  if (!yearSelector) return;
  yearSelector.addEventListener('change', () => {
    const selectedYearId = yearSelector.value;
    if (showTabs) {
      const activeTab = document.querySelector('.tab-button.active')?.dataset.tab || 0;
      showGroupsForActiveTab(activeTab, selectedYearId);
    } else {
      showGroupsForListView(selectedYearId);
    }
  });
}
function speakerClickHandler() {
  const cards = document.querySelectorAll('.speaker-card');
  cards.forEach(card => {
    card.addEventListener('click', () => {
      const data = JSON.parse(card.dataset.speakerInfo);
      // Open modal or execute behavior based on data
      console.log('Speaker clicked:', data);
    });
  });
}

// DOMContentLoaded only initializes the UI using the above functions
document.addEventListener('DOMContentLoaded', () => {
  const showTabs = document.querySelector('.tab-buttons') !== null;
  const yearSelector = document.getElementById('speaker-year-selector');
  const activeYearId = yearSelector ? yearSelector.value : document.querySelector('.group-wrapper')?.dataset.groupInfo?.year_id;
  if (showTabs) {
    document.querySelectorAll('.tab-button')[0]?.classList.add('active');
    showGroupsForActiveTab(0, activeYearId);
    handleTabClicks(activeYearId);
  } else {
    showGroupsForListView(activeYearId);
  }
  if (yearSelector) {
    handleYearDropdownChange(showTabs);
  }
  speakerClickHandler();
});
/******/ })()
;
//# sourceMappingURL=view.js.map