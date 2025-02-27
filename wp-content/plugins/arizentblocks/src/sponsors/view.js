document.addEventListener("DOMContentLoaded", function () {
    const modal = document.querySelector("#sponsor-modal");
    const modalClose = document.querySelector(".sponsor-modal-close");
    const learnMoreButtons = document.querySelectorAll(".sponsor-learn-more");

    // Elements inside modal to update dynamically
    const modalLogoEl = document.querySelector(".modal-sponsor-logo");
    const modalDemoEl = document.querySelector(".modal-sponsor-demo-callout");
    const modalNameEl = document.querySelector(".modal-sponsor-name");
    const modalDescriptionEl = document.querySelector(".modal-sponsor-description");
    const modalLinkEl = document.querySelector(".modal-sponsor-link");
    // const modalSessionsEl = document.querySelector(".modal-sponsor-sessions");
    const modalSponsorProductEl = document.querySelector(".modal-sponsor-product");
    const modalSponsorVideoEl = document.querySelector(".modal-sponsor-video");
    const modalSponsorDemoEl = document.querySelector(".modal-sponsor-demo-wrapper");
    const modalSponsorResourceWrapper = document.querySelector(".modal-sponsor-resource-wrapper");

    function openModal(sponsorItem) {
        const sponsorId = sponsorItem.getAttribute("data-sponsor-id");
        const sponsorName = sponsorItem.getAttribute("data-sponsor-name");
        const sponsorProduct = sponsorItem.getAttribute("data-sponsor-product");
        const sponsorDescription = sponsorItem.getAttribute("data-sponsor-description");
        // const sponsorTier = sponsorItem.getAttribute("data-sponsor-tier");
        const sponsorType = sponsorItem.getAttribute("data-sponsor-type");
        const sponsorLogo = sponsorItem.getAttribute("data-sponsor-logo");
        const sponsorUrl = sponsorItem.getAttribute("data-sponsor-url");
        const sponsorVideo = sponsorItem.getAttribute("data-sponsor-video");
        const sponsorResources = JSON.parse(sponsorItem.getAttribute("data-sponsor-resources") || "[]");
        const sponsorDemoDetails = JSON.parse(sponsorItem.getAttribute("data-sponsor-demos") || "[]");
        // const sessions = JSON.parse(sponsorItem.getAttribute("data-sessions") || "[]");
        const modalType = 'Sponsor';
        const sponsorData = {sponsorId, sponsorName, sponsorType, modalType};
        // Update modal content
        modalLogoEl.src = sponsorLogo || "";
        if (sponsorType === 'Demo') {
            modalDemoEl.style.display = "block";
        } else {
            modalDemoEl.style.display = "none";
        }
        modalNameEl.textContent = sponsorName;
        modalSponsorProductEl.textContent = sponsorProduct ? /* "Product: " + */ sponsorProduct : "";
        modalDescriptionEl.innerHTML = sponsorDescription;

        if (sponsorUrl) {
            modalLinkEl.href = sponsorUrl;
            modalLinkEl.textContent = sponsorUrl;
            modalLinkEl.style.display = "block";
        } else {
            modalLinkEl.style.display = "none";
        }

        if (sponsorVideo) {
            modalSponsorVideoEl.src = sponsorVideo;
            modalSponsorVideoEl.style.display = "block";
        } else {
            modalSponsorVideoEl.style.display = "none";
        }

        modalSponsorDemoEl.innerHTML = "";
        if (sponsorDemoDetails.length > 0) {
            sponsorDemoDetails.forEach(demo => {
                modalSponsorDemoEl.innerHTML += `
                <div class="modal-sponsor-demo-item">
                    <div class="modal-sponsor-demo-title">${demo.demo_product}</div>
                    <div class="modal-sponsor-demo-description">${demo.demo_description}</div>
                </div>
                `;
            });
        }

        modalSponsorResourceWrapper.innerHTML = "";
        if (sponsorResources.length > 0) {
            sponsorResources.forEach(resource => {
                modalSponsorResourceWrapper.innerHTML += `
                <div class="modal-sponsor-resource-item">
                    <div class="modal-sponsor-resource-title">${resource.sponsor_resource_title}</div>
                    <div class="modal-sponsor-resource-content-wrapper">
                        <div class="modal-sponsor-resource-copy-wrapper">
                            <div class="modal-sponsor-resource-description">${resource.sponsor_resource_description}</div>
                            ${resource.sponsor_resource_cta_text && resource.sponsor_resource_downloadable_link ? `
                            <div class="modal-sponsor-resource-cta-wrapper">
                                <a href="${resource.sponsor_resource_downloadable_link}" target="_blank">${resource.sponsor_resource_cta_text}</a>
                            </div>` : ''}
                        </div>
                        ${resource.sponsor_resource_promo_image ?
                        `<div class="modal-sponsor-resource-image-wrapper">
                             <img src="${resource.sponsor_resource_promo_image}" alt="${resource.sponsor_resource_title}">
                        </div>` : ''}
                    </div>
                </div>
                `;
            });
        }

        /* 
        modalSessionsEl.innerHTML = "";
        if (sessions.length > 0) {
            modalSessionsEl.innerHTML = "<h3>Sessions</h3>";
            sessions.forEach(session => {
                modalSessionsEl.innerHTML += `
                    <div class="modal-sponsor-session-item">
                        <strong>${session.title}</strong> <br>
                        ${session.date} - ${session.startTime} to ${session.endTime} <br>
                        <a href="${session.link}" target="_blank">View Session</a>
                    </div>
                `;
            });
        }
        */

        // Update the URL with sponsor ID
        const url = new URL(window.location);
        url.searchParams.set("sponsor_id", sponsorId);
        window.history.pushState({}, "", url);

        // Show modal
        modal.classList.remove("hidden");
        dataLayerPush('conferenceVirtualPageView', sponsorData);
    }

    // Open Modal when clicking "Learn More"
    learnMoreButtons.forEach(button => {
        button.addEventListener("click", function () {
            const sponsorItem = this.closest(".sponsor-item");
            openModal(sponsorItem);
        });
    });

    // Close Modal
    function closeModal() {
        modal.classList.add("hidden");

        // Remove sponsor ID from URL
        const url = new URL(window.location);
        url.searchParams.delete("sponsor_id");
        window.history.pushState({}, "", url);
    }

    modalClose.addEventListener("click", closeModal);

    // Close modal if clicked outside content
    window.addEventListener("click", function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    // Open modal if sponsor_id exists in URL
    const urlParams = new URLSearchParams(window.location.search);
    const sponsorIdFromURL = urlParams.get("sponsor_id");
    if (sponsorIdFromURL) {
        const sponsorItem = document.querySelector(`.sponsor-item[data-sponsor-id="${sponsorIdFromURL}"]`);
        if (sponsorItem) {
            openModal(sponsorItem);
        }
    }
});
