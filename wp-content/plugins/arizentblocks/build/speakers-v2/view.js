/******/ (() => { // webpackBootstrap
/*!*********************************!*\
  !*** ./src/speakers-v2/view.js ***!
  \*********************************/
document.addEventListener("DOMContentLoaded", function () {
  // Helper to create modal element dynamically
  function createModal(blockId) {
    const modal = document.createElement("div");
    modal.className = "speaker-modal hidden";
    modal.dataset.blockId = blockId;
    modal.innerHTML = `
      <div class="speaker-modal-content">
        <button class="speaker-modal-close">
          <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
            <path d="M8.53268 25.3332L6.66602 23.4665L14.1327 15.9998L6.66602 8.53317L8.53268 6.6665L15.9993 14.1332L23.466 6.6665L25.3327 8.53317L17.866 15.9998L25.3327 23.4665L23.466 25.3332L15.9993 17.8665L8.53268 25.3332Z" fill="#333333"/>
          </svg>
        </button>
        <div class="speaker-modal-header"></div>
        <div class="speaker-modal-body"></div>
        <div class="speaker-scroll-prompt-arrow at-bottom">
          <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
            <path d="M19.9997 26.2778L26.2776 19.9999L19.9997 13.722L18.0551 15.6666L20.9997 18.6112H13.6109V21.3887H20.9997L18.0551 24.3333L19.9997 26.2778ZM19.9997 36.6666C17.7127 36.6666 15.5554 36.2291 13.5276 35.3541C11.4998 34.4791 9.7312 33.287 8.22176 31.7778C6.71259 30.2684 5.52051 28.4998 4.64551 26.472C3.77051 24.4442 3.33301 22.2869 3.33301 19.9999C3.33301 17.6944 3.77051 15.5277 4.64551 13.4999C5.52051 11.4721 6.71259 9.70825 8.22176 8.20825C9.7312 6.70825 11.4998 5.52075 13.5276 4.64575C15.5554 3.77075 17.7127 3.33325 19.9997 3.33325C22.3052 3.33325 24.4719 3.77075 26.4997 4.64575C28.5275 5.52075 30.2913 6.70825 31.7913 8.20825C33.2913 9.70825 34.4788 11.4721 35.3538 13.4999C36.2288 15.5277 36.6663 17.6944 36.6663 19.9999C36.6663 22.2869 36.2288 24.4442 35.3538 26.472C34.4788 28.4998 33.2913 30.2684 31.7913 31.7778C30.2913 33.287 28.5275 34.4791 26.4997 35.3541C24.4719 36.2291 22.3052 36.6666 19.9997 36.6666ZM19.9997 33.8887C23.87 33.8887 27.1523 32.5369 29.8468 29.8333C32.5412 27.1296 33.8884 23.8519 33.8884 19.9999C33.8884 16.1296 32.5412 12.8473 29.8468 10.1528C27.1523 7.45839 23.87 6.11117 19.9997 6.11117C16.1477 6.11117 12.87 7.45839 10.1663 10.1528C7.46273 12.8473 6.11092 16.1296 6.11092 19.9999C6.11092 23.8519 7.46273 27.1296 10.1663 29.8333C12.87 32.5369 16.1477 33.8887 19.9997 33.8887Z" fill="#121212"/>
          </svg>
        </div>
      </div>`;
    document.body.appendChild(modal);
    return modal;
  }

  // Helper to render modal content
  function renderModalContent(modal, speakerData, isAward) {
    const header = modal.querySelector(".speaker-modal-header");
    const body = modal.querySelector(".speaker-modal-body");
    const socials = [];
    if (speakerData.socials?.linkedin) {
      socials.push(`<a href="${speakerData.socials.linkedin}" target="_blank">LinkedIn</a>`);
    }
    if (speakerData.socials?.twitter) {
      socials.push(`<a href="${speakerData.socials.twitter}" target="_blank">Twitter</a>`);
    }
    header.innerHTML = `
      <div class="speaker-modal-header-content-wrapper">
        <img class="speaker-modal-image" src="${speakerData.speaker_image}" alt="${speakerData.name}">
        <div class="speaker-modal-info-wrapper">
          <div class="speaker-modal-name">${speakerData.first_name || ""} ${speakerData.last_name || speakerData.name}</div>
          ${speakerData.job_title ? `<div class="speaker-modal-job">${speakerData.job_title}</div>` : ""}
          ${speakerData.company ? `<div class="speaker-modal-company">${speakerData.company}</div>` : ""}
          ${socials.length ? `<div class="speaker-socials">${socials.join(" ")}</div>` : ""}
        </div>
      </div>
    `;
    body.innerHTML = `
      ${isAward && speakerData.award?.award_rank ? `<div class="speaker-award-rank">Rank: ${speakerData.award.award_rank}</div>` : ""}
    `;
  }

  // Main init for each block
  document.querySelectorAll(".speaker-block").forEach(block => {
    const blockId = block.id;
    const modal = createModal(blockId);
    const yearSelect = block.querySelector(".speaker-year-select");
    const tabButtons = block.querySelectorAll(".tab-navigation .taxonomy-tab");
    const yearGroups = block.querySelectorAll(".speaker-year-group");
    const speakerCards = block.querySelectorAll(".speaker-card");
    const searchInput = block.querySelector(".speaker-search-bar");
    const clickBehavior = block.dataset.clickBehavior || "modal";
    const modalClose = modal.querySelector(".speaker-modal-close");

    // Tagging logic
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
          const tabs = block.querySelectorAll(".taxonomy-tab");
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
          const activeTab = block.querySelector(".taxonomy-tab.active");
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
        const activeTab = block.querySelector(".tab-navigation .taxonomy-tab.active");
        const selectedGroupId = activeTab ? activeTab.dataset.groupId : null;
        showRelevantGroups(selectedYearId, selectedGroupId);
      });
    }
    if (tabButtons.length) {
      tabButtons.forEach(btn => {
        btn.addEventListener("click", () => {
          tabButtons.forEach(b => b.classList.remove("active"));
          btn.classList.add("active");
          const selectedYearId = yearSelect ? yearSelect.value : block.querySelector(".speaker-year-group")?.dataset.yearId;
          const selectedGroupId = btn.dataset.groupId;
          showRelevantGroups(selectedYearId, selectedGroupId);
        });
      });
      tabButtons[0]?.click();
    } else if (yearSelect) {
      showRelevantGroups(yearSelect.value);
    }

    // Modal open/close
    function openModal(speakerCard) {
      const speakerData = JSON.parse(speakerCard.dataset.speakerInfo || "{}");
      const isAward = !!speakerData.award;
      renderModalContent(modal, speakerData, isAward);
      const url = new URL(window.location.href);
      url.searchParams.set("speaker_id", speakerData.id);
      url.searchParams.set("block_id", blockId);
      history.pushState(null, "", url.toString());
      modal.classList.remove("hidden");
      dataLayerPush('conferenceVirtualPageView', speakerCard);
    }
    function closeModal() {
      modal.classList.add('hidden');
      // Remove the speaker_id parameter from the URL
      const url = new URL(window.location.href);
      url.searchParams.delete('speaker_id');
      url.searchParams.delete('block_id');
      history.replaceState(null, '', url.toString());
    }
    modalClose.addEventListener("click", closeModal);
    modal.addEventListener("click", e => {
      if (e.target === modal) {
        closeModal();
      }
    });

    // Card click behavior
    speakerCards.forEach(card => {
      card.addEventListener("click", () => {
        if (clickBehavior === "modal") {
          openModal(card);
        } else if (clickBehavior === "page") {
          const speakerData = JSON.parse(card.dataset.speakerInfo || "{}");
          if (speakerData.permalink) {
            window.open(speakerData.permalink, "_blank");
          }
        }
      });
    });

    // Deep linking
    const params = new URLSearchParams(window.location.search);
    if (params.get("block_id") === blockId && params.get("speaker_id")) {
      const targetCard = block.querySelector(`.speaker-card[data-speaker-id="${params.get("speaker_id")}"]`);
      if (targetCard && clickBehavior === "modal") {
        openModal(targetCard);
      }
    }

    // Search functionality
    if (searchInput) {
      searchInput.addEventListener("input", function () {
        const searchTerm = searchInput.value.toLowerCase();
        let hasResults = false;
        block.querySelectorAll(".group-wrapper").forEach(groupWrapper => {
          const speakerCards = groupWrapper.querySelectorAll(".speaker-card");
          let groupHasResults = false;
          speakerCards.forEach(card => {
            const name = card.querySelector(".speaker-info-name")?.textContent.toLowerCase() || "";
            const job = card.querySelector(".speaker-info-job")?.textContent.toLowerCase() || "";
            const company = card.querySelector(".speaker-info-company")?.textContent.toLowerCase() || "";
            if (name.includes(searchTerm) || job.includes(searchTerm) || company.includes(searchTerm)) {
              card.style.display = "";
              groupHasResults = true;
            } else {
              card.style.display = "none";
            }
          });

          // Hide group wrapper entirely if no visible cards
          if (groupHasResults) {
            groupWrapper.style.display = "";
            hasResults = true;
          } else {
            groupWrapper.style.display = "none";
          }
        });

        // Handle no-results message
        const noResultsMsg = block.querySelector(".speaker-no-results");
        if (noResultsMsg) {
          if (!hasResults) {
            noResultsMsg.innerHTML = `
                <div class="speaker-module-content-wrapper">    
                    <div class="speaker-group">
                        <div class="speaker-list">
                            <div class="no-results-speaker-item">
								<div class="speaker-image-wrapper">
                                	<img src="https://digitalbankdev.wpenginepowered.com/wp-content/uploads/2025/02/generic_avatar_@2x.png" alt="no results">
								</div>
                                <div class="speaker-info">
                                    <div class="speaker-info-name">No speakers match the search criteria</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`;
          } else {
            noResultsMsg.innerHTML = "";
          }
        }
      });
    }
  });
});
/******/ })()
;
//# sourceMappingURL=view.js.map