// ====== COOKIE HELPERS ====== 
function setCookie(name, value, expires) {
    var d = new Date();
    var exdays = expires || 0;
    d.setTime(d.getTime() + exdays * 24 * 60 * 60 * 1000);
    var expires = "expires=" + d.toUTCString();
    document.cookie = name + "=" + value + ";" + expires + ";path=/";
}

function getCookieValue(name) {
    var re = new RegExp(name + "=([^ ;]+)");
    var val = document.cookie.match(re);
    return val ? val[1] : null;
}

// OTHER USEFUL HELPERS
function getOtherReferrer() {
    return sessionStorage.getItem('other_referrer');
}

function setOtherReferrer() {
    if (!sessionStorage.getItem('other_referrer')) {
        var referrer = window.parent.document.referrer;
        sessionStorage.setItem('other_referrer', referrer);
    }
}

// USAGE
var utm_params = {
    utm_source: getCookieValue("sm_utm_source"),
    utm_medium: getCookieValue("sm_utm_medium"),
    utm_campaign: getCookieValue("sm_utm_campaign"),
    utm_content: getCookieValue("sm_utm_content"),
    utm_term: getCookieValue("sm_utm_term")
}

const urlParams = new URLSearchParams(location.search);
//Adjust utmNames if needed
const utmNames = ["utm_source", "utm_medium", "utm_campaign", "utm_content", "utm_term"];
utmNames.forEach(utmName => {
    const utmValue = urlParams.get(utmName);
    if (utmValue) {
        setCookie("sm_"+utmName, utmValue, 1); //Add time to live if needed
    }
})

// helpers 
function getPushableData(event, trackingData) {
    if(!event && trackingData) return;
    return {
        'event': event, 
        [event+"Data"]: trackingData
    };
};

function dataLayerPush(event, eventData){
    if(!event && !eventData) return;
    var dataLayer = window.dataLayer || [];
    dataLayer.push(getPushableData(event, eventData));
};

document.addEventListener("DOMContentLoaded", function () {

    // ====== ANHCOR LINKING ======
    const getNavHeight = () => {
        const primaryNav = document.querySelector('.site-header'); 
        const secondaryNav = document.querySelector('.secondary-navigation');
        return (primaryNav?.offsetHeight || 0) + (secondaryNav?.offsetHeight || 0);
    };

    const scrollToTarget = (targetId, instant = false) => {
        const target = document.querySelector(targetId);
        if (!target) return;

        const offset = getNavHeight();
        const targetPosition = target.getBoundingClientRect().top + window.scrollY - offset;

        window.scrollTo({
            top: targetPosition,
            behavior: instant ? 'auto' : 'smooth'
        });
    };

    // Override anchor clicks to prevent full URL reload
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');

            // Update the URL hash without reloading the page
            history.pushState(null, null, targetId);

            // Smoothly scroll to the target section
            scrollToTarget(targetId);
        });
    });

    // Prevent instant jumping on page load by checking for a hash
    if (window.location.hash) {
        const hash = window.location.hash;

        history.replaceState(null, null, window.location.pathname);

        setTimeout(() => {
            scrollToTarget(hash);
            history.pushState(null, null, hash);
        }, 100); // Delay to ensure the DOM is fully loaded
    }
    
});

(function () {
    var videos = document.querySelectorAll("video");

    //using stalled event for error
    var videoEvents = [
        "canplay",
        "play",
        "pause",
        "ended",
        "stalled",
        "error",
    ];

    videos.forEach((video) => {
        videoEvents.forEach((event) =>
            addVideoEventsListener(video, event, actionHandler)
        );
    });

    function addVideoEventsListener(video, event, eventListener) {
        video.addEventListener(event, eventListener, false);
    }

    function actionHandler(e) {
        var videoEvent = e,
            videoEl = e.target,
            action = getVideoAction(videoEvent.type),
            isInteractionHit = action == "play" || action == "pause",
            eventName = "videoAction",
            id,
            title,
            obj,
            dataLayer;

        id = videoEl.id || "unknown-id"; 
        title = videoEl.getAttribute("title") || "Untitled Video";

        obj = {
            event: eventName,
            videoActionData: {
                id: id,
                title: title,
                action: action,
                nonInteractionHit: !isInteractionHit,
            },
        };
        dataLayer = window.dataLayer || [];
        dataLayer.push(obj);
    }

    function getVideoAction(eventType) {
        var action;
        switch (eventType) {
            case "canplay":
                action = "Video Load";
                break;
            case "play":
                action = "Video Play";
                break;
            case "pause":
                action = "Video Pause";
                break;
            case "ended":
                action = "Video End";
                break;
            case "error":
                action = "Error";
                break;
        }

        return action;
    }
})();

