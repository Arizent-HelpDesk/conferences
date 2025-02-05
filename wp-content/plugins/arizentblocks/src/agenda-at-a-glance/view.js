document.querySelectorAll('.agenda-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        document.querySelectorAll('.agenda-tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.agenda-day').forEach(day => day.classList.remove('active'));

        this.classList.add('active');
        document.querySelector(`.agenda-day[data-date="${this.dataset.date}"]`).classList.add('active');
    });
});