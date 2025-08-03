/******/ (() => { // webpackBootstrap
/*!*********************************!*\
  !*** ./src/speakers-v2/view.js ***!
  \*********************************/
document.addEventListener("DOMContentLoaded", function () {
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

  // === MODAL JS ===
  const modal = document.getElementById("speaker-modal");
  const modalClose = document.createElement("button");
  modalClose.className = "speaker-modal-close";
  modalClose.innerHTML = "&times;";

  // Append close button to modal container (will be moved when content is built)
  modal.appendChild(modalClose);
  function formatSessionDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString("en-US", {
      weekday: "long",
      year: "numeric",
      month: "long",
      day: "numeric",
      timeZone: "UTC"
    });
  }
  function buildModalContent(speaker) {
    const isAward = !!speaker.award;
    const sessions = speaker.sessions || [];
    const sessionsHTML = sessions.length ? sessions.map(session => `
        <div class="speaker-modal-session-wrapper">
          <div class="speaker-modal-session-details-wrapper">
            <div class="speaker-modal-session-detail-item">
              <div>${formatSessionDate(session.date)}</div>
            </div>
            <div class="speaker-modal-session-detail-item">
              <div class="speaker-modal-session-detail-time">${session.startTime} - ${session.endTime}</div>
            </div>
          </div>
          <div class="speaker-modal-session-title"><a href="${session.link}" target="_blank">${session.title}</a></div>
        </div>
      `).join("") : "";
    const socialsHTML = (speaker.socials?.linkedin || speaker.socials?.twitter) && `<div class="speaker-socials-wrapper">
        ${speaker.socials?.linkedin ? `<a href="${speaker.socials.linkedin}" target="_blank"><img src="/path/to/linkedin-icon.png"></a>` : ""}
        ${speaker.socials?.twitter ? `<a href="${speaker.socials.twitter}" target="_blank"><img src="/path/to/twitter-icon.png"></a>` : ""}
      </div>`;
    const headerHTML = `
      <div class="speaker-modal-header-content-wrapper">
        <img class="speaker-modal-image" src="${speaker.speaker_image || ""}" alt="${speaker.first_name || ""} ${speaker.last_name || speaker.name}">
        <div class="speaker-modal-info-wrapper">
          <div class="speaker-modal-name">${speaker.first_name || ""} ${speaker.last_name || speaker.name}</div>
          ${speaker.job_title ? `<div class="speaker-modal-job">${speaker.job_title}</div>` : ""}
          ${speaker.company ? `<div class="speaker-modal-company">${speaker.company}</div>` : ""}
          ${socialsHTML || ""}
          ${speaker.email ? `<a href="mailto:${speaker.email}" class="speaker-social-email">${speaker.email}</a>` : ""}
        </div>
      </div>
    `;
    const bodyHTML = `
      ${speaker.description ? `<div class="speaker-modal-description">${speaker.description}</div>` : ""}
      ${sessionsHTML ? `<div class="speaker-modal-sessions">
              <div class="speaker-modal-session-list-header">Featured Sessions</div>
              <div class="speaker-modal-sessions-list-wrapper">${sessionsHTML}</div>
            </div>` : ""}
    `;
    return `
      <div class="speaker-modal-content ${isAward ? "award-modal" : "default-modal"}">
        ${headerHTML}
        ${bodyHTML}
      </div>
    `;
  }
  function openModal(speaker) {
    modal.innerHTML = buildModalContent(speaker);
    modal.appendChild(modalClose); // Ensure close button is appended
    modal.classList.remove("hidden");
    document.body.classList.add("modal-open");
    const url = new URL(window.location.href);
    url.searchParams.set("speaker_id", speaker.id);
    history.pushState(null, "", url);
  }
  function closeModal() {
    modal.classList.add("hidden");
    document.body.classList.remove("modal-open");
    const url = new URL(window.location.href);
    url.searchParams.delete("speaker_id");
    history.replaceState(null, "", url);
  }
  modal.addEventListener("click", e => {
    if (e.target === modal) closeModal();
  });
  modalClose.addEventListener("click", closeModal);
  document.querySelectorAll(".speaker-card").forEach(card => {
    card.addEventListener("click", () => {
      const speaker = JSON.parse(card.dataset.speakerInfo);
      const clickBehavior = document.querySelector(".speaker-block")?.dataset.clickBehavior;
      if (clickBehavior === "page") {
        window.open(speaker.permalink, "_blank");
      } else {
        openModal(speaker);
      }
    });
  });

  // Auto-trigger modal from URL
  const params = new URLSearchParams(window.location.search);
  const speakerId = params.get("speaker_id");
  if (speakerId) {
    const card = [...document.querySelectorAll(".speaker-card")].find(c => c.dataset.speakerId === speakerId);
    if (card) openModal(JSON.parse(card.dataset.speakerInfo));
  }
});
/******/ })()
;
//# sourceMappingURL=view.js.map