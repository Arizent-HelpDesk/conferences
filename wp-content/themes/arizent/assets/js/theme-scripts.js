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

const getNavHeight = () => {
    const primaryNav = document.querySelector('.site-header'); // Change selector as needed
    const secondaryNav = document.querySelector('.secondary-navigation'); // Change selector if needed
    return (primaryNav?.offsetHeight || 0) + (secondaryNav?.offsetHeight || 0);
};

const scrollToTarget = (targetId) => {
    const target = document.querySelector(targetId);
    if (target) {
        const offset = getNavHeight();
        const targetPosition = target.getBoundingClientRect().top + window.scrollY - offset;

        window.scrollTo({
            top: targetPosition,
            behavior: 'smooth'
        });
    }
};

document.addEventListener("DOMContentLoaded", function() {
    // Handle smooth scrolling for all anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            history.pushState(null, null, targetId); // Update URL without reloading
            scrollToTarget(targetId);
        });
    });

    // Handle anchor links when coming from another page
    if (window.location.hash) {
        setTimeout(() => {
            if (document.querySelector(window.location.hash)) {
                scrollToTarget(window.location.hash);
            }
        }, 400);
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