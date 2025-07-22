function fadeInGroup(el) {
    if (el.classList.contains('fade-in') || el.classList.contains('active')) return;
    el.classList.add('fade-in');
    el.classList.add('active');
    el.classList.remove('fade-out');
  }
  
  function fadeOutGroup(el) {
    if (el.classList.contains('fade-out') || !el.classList.contains('active')) return;
    el.classList.remove('fade-in');
    el.classList.add('fade-out');
    setTimeout(() => {
      el.classList.remove('fade-out');
      el.classList.remove('active');
    }, 200);
  }
  
  function showGroupsForActiveTab(tabIndex, activeYearId) {
    document.querySelectorAll('.group-wrapper').forEach(wrapper => {
      const metadata = JSON.parse(wrapper.dataset.groupInfo);
      const matchesYear = metadata.year_id == activeYearId;
      const matchesTab = wrapper.dataset.tabIndex == tabIndex;
  
      if (matchesYear && matchesTab) {
        fadeInGroup(wrapper);
      } else {
        fadeOutGroup(wrapper);
      }
    });
  }
  
  function showGroupsForListView(activeYearId) {
    document.querySelectorAll('.group-wrapper').forEach(wrapper => {
      const metadata = JSON.parse(wrapper.dataset.groupInfo);
      if (metadata.year_id == activeYearId) {
        fadeInGroup(wrapper);
      } else {
        fadeOutGroup(wrapper);
      }
    });
  }
  
  function handleTabClicks(getActiveYearIdFn) {
    document.querySelectorAll('.tab-button').forEach(button => {
      button.addEventListener('click', () => {
        const tabIndex = button.dataset.tab;
        document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
        const activeYearId = getActiveYearIdFn();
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
      if (card.dataset.listenerAttached === 'true') return;
      card.dataset.listenerAttached = 'true';
      card.addEventListener('click', () => {
        const speakerData = JSON.parse(card.dataset.speakerInfo || '{}');
        const groupEl = card.closest('.group-wrapper');
        const groupData = JSON.parse(groupEl?.dataset.groupInfo || '{}');
  
        const modalPayload = {
          ...speakerData,
          group: groupData
        };
  
        if (modalPayload.group.click_behavior === 'modal') {
          if (modalPayload.group.taxonomy_source === 'award') {
            console.log("Modal Payload (static snapshot):", JSON.parse(JSON.stringify(modalPayload)));
          } else {
            console.log("general", modalPayload);
          }
        } else if (modalPayload.group.click_behavior === 'page') {
          const speakerPageUrl = modalPayload.permalink || `/speaker/${modalPayload.slug}`;
          window.open(speakerPageUrl, "_blank");
        }
      });
    });
  }
  
  document.addEventListener('DOMContentLoaded', () => {
    const showTabs = document.querySelector('.tab-buttons') !== null;
    const yearSelector = document.getElementById('speaker-year-selector');
    const getActiveYearId = () => yearSelector ? yearSelector.value : document.querySelector('.group-wrapper')?.dataset.groupInfo?.year_id;
    const activeYearId = getActiveYearId();
  
    if (showTabs) {
      document.querySelectorAll('.tab-button')[0]?.classList.add('active');
      showGroupsForActiveTab(0, activeYearId);
      handleTabClicks(getActiveYearId);
    } else {
      showGroupsForListView(activeYearId);
    }
  
    if (yearSelector) {
      handleYearDropdownChange(showTabs);
    }
  
    speakerClickHandler();
  });
  