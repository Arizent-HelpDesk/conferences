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
            <path d="M8.53268 25.3332L6.66602 23.4665L14.1327 15.9998L6.66602 8.53317L8.53268 6.6665L15.9993 14.1332L23.466 6.6665L25.3327 8.53317L17.866 15.9998L25.3327 23.4665L23.466 25.3332L15.9993 17.8665L8.53268 25.3332Z" fill="#FFFFFF"/>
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
  function checkScrollPosition(causalEl, effectedEl) {
    if (!causalEl || !effectedEl) return;
    const EPS = 1; // tolerate sub-pixel rounding
    const isScrollable = causalEl.scrollHeight - causalEl.clientHeight > EPS;

    // show/hide prompt if the content actually scrolls
    effectedEl.style.display = isScrollable ? 'flex' : 'none';

    // toggle at-bottom when near the end
    if (isScrollable) {
      const isAtBottom = causalEl.scrollTop >= causalEl.scrollHeight - causalEl.clientHeight - EPS;
      effectedEl.classList.toggle('at-bottom', isAtBottom);
    } else {
      effectedEl.classList.add('at-bottom'); // if no scrolling, keep it “hidden” state
    }
  }
  const formatSessionDate = dateString => {
    const date = new Date(dateString); // Convert string to a Date object
    const options = {
      weekday: 'long',
      year: 'numeric',
      month: 'long',
      day: 'numeric',
      timeZone: 'UTC'
    };
    return date.toLocaleDateString('en-US', options); // Format as "Monday, June 2, 2025"
  };

  // Helper to render modal content
  function renderModalContent(modal, speakerData, isAward, blockConfig, modalClose) {
    const textColor = blockConfig.modal_header_text_color;
    if (modal && textColor) {
      modal.style.setProperty('--modal-header-text-color', textColor);
    }
    const header = modal.querySelector(".speaker-modal-header");
    const body = modal.querySelector(".speaker-modal-body");
    const speakerScrollPrompt = modal.querySelector('.speaker-scroll-prompt-arrow');
    const isRegistrationOpen = blockConfig.regstration_open;
    const shouldHideRankBox = speakerData.award?.award_year?.term_id === 9 && speakerData.award?.award_term?.term_id === 14 || speakerData.award?.award_year?.term_id === 10 && speakerData.award?.award_term?.term_id === 14 || speakerData.award?.award_year?.term_id === 19 && speakerData.award?.award_term?.term_id === 41;
    const socials = [];
    if (speakerData.socials?.linkedin && blockConfig.social_icons?.linkedin) {
      socials.push(`<a href="${speakerData.socials.linkedin}" target="_blank">
					<img src="${blockConfig.social_icons.linkedin}" />
				</a>`);
    }
    if (speakerData.socials?.twitter && blockConfig.social_icons?.x) {
      socials.push(`<a href="${speakerData.socials.twitter}" target="_blank">
					<img src="${blockConfig.social_icons.x}" />
				</a>`);
    }
    const sessionsHTML = Array.isArray(speakerData.sessions) && speakerData.sessions.length ? speakerData.sessions.map(session => `
                <div class="speaker-modal-session-wrapper">
                    <div class="speaker-modal-session-details-wrapper">
                        <div class="speaker-modal-session-detail-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M14.5 18C13.8 18 13.2083 17.7583 12.725 17.275C12.2417 16.7917 12 16.2 12 15.5C12 14.8 12.2417 14.2083 12.725 13.725C13.2083 13.2417 13.8 13 14.5 13C15.2 13 15.7917 13.2417 16.275 13.725C16.7583 14.2083 17 14.8 17 15.5C17 16.2 16.7583 16.7917 16.275 17.275C15.7917 17.7583 15.2 18 14.5 18ZM5 22C4.45 22 3.97917 21.8042 3.5875 21.4125C3.19583 21.0208 3 20.55 3 20V6C3 5.45 3.19583 4.97917 3.5875 4.5875C3.97917 4.19583 4.45 4 5 4H6V2H8V4H16V2H18V4H19C19.55 4 20.0208 4.19583 20.4125 4.5875C20.8042 4.97917 21 5.45 21 6V20C21 20.55 20.8042 21.0208 20.4125 21.4125C20.0208 21.8042 19.55 22 19 22H5ZM5 20H19V10H5V20ZM5 8H19V6H5V8Z" fill="black"/>
                            </svg>
                            <div>${formatSessionDate(session.date)}</div>
                        </div>
                        <div class="speaker-modal-session-detail-item">
                            <div class="speaker-modal-session-detail-time">${session.startTime} - ${session.endTime}</div>
                        </div>
                    </div>
                    <div class="speaker-modal-session-title"><a href="${session.link}" target="_blank">${session.title}</a></div>
                </div>
            `).join('') : '';
    const embargoPairs = Array.isArray(blockConfig.embargo_pairs) ? blockConfig.embargo_pairs : [];
    const isEmbargoedPair = (awardTermId, yearTermId) => embargoPairs.some(p => p.award === awardTermId && p.year === yearTermId);
    const allAwardsHTML = Array.isArray(speakerData.all_awards) && speakerData.all_awards.length ? speakerData.all_awards.filter(award => {
      const isDuplicateOfPrimary = award.award_name.term_id === speakerData.award?.award_term?.term_id && award.year_awarded.term_id === speakerData.award?.award_year?.term_id;
      const embargoed = isEmbargoedPair(award.award_name.term_id, award.year_awarded.term_id);
      return !isDuplicateOfPrimary && !embargoed;
    }).sort((a, b) => {
      const yearA = parseInt(a.year_awarded.name, 10);
      const yearB = parseInt(b.year_awarded.name, 10);
      return yearB - yearA;
    }).map(award => {
      const isSameAsHiddenPrimary = shouldHideRankBox && award.award_name.term_id === speakerData.award?.award_term?.term_id && award.year_awarded.term_id === speakerData.award?.award_year?.term_id;
      return `
						<div class="speaker-previous-award">
							${!isSameAsHiddenPrimary && award.award_rank ? `<div class="modal-rank-box"><span>${award.award_rank}</span></div>` : ''}
							<div class="modal-award-name">${award.year_awarded.name} ${award.award_name.name}</div>
						</div>`;
    }).join('') : '';
    header.style.backgroundImage = `url(${speakerData.background_texture})`;
    header.innerHTML = `
			<div class="speaker-modal-header-content-wrapper mobile-header">
				${isAward && speakerData.award?.award_rank ? `<div class="speaker-modal-respective-award-top">${speakerData.award.award_year.name + ' ' + speakerData.award.award_term.name}</div>` : ''}
				<div class="speaker-modal-header-inner-content-wrapper">
					<div class="speaker-modal-image-wrapper">
						<img src="${speakerData.speaker_image}" alt="${speakerData.name}">
						${isAward && speakerData.award?.award_rank && !shouldHideRankBox ? `<div class="speaker-image-overlay rank-box">
								<span>${speakerData.award.award_rank}</span>
								</div>` : speakerData.company_logo ? `<div class="speaker-image-overlay company-logo">
									<img src="${speakerData.company_logo}" alt="${speakerData.company || ''}">
								</div>` : ""}
					</div>
					<div class="speaker-modal-info-wrapper">
						<div class="speaker-modal-name">${speakerData.first_name || ""} ${speakerData.last_name || speakerData.name}</div>
						${speakerData.job_title ? `<div class="speaker-modal-job">${speakerData.job_title}</div>` : ""}
						${speakerData.company ? `<div class="speaker-modal-company">${speakerData.company}</div>` : ""}
						${socials.length ? `<div class="speaker-socials-wrapper">${socials.join(" ")}</div>` : ""}
					</div>
				</div>
			</div>
			<div class="speaker-modal-header-content-wrapper desktop-header">
				<div class="speaker-modal-image-wrapper">
					<img src="${speakerData.speaker_image}" alt="${speakerData.name}">
					${isAward && speakerData.award?.award_rank && !shouldHideRankBox ? `<div class="speaker-image-overlay rank-box">
							<span>${speakerData.award.award_rank}</span>
							</div>` : speakerData.company_logo ? `<div class="speaker-image-overlay company-logo">
								<img src="${speakerData.company_logo}" alt="${speakerData.company || ''}">
							</div>` : ""}
				</div>
				<div class="speaker-modal-info-wrapper">
					${isAward && speakerData.award?.award_rank ? `<div class="speaker-modal-respective-award">${speakerData.award.award_year.name + ' ' + speakerData.award.award_term.name}</div>` : ''}
					<div class="speaker-modal-name">${speakerData.first_name || ""} ${speakerData.last_name || speakerData.name}</div>
					${speakerData.job_title ? `<div class="speaker-modal-job">${speakerData.job_title}</div>` : ""}
					${speakerData.company ? `<div class="speaker-modal-company">${speakerData.company}</div>` : ""}
					${socials.length ? `<div class="speaker-socials-wrapper">${socials.join(" ")}</div>` : ""}
				</div>
			</div>
		`;
    body.innerHTML = `
			${speakerData.description ? `<div class="speaker-modal-description">${speakerData.description}</div>` : ''}
			${isAward && speakerData.award?.award_editorial_link ? `<div class="speaker-modal-award-editorial-link">
						<a href="${speakerData.award.award_editorial_link}" target="_blank">
							<span>Read full bio</span>
							<svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#121212"><path d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h280v80H200v560h560v-280h80v280q0 33-23.5 56.5T760-120H200Zm188-212-56-56 372-372H560v-80h280v280h-80v-144L388-332Z"></path></svg>
						</a>
					</div>` : ''}
			${allAwardsHTML ? `<div class="speaker-modal-previous-awards-wrapper">
					<div class="speaker-modal-section-header">Distinguished Recognitions</div>
					<div class="speaker-modal-awards-list-wrapper">
					${allAwardsHTML}
					</div>
				</div>` : ''}
			${sessionsHTML ? `
                <div class="speaker-modal-sessions">
                    <div>
                        <div class="speaker-modal-section-header">Featured Sessions</div>
                        <div class="speaker-modal-sessions-list-wrapper">${sessionsHTML}</div>
                    </div>
                </div>` : ''}
		`;

    // Scroll prompt logic
    if (body && speakerScrollPrompt) {
      body.scrollTop = 0;

      // Store the scroll handler directly on the modal element
      modal.onModalScroll = () => checkScrollPosition(body, speakerScrollPrompt);
      body.addEventListener('scroll', modal.onModalScroll);

      // Initial state check
      checkScrollPosition(body, speakerScrollPrompt);

      // === Auto-scroll behavior ===
      const scrollSpeed = 2; // pixels per frame
      const scrollDelay = 10; // interval in ms

      const startAutoScroll = () => {
        if (modal.scrollInterval) return; // prevent duplicates
        modal.scrollInterval = setInterval(() => {
          body.scrollTop += scrollSpeed;
        }, scrollDelay);
      };
      const stopAutoScroll = () => {
        clearInterval(modal.scrollInterval);
        modal.scrollInterval = null;
      };

      // Bind pointer events (works for both mouse and touch)
      speakerScrollPrompt.addEventListener('pointerdown', startAutoScroll);
      speakerScrollPrompt.addEventListener('pointerup', stopAutoScroll);
      speakerScrollPrompt.addEventListener('pointerleave', stopAutoScroll);
    }
  }

  // Main init for each block
  document.querySelectorAll(".speaker-block").forEach(block => {
    const blockId = block.id;
    const modal = createModal(blockId);
    modal.scrollInterval = null;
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
          let firstVisibleTab = null; // any content (speakers or embargo notice)
          let firstTabWithSpeakers = null; // strictly at least one speaker

          tabs.forEach(tab => {
            const groupId = tab.dataset.groupId;
            const groupWrapper = yearGroup.querySelector(`.group-wrapper[data-group-id="${groupId}"]`);
            const hasSpeakers = groupWrapper && groupWrapper.querySelectorAll(".speaker-card").length > 0;
            const hasEmbargoNotice = groupWrapper && !!groupWrapper.querySelector(".speaker-embargo-notice");
            const hasContent = hasSpeakers || hasEmbargoNotice;
            if (hasContent) {
              tab.style.display = "";
              if (!firstVisibleTab) firstVisibleTab = tab;
              if (!firstTabWithSpeakers && hasSpeakers) firstTabWithSpeakers = tab;
            } else {
              tab.style.display = "none";
            }
          });
          const activeTab = block.querySelector(".taxonomy-tab.active");
          const activeGroupId = activeTab?.dataset.groupId;
          const activeGroupWrapper = yearGroup.querySelector(`.group-wrapper[data-group-id="${activeGroupId}"]`);
          const stillVisible = activeGroupWrapper && (activeGroupWrapper.querySelectorAll(".speaker-card").length > 0 || !!activeGroupWrapper.querySelector(".speaker-embargo-notice"));

          // Prefer the first tab with speakers; if none, fall back to first visible tab
          if (!stillVisible) {
            if (firstTabWithSpeakers) {
              firstTabWithSpeakers.click();
            } else if (firstVisibleTab) {
              firstVisibleTab.click();
            }
          }
        }
      });
    }
    function updateCTA(blockEl) {
      const wrapper = blockEl.querySelector('.speaker-block-cta-wrapper');
      if (!wrapper) return;
      const button = wrapper.querySelector('.speaker-block-button');
      if (!button) return;
      const activeTab = blockEl.querySelector('.tab-navigation .taxonomy-tab.active');
      const groupUrl = activeTab?.dataset.ctaUrl || '';
      const groupTarget = activeTab?.dataset.ctaTarget || '_top';
      const groupText = activeTab?.dataset.ctaText || '';
      const globalUrl = button.dataset.globalCtaUrl || '';
      const globalTarget = button.dataset.globalCtaTarget || '_top';
      const globalText = button.dataset.globalCtaText || '';
      if (groupUrl) {
        button.setAttribute('href', groupUrl);
        button.setAttribute('target', groupTarget);
        button.textContent = groupText || globalText || 'Learn More';
        wrapper.style.display = '';
      } else if (globalUrl) {
        button.setAttribute('href', globalUrl);
        button.setAttribute('target', globalTarget);
        button.textContent = globalText || 'Learn More';
        wrapper.style.display = '';
      } else {
        wrapper.style.display = 'none';
      }
    }
    if (yearSelect) {
      yearSelect.addEventListener("change", () => {
        const selectedYearId = yearSelect.value;
        const activeTab = block.querySelector(".tab-navigation .taxonomy-tab.active");
        const selectedGroupId = activeTab ? activeTab.dataset.groupId : null;
        showRelevantGroups(selectedYearId, selectedGroupId);
        updateCTA(block);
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
          updateCTA(block);
        });
      });

      // Initialize selection preferring the first tab with speakers
      const initialYearId = yearSelect ? yearSelect.value : block.querySelector(".speaker-year-group")?.dataset.yearId;
      showRelevantGroups(initialYearId);
      const yearGroup = Array.from(yearGroups).find(yg => yg.dataset.yearId === initialYearId);
      let firstVisibleTab = null;
      let firstTabWithSpeakers = null;
      tabButtons.forEach(btn => {
        const groupId = btn.dataset.groupId;
        const groupWrapper = yearGroup?.querySelector(`.group-wrapper[data-group-id="${groupId}"]`);
        const hasSpeakers = groupWrapper && groupWrapper.querySelectorAll(".speaker-card").length > 0;
        const hasEmbargoNotice = groupWrapper && !!groupWrapper.querySelector(".speaker-embargo-notice");
        const hasContent = hasSpeakers || hasEmbargoNotice;
        if (hasContent && !firstVisibleTab) firstVisibleTab = btn;
        if (hasSpeakers && !firstTabWithSpeakers) firstTabWithSpeakers = btn;
      });
      const chosen = firstTabWithSpeakers || firstVisibleTab || tabButtons[0];
      if (chosen) {
        tabButtons.forEach(b => b.classList.remove("active"));
        chosen.classList.add("active");
        showRelevantGroups(initialYearId, chosen.dataset.groupId);
        updateCTA(block);
      }
    } else if (yearSelect) {
      showRelevantGroups(yearSelect.value);
    }

    // Modal open/close
    function openModal(speakerCard) {
      const speakerData = JSON.parse(speakerCard.dataset.speakerInfo || "{}");
      const isAward = !!speakerData.award;
      const block = speakerCard.closest('.speaker-block');
      const configAttr = block?.getAttribute('data-block-config');
      let blockConfig = {};
      try {
        blockConfig = JSON.parse(configAttr);
      } catch (e) {
        console.error('Failed to parse block config:', e);
      }
      renderModalContent(modal, speakerData, isAward, blockConfig, modalClose);
      const url = new URL(window.location.href);
      url.searchParams.set("speaker_id", speakerData.id);
      url.searchParams.set("block_id", blockId);
      history.pushState(null, "", url.toString());
      modal.classList.remove("hidden");
      dataLayerPush("conferenceVirtualPageView", speakerData);
    }
    function closeModal() {
      const body = modal.querySelector('.speaker-modal-body');
      if (body && modal.onModalScroll) {
        body.removeEventListener('scroll', modal.onModalScroll);
        modal.onModalScroll = null;
      }
      const prompt = modal.querySelector('.speaker-scroll-prompt-arrow');
      if (prompt) {
        prompt.classList.add('at-bottom'); // reset position
        prompt.style.display = 'flex'; // reset visibility
      }
      if (modal.scrollInterval) {
        clearInterval(modal.scrollInterval);
        modal.scrollInterval = null;
      }
      modal.classList.add("hidden");
      // Remove the speaker_id parameter from the URL
      const url = new URL(window.location.href);
      url.searchParams.delete("speaker_id");
      url.searchParams.delete("block_id");
      history.replaceState(null, "", url.toString());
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