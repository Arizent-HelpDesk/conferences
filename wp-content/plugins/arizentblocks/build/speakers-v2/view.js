/******/ (() => { // webpackBootstrap
/*!*********************************!*\
  !*** ./src/speakers-v2/view.js ***!
  \*********************************/
document.addEventListener('DOMContentLoaded', function () {
  // TAB FUNCTIONALITY
  const tabButtons = document.querySelectorAll('.tab-button');
  const tabPanels = document.querySelectorAll('.speaker-group-tab');
  if (!tabButtons.length || !tabPanels.length) return;
  let currentIndex = 0;
  tabButtons[currentIndex].classList.add('active');
  tabPanels[currentIndex].classList.add('active', 'fade-in');
  tabButtons.forEach((button, index) => {
    button.addEventListener('click', function () {
      if (index === currentIndex) return; // Skip if same tab

      // Buttons
      tabButtons.forEach(btn => btn.classList.remove('active'));
      button.classList.add('active');

      // Panels
      const currentPanel = tabPanels[currentIndex];
      const nextPanel = tabPanels[index];
      currentPanel.classList.remove('fade-in');
      currentPanel.classList.add('fade-out');

      // Wait for fade-out before switching
      setTimeout(() => {
        currentPanel.classList.remove('active', 'fade-out');
        nextPanel.classList.add('active', 'fade-in');
        currentIndex = index;
      }, 200); // match fade-out duration
    });
  });

  // SPEAKER CARD CLICK FUNCTION
  // MODAL || PAGE
  document.querySelectorAll('.speaker-card').forEach(card => {
    card.addEventListener('click', () => {
      const speakerData = JSON.parse(card.dataset.speakerInfo);
      const groupEl = card.closest('.group-wrapper');
      const groupData = JSON.parse(groupEl.dataset.groupInfo);
      console.log(groupData);
      if (speakerData.click_behavior === 'modal') {
        if (speakerData.taxonomy_source === 'award') {
          console.log('award', speakerData); // Specific layout for award modal
        } else {
          console.log('general', speakerData); // Default modal layout
        }
      } else if (speakerData.click_behavior === 'page') {
        // the link actually uses the speaker slug BUT the permalink should always be returned. If there is an error in firing the page, its best to just fire a small notice saying the page you are trying to reach is currently unavailable (either modal or page)
        const speakerPageUrl = speakerData.permalink || `/speaker/${speakerData.id}`;
        // this is ok for now - but breadcrumb trail should be established so we don't need to open new tabs
        window.open(speakerPageUrl, '_blank');
      }
    });
  });
  function openAwardModal(speakerData) {
    alert('AWARD MODAL', speakerData);
  }
  function openGeneralModal(speakerData) {
    alert('GENERAL MODAL', speakerData);
  }
});
/******/ })()
;
//# sourceMappingURL=view.js.map