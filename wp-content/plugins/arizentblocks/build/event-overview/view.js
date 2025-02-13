/******/ (() => { // webpackBootstrap
/*!************************************!*\
  !*** ./src/event-overview/view.js ***!
  \************************************/
document.addEventListener('DOMContentLoaded', function () {
  const youtubeFacades = document.querySelectorAll('.youtube-facade');
  youtubeFacades.forEach(function (facade) {
    const youtubeUrl = facade.dataset.youtubeUrl;
    console.log(youtubeUrl);
    const videoId = getYoutubeVideoId(youtubeUrl);
    console.log(videoId);
    if (videoId) {
      facade.style.backgroundImage = `url('https://img.youtube.com/vi/${videoId}/hqdefault.jpg')`;
      facade.innerHTML = `<button class="play-button" aria-label="Play video"></button>`;
      facade.addEventListener('click', function () {
        const iframe = document.createElement('iframe');
        iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
        iframe.setAttribute('frameborder', '0');
        iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture');
        iframe.setAttribute('allowfullscreen', '');
        facade.parentNode.replaceChild(iframe, facade);
      });
    }
  });
  function getYoutubeVideoId(url) {
    const match = url.match(/(?:https?:\/\/(?:www\.)?youtube\.com\/(?:embed\/|.*[?&]v=)|https?:\/\/(?:www\.)?youtu\.be\/)([^&#]+)/);
    return match ? match[1] : null;
  }
});
/******/ })()
;
//# sourceMappingURL=view.js.map