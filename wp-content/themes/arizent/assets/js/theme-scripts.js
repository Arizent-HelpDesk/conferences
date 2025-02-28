/*
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
});
*/

document.addEventListener("DOMContentLoaded", function () {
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