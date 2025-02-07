document.addEventListener('DOMContentLoaded', function () {
    const slide = document.querySelector(".logos-slide");
    const clone = slide.cloneNode(true);
    slide.parentNode.appendChild(clone);
});