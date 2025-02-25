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