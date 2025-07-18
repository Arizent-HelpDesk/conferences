/******/ (() => { // webpackBootstrap
/*!*********************************!*\
  !*** ./src/speakers-v2/view.js ***!
  \*********************************/
document.addEventListener('DOMContentLoaded', function () {
  setupSpeakerClickHandlers();
  // Only run tab setup if tab structure is present
  if (document.querySelectorAll('.tab-button').length && document.querySelectorAll('.speaker-group-tab').length) {
    setupTabFunctionality();
  }
});

// TAB FUNCTIONALITY FUNCTION
function setupTabFunctionality() {
  const tabButtons = document.querySelectorAll('.tab-button');
  const tabPanels = document.querySelectorAll('.speaker-group-tab');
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
}

// SPEAKER CARD EVENT HANDLER FUNCTION
function setupSpeakerClickHandlers() {
  console.log('Running setupSpeakerClickHandlers');
  document.querySelectorAll('.speaker-card').forEach(card => {
    if (card.dataset.listenerAttached === 'true') return; // already handled
    card.dataset.listenerAttached = 'true';
    card.addEventListener('click', () => {
      console.log('Speaker card clicked!');
      const speakerData = JSON.parse(card.dataset.speakerInfo || '{}');
      const groupEl = card.closest('.group-wrapper');
      const groupData = JSON.parse(groupEl?.dataset.groupInfo || '{}');
      if (speakerData.click_behavior === 'modal') {
        if (groupData.taxonomy_source === 'award') {
          console.log('award', speakerData);
        } else {
          console.log('general', speakerData);
        }
      } else if (speakerData.click_behavior === 'page') {
        // fallback URL should use slug - but realistically should not hardcode the url here. should just notify user that the page they are looking for does not exist
        const speakerPageUrl = speakerData.permalink || `/speaker/${speakerData.id}`;
        window.open(speakerPageUrl, '_blank');
      }
    });
  });
}
function openAwardModal(speakerData) {
  alert('AWARD MODAL');
}
function openGeneralModal(speakerData) {
  alert('GENERAL MODAL');
}
/******/ })()
;
//# sourceMappingURL=view.js.map