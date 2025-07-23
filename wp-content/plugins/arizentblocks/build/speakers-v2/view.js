/******/ (() => { // webpackBootstrap
/*!*********************************!*\
  !*** ./src/speakers-v2/view.js ***!
  \*********************************/
document.addEventListener("DOMContentLoaded", function () {
  const blockEl = document.querySelector('.speaker-block');
  const isTabbed = blockEl?.classList.contains('tabbed');
  const isManual = blockEl?.querySelector('[data-group-id="0"]') && !isTabbed;
  const yearSelect = document.querySelector(".speaker-year-select");
  const tabButtons = document.querySelectorAll(".tab-navigation .taxonomy-tab");
  const yearGroups = document.querySelectorAll(".speaker-year-group");
  function showRelevantGroups(selectedYearId, selectedGroupId = null) {
    yearGroups.forEach(yearGroup => {
      const yearId = yearGroup.dataset.yearId;
      const isYearMatch = yearId === selectedYearId;
      yearGroup.style.display = isYearMatch ? "" : "none";
      if (isYearMatch) {
        const groupWrappers = yearGroup.querySelectorAll(".group-wrapper");
        groupWrappers.forEach(wrapper => {
          const groupId = wrapper.dataset.groupId;
          const show = !selectedGroupId || groupId === selectedGroupId;
          wrapper.style.display = show ? "" : "none";
          wrapper.classList.remove("js-hidden");
        });
        const tabs = document.querySelectorAll(".taxonomy-tab");
        let firstVisibleTab = null;
        tabs.forEach(tab => {
          const groupId = tab.dataset.groupId;
          const groupWrapper = yearGroup.querySelector(`.group-wrapper[data-group-id="${groupId}"]`);
          const hasContent = groupWrapper && groupWrapper.querySelectorAll(".speaker-card").length > 0;
          if (hasContent) {
            tab.style.display = "";
            if (!firstVisibleTab) firstVisibleTab = tab;
          } else {
            tab.style.display = "none";
          }
        });

        // 👇 Automatically switch to first visible tab if current tab was hidden
        const activeTab = document.querySelector(".taxonomy-tab.active");
        const activeGroupId = activeTab?.dataset.groupId;
        const activeGroupWrapper = yearGroup.querySelector(`.group-wrapper[data-group-id="${activeGroupId}"]`);
        const stillVisible = activeGroupWrapper && activeGroupWrapper.querySelectorAll(".speaker-card").length > 0;
        if (!stillVisible && firstVisibleTab) {
          firstVisibleTab.click();
        }
      }
    });
  }
  if (yearSelect) {
    yearSelect.addEventListener("change", () => {
      const selectedYearId = yearSelect.value;
      const activeTab = document.querySelector(".tab-navigation .taxonomy-tab.active");
      const selectedGroupId = activeTab ? activeTab.dataset.groupId : null;
      showRelevantGroups(selectedYearId, selectedGroupId);
    });
  }
  if (tabButtons.length) {
    tabButtons.forEach(btn => {
      btn.addEventListener("click", () => {
        tabButtons.forEach(b => b.classList.remove("active"));
        btn.classList.add("active");
        const selectedYearId = yearSelect ? yearSelect.value : document.querySelector(".speaker-year-group")?.dataset.yearId;
        const selectedGroupId = btn.dataset.groupId;
        showRelevantGroups(selectedYearId, selectedGroupId);
      });
    });
    tabButtons[0]?.click();
  } else if (yearSelect) {
    showRelevantGroups(yearSelect.value);
  }
  if (isManual) {
    const manualGroup = document.querySelector('.group-wrapper[data-group-id="0"]');
    if (manualGroup) {
      manualGroup.style.display = "";
      manualGroup.classList.remove("js-hidden");
    }
  }
});
/******/ })()
;
//# sourceMappingURL=view.js.map