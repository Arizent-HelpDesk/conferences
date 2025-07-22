/******/ (() => { // webpackBootstrap
/*!*********************************!*\
  !*** ./src/speakers-v2/view.js ***!
  \*********************************/
document.addEventListener('DOMContentLoaded', () => {
  const yearSelector = document.getElementById('speaker-year-selector');
  const tabButtons = document.querySelectorAll('.tab-button');
  const groups = document.querySelectorAll('.group-wrapper');
  const modal = document.querySelector('.speaker-modal');
  function hasFade(el, className) {
    return el.classList.contains(className);
  }
  function applyFadeTransition(el, type) {
    if (type === 'in') {
      if (!hasFade(el, 'fade-in')) {
        el.classList.remove('fade-out');
        el.classList.add('fade-in');
        el.style.display = 'block';
      }
    } else {
      if (!hasFade(el, 'fade-out')) {
        el.classList.remove('fade-in');
        el.classList.add('fade-out');
        setTimeout(() => el.style.display = 'none', 300);
      }
    }
  }
  function updateVisibleGroups() {
    const activeYear = yearSelector?.value;
    const activeTab = document.querySelector('.tab-button.active')?.dataset.tab;
    groups.forEach(group => {
      const groupData = JSON.parse(group.dataset.groupInfo);
      const yearMatch = !activeYear || groupData.year_id === activeYear;
      const tabMatch = !activeTab || group.dataset.tabIndex === activeTab;
      const shouldShow = yearMatch && tabMatch;
      applyFadeTransition(group, shouldShow ? 'in' : 'out');
    });
  }
  function setInitialTab() {
    const firstTab = document.querySelector('.tab-button');
    if (firstTab) {
      firstTab.classList.add('active');
    }
  }
  function attachClickHandlers() {
    tabButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        tabButtons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        updateVisibleGroups();
      });
    });
    yearSelector?.addEventListener('change', () => {
      updateVisibleGroups();
    });
    document.querySelectorAll('.speaker-card').forEach(card => {
      card.addEventListener('click', () => {
        const data = JSON.parse(card.dataset.speakerInfo);
        renderModal(data);
      });
    });
  }
  function renderModal(data) {
    modal.innerHTML = `
        <div class="modal-content">
          <button class="modal-close">&times;</button>
          <h2>${data.name}</h2>
          <p>${data.job_title}, ${data.company}</p>
          <div>${data.description}</div>
        </div>
      `;
    modal.classList.add('open');
    modal.querySelector('.modal-close').addEventListener('click', () => {
      modal.classList.remove('open');
    });
  }
  setInitialTab();
  attachClickHandlers();
  updateVisibleGroups();
});
/******/ })()
;
//# sourceMappingURL=view.js.map