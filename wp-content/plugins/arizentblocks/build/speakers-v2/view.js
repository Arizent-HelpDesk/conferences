/******/ (() => { // webpackBootstrap
/*!*********************************!*\
  !*** ./src/speakers-v2/view.js ***!
  \*********************************/
document.addEventListener("DOMContentLoaded", function () {
  setupSpeakerClickHandlers();
  setupYearSwitching();

  // Check if tabs exist in current view
  const isTabbed = document.querySelectorAll(".tab-button").length > 0;
  if (isTabbed) {
    setupTabFunctionality(); // will only target visible `.group-wrapper`
  }
});

// TAB FUNCTIONALITY FUNCTION
function setupTabFunctionality() {
  const activeWrapper = document.querySelector(".group-wrapper.active");
  if (!activeWrapper) return;
  const tabButtons = activeWrapper.querySelectorAll(".tab-button");
  const tabPanels = activeWrapper.querySelectorAll(".speaker-group-tab");
  if (!tabButtons.length || !tabPanels.length) return;
  let currentIndex = 0;
  tabButtons.forEach((btn, i) => btn.classList.toggle("active", i === 0));
  tabPanels.forEach((panel, i) => panel.classList.toggle("active", i === 0));
  tabButtons.forEach((button, index) => {
    button.addEventListener("click", function () {
      if (index === currentIndex) return;

      // Reset all buttons
      tabButtons.forEach(btn => btn.classList.remove("active"));
      button.classList.add("active");

      // Panels
      const currentPanel = tabPanels[currentIndex];
      const nextPanel = tabPanels[index];
      currentPanel.classList.remove("fade-in");
      currentPanel.classList.add("fade-out");
      setTimeout(() => {
        currentPanel.classList.remove("active", "fade-out");
        nextPanel.classList.add("active", "fade-in");
        currentIndex = index;
      }, 200);
    });
  });
}
function setupYearSwitching() {
  const yearSelect = document.getElementById("speaker-year-selector");
  const allGroups = document.querySelectorAll(".group-wrapper");
  let currentYear = null;
  function getGroupInfo(group) {
    try {
      return JSON.parse(group.dataset.groupInfo);
    } catch (e) {
      return {};
    }
  }
  function updateGroupsForYear(newYear) {
    if (newYear === currentYear) return;
    allGroups.forEach(group => {
      const {
        year_id
      } = getGroupInfo(group);
      const isMatch = year_id?.toString() === newYear;
      if (isMatch) {
        group.classList.remove("fade-out");
        group.classList.add("active", "fade-in");
      } else {
        group.classList.remove("fade-in");
        group.classList.add("fade-out");
        setTimeout(() => group.classList.remove("active"), 200);
      }
    });
    currentYear = newYear;

    // Optional: re-run tab logic in visible year group
    setupTabFunctionality(); // Ensures only visible year is tab-switchable
  }
  if (yearSelect) {
    updateGroupsForYear(yearSelect.value);
    yearSelect.addEventListener("change", function () {
      updateGroupsForYear(this.value);
    });
  }
}

// SPEAKER CARD EVENT HANDLER FUNCTION
function setupSpeakerClickHandlers() {
  console.log("Running setupSpeakerClickHandlers");
  document.querySelectorAll(".speaker-card").forEach(card => {
    if (card.dataset.listenerAttached === "true") return; // already handled
    card.dataset.listenerAttached = "true";
    card.addEventListener("click", () => {
      console.log("Speaker card clicked!");
      const speakerData = JSON.parse(card.dataset.speakerInfo || "{}");
      const groupEl = card.closest(".group-wrapper");
      const groupData = JSON.parse(groupEl?.dataset.groupInfo || "{}");

      // Merge both objects into one
      const modalPayload = {
        ...speakerData,
        group: groupData
      };
      if (modalPayload.group.click_behavior === "modal") {
        if (modalPayload.group.taxonomy_source === "award") {
          console.log("Modal Payload (static snapshot):", JSON.parse(JSON.stringify(modalPayload)));
        } else {
          console.log("general", modalPayload);
        }
      } else if (modalPayload.group.click_behavior === "page") {
        // fallback URL should use slug - but realistically should not hardcode the url here. should just notify user that the page they are looking for does not exist
        const speakerPageUrl = modalPayload.permalink || `/speaker/${modalPayload.slug}`;
        window.open(speakerPageUrl, "_blank");
      }
    });
  });
}
function openAwardModal(modalPayload) {
  alert("AWARD MODAL");
}
function openGeneralModal(modalPayload) {
  alert("GENERAL MODAL");
}
/******/ })()
;
//# sourceMappingURL=view.js.map