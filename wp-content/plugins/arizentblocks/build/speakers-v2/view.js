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

  // Year dropdown functionality
  const yearDropdown = document.getElementById('yearDropdown');
  if (yearDropdown) {
    yearDropdown.addEventListener('change', function () {
      const selectedYear = this.value;
      const currentUrl = new URL(window.location.href);

      // Update the year param in the URL without reloading
      currentUrl.searchParams.set('year', selectedYear);
      window.history.pushState({
        year: selectedYear
      }, '', currentUrl.toString());

      // Fetch new speakers based on the selected year
      loadSpeakers(selectedYear);
    });
  }

  // Optional: detect back/forward navigation
  window.addEventListener('popstate', function (event) {
    const year = new URL(window.location.href).searchParams.get('year');
    if (year) {
      loadSpeakers(year);
    }
  });

  // Run once on page load if a year is present in the URL
  const initialYear = new URL(window.location.href).searchParams.get('year');
  if (initialYear) {
    loadSpeakers(initialYear);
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

      // Merge both objects into one
      const modalPayload = {
        ...speakerData,
        group: groupData
      };
      if (modalPayload.group.click_behavior === 'modal') {
        if (modalPayload.group.taxonomy_source === 'award') {
          console.log('Modal Payload (static snapshot):', JSON.parse(JSON.stringify(modalPayload)));
        } else {
          console.log('general', modalPayload);
        }
      } else if (modalPayload.group.click_behavior === 'page') {
        // fallback URL should use slug - but realistically should not hardcode the url here. should just notify user that the page they are looking for does not exist
        const speakerPageUrl = modalPayload.permalink || `/speaker/${modalPayload.slug}`;
        window.open(speakerPageUrl, '_blank');
      }
    });
  });
}
function openAwardModal(modalPayload) {
  alert('AWARD MODAL');
}
function openGeneralModal(modalPayload) {
  alert('GENERAL MODAL');
}
/******/ })()
;
//# sourceMappingURL=view.js.map