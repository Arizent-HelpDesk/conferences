document.addEventListener('DOMContentLoaded', function () {
    setupSpeakerClickHandlers();
    setupSpeakerGroupDisplay();
  });
  
  // 🧠 Group Visibility Logic (Tabbed/List + Year Dropdown Support)
  function setupSpeakerGroupDisplay() {
    const speakerBlock = document.querySelector('.speaker-block');
    if (!speakerBlock) return;
  
    const tabButtons = speakerBlock.querySelectorAll('.speaker-tabs .tab-button');
    const yearDropdown = speakerBlock.querySelector('.speaker-year-dropdown select');
    const groupWrappers = speakerBlock.querySelectorAll('.group-wrapper[data-group-info]');
    const isTabbed = tabButtons.length > 0;
    const isMultiYear = !!yearDropdown;
  
    let activeTabTermId = isTabbed ? tabButtons[0].dataset.termId : null;
    let activeYearId = isMultiYear ? yearDropdown.value : null;
  
    function parseData(el) {
      try {
        return JSON.parse(el.getAttribute('data-group-info'));
      } catch {
        return {};
      }
    }
  
    function updateVisibleGroups() {
      groupWrappers.forEach(wrapper => {
        const data = parseData(wrapper);
        const matchesTab = !isTabbed || data.term_id == activeTabTermId;
        const matchesYear = !isMultiYear || data.year_id == activeYearId;
  
        if (matchesTab && matchesYear) {
          wrapper.style.display = '';
          wrapper.classList.add('active');
        } else {
          wrapper.style.display = 'none';
          wrapper.classList.remove('active');
        }
      });
    }
  
    if (isTabbed) {
      tabButtons.forEach(tab => {
        tab.addEventListener('click', () => {
          activeTabTermId = tab.dataset.termId;
          tabButtons.forEach(btn => btn.classList.remove('active'));
          tab.classList.add('active');
          updateVisibleGroups();
        });
      });
    }
  
    if (isMultiYear) {
      yearDropdown.addEventListener('change', () => {
        activeYearId = yearDropdown.value;
        updateVisibleGroups();
      });
    }
  
    // Initial render
    updateVisibleGroups();
  }
  
  // Modal/Page Handling for Speaker Cards
  function setupSpeakerClickHandlers() {
    document.querySelectorAll('.speaker-card').forEach(card => {
      if (card.dataset.listenerAttached === 'true') return;
      card.dataset.listenerAttached = 'true';
  
      card.addEventListener('click', () => {
        const speakerData = JSON.parse(card.dataset.speakerInfo || '{}');
        const groupEl = card.closest('.group-wrapper');
        const groupData = JSON.parse(groupEl?.dataset.groupInfo || '{}');
  
        const modalPayload = {
          ...speakerData,
          group: groupData,
        };
  
        if (modalPayload.group.click_behavior === 'modal') {
          modalPayload.group.taxonomy_source === 'award'
            ? openAwardModal(modalPayload)
            : openGeneralModal(modalPayload);
        } else if (modalPayload.group.click_behavior === 'page') {
          const url = modalPayload.permalink || `/speaker/${modalPayload.slug}`;
          window.open(url, '_blank');
        }
      });
    });
  }
  
  function openAwardModal(data) {
    alert('AWARD MODAL');
  }
  
  function openGeneralModal(data) {
    alert('GENERAL MODAL');
  }
  