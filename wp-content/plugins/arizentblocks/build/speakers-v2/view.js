/******/ (() => { // webpackBootstrap
/*!*********************************!*\
  !*** ./src/speakers-v2/view.js ***!
  \*********************************/
document.addEventListener("DOMContentLoaded", function () {
  const speakerBlocks = document.querySelectorAll(".speaker-block");
  speakerBlocks.forEach(block => {
    const tabs = block.querySelectorAll(".tab-button");
    const groups = block.querySelectorAll(".group-wrapper");
    const yearDropdown = block.querySelector(".year-dropdown");
    const showGroup = (yearId, tabIndex = null) => {
      groups.forEach(group => {
        const groupYear = group.getAttribute("data-year");
        const groupTab = group.getAttribute("data-tab-index");
        const matchYear = yearId === groupYear;
        const matchTab = tabIndex === null || tabIndex === groupTab;
        if (matchYear && matchTab) {
          group.style.display = "block";
        } else {
          group.style.display = "none";
        }
      });
    };

    // Init tab switching
    tabs.forEach(tab => {
      tab.addEventListener("click", function () {
        const selectedTab = this.getAttribute("data-tab");
        tabs.forEach(t => t.classList.remove("active"));
        this.classList.add("active");
        const activeYear = block.getAttribute("data-active-year");
        showGroup(activeYear, selectedTab);
      });
    });

    // Init year switching
    if (yearDropdown) {
      yearDropdown.addEventListener("change", function () {
        const selectedYear = this.value;
        block.setAttribute("data-active-year", selectedYear);
        const activeTab = block.querySelector(".tab-button.active")?.getAttribute("data-tab") || null;
        showGroup(selectedYear, activeTab);
      });
    }

    // Initial display
    const initialYear = block.getAttribute("data-active-year");
    const initialTab = block.querySelector(".tab-button.active")?.getAttribute("data-tab") || null;
    showGroup(initialYear, initialTab);
  });

  // Speaker modal logic (optional hook)
  const speakerCards = document.querySelectorAll(".speaker-card");
  speakerCards.forEach(card => {
    card.addEventListener("click", () => {
      const speakerData = JSON.parse(card.getAttribute("data-speaker-info"));
      console.log("Speaker Info:", speakerData);
      // Optionally open modal and populate
    });
  });
});
/******/ })()
;
//# sourceMappingURL=view.js.map