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

document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            
            if (target) {
                const offset = getNavHeight(); // Dynamically get nav height
                const targetPosition = target.getBoundingClientRect().top + window.scrollY - offset;

                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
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