document.addEventListener("DOMContentLoaded", function () {
    const modal = document.querySelector("#sponsor-modal");
    const modalClose = modal.querySelector(".sponsor-modal-close");
    const learnMoreButtons = document.querySelectorAll(".sponsor-learn-more");

    // Modal elements
    const modalLogoEl = modal.querySelector(".modal-sponsor-logo");
    const modalDemoEl = modal.querySelector(".modal-sponsor-flip-card-bug");
    const modalNameEl = modal.querySelector(".modal-sponsor-name");
    const modalDescriptionEl = modal.querySelector(".modal-sponsor-description");
    const modalLinkEl = modal.querySelector(".modal-sponsor-link");
    const modalSponsorProductEl = modal.querySelector(".modal-sponsor-product");
    const modalSponsorVideoEl = modal.querySelector(".modal-sponsor-video");
    const modalSponsorDemoEl = modal.querySelector(".modal-sponsor-demo-wrapper");
    const modalSponsorResourceWrapper = modal.querySelector(".modal-sponsor-resource-wrapper");

    /** 
     * Extracts sponsor data from the clicked item.
     */
    const getSponsorData = (sponsorItem) => {
        return {
            id: sponsorItem.getAttribute("data-sponsor-id"),
            name: sponsorItem.getAttribute("data-sponsor-name"),
            product: sponsorItem.getAttribute("data-sponsor-product"),
            description: sponsorItem.getAttribute("data-sponsor-description"),
            type: sponsorItem.getAttribute("data-sponsor-type"),
            logo: sponsorItem.getAttribute("data-sponsor-logo"),
            url: sponsorItem.getAttribute("data-sponsor-url"),
            video: sponsorItem.getAttribute("data-sponsor-video"),
            resources: JSON.parse(sponsorItem.getAttribute("data-sponsor-resources") || "[]"),
            demoDetails: JSON.parse(sponsorItem.getAttribute("data-sponsor-demos") || "[]"),
            modalType: 'Sponsor',
            labelBug: sponsorItem.getAttribute('data-sponsor-label-bug')
        };
    };

    /** 
     * Renders the modal content dynamically based on the selected sponsor.
     */
    const renderModalContent = (sponsorData) => {
        const { id, name, product, description, type, logo, url, video, resources, demoDetails, labelBug } = sponsorData;

        modalLogoEl.src = logo || "";
        modalNameEl.textContent = name;
        modalSponsorProductEl.textContent = product || "";
        modalDescriptionEl.innerHTML = description;

        // Set bug
        if (labelBug) {
            modalDemoEl.textContent = labelBug;
            modalDemoEl.style.display = "block";
        } else {
            modalDemoEl.textContent = "";        // clear old text
            modalDemoEl.style.display = "none";  // hide it
        }
        // Set sponsor link
        if (url) {
            modalLinkEl.href = url;
            modalLinkEl.textContent = url;
            modalLinkEl.style.display = "block";
        } else {
            modalLinkEl.style.display = "none";
        }

        // Set video
        if (video) {
            modalSponsorVideoEl.src = video;
            modalSponsorVideoEl.style.display = "block";
        } else {
            modalSponsorVideoEl.style.display = "none";
        }

        // Populate Demo details
        if (type === 'Demo' && demoDetails.length > 0) {
            modalSponsorDemoEl.innerHTML = demoDetails.length > 0
            ?   `<h3 class="modal-sponsor-resource-section-title">Demo Presentation Information</h3>` +
                demoDetails.map(demo => `
                <div class="modal-sponsor-demo-item">
                    <div class="modal-sponsor-demo-title">${demo.demo_product}</div>
                    <div class="modal-sponsor-demo-description">${demo.demo_description}</div>
                </div>
            `).join("")
            : "";
        } else {
            modalSponsorDemoEl.style.display = "none";
        }
        

        // Populate Resources
        if (resources.length > 0) {
            modalSponsorResourceWrapper.innerHTML = resources.length > 0
            ? `<h3 class="modal-sponsor-resource-section-title">Sponsor Resources</h3>` +
              resources.map(resource => `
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
              `).join("")
            : "";
        } else {
            modalSponsorResourceWrapper.style.display = "none";
        }
        
    };

    /** 
     * Opens the modal with sponsor data.
     */
    const openModal = (sponsorItem) => {
        const sponsorData = getSponsorData(sponsorItem);
        renderModalContent(sponsorData);

        // Update the URL with sponsor ID
        const url = new URL(window.location);
        url.searchParams.set("sponsor_id", sponsorData.id);
        window.history.pushState({}, "", url);

        // Show modal
        modal.classList.remove("hidden");

        // Track event in analytics
        dataLayerPush('conferenceVirtualPageView', sponsorData);
    };

    /** 
     * Closes the modal and resets the URL.
     */
    const closeModal = () => {
        modal.classList.add("hidden");

        // Remove sponsor ID from URL
        const url = new URL(window.location);
        url.searchParams.delete("sponsor_id");
        window.history.replaceState({}, "", url);
    };

    /** 
     * Opens the modal if sponsor_id exists in the URL.
     */
    const triggerModalFromURL = () => {
        const urlParams = new URLSearchParams(window.location.search);
        const sponsorId = urlParams.get("sponsor_id");

        if (sponsorId) {
            const sponsorItem = document.querySelector(`.sponsor-item[data-sponsor-id="${sponsorId}"]`);
            if (sponsorItem) {
                openModal(sponsorItem);
            } else {
                console.warn(`Sponsor with ID "${sponsorId}" not found.`);
            }
        }
    };

    /** 
     * Event Listeners 
     */
    learnMoreButtons.forEach(button => {
        button.addEventListener("click", function () {
            const sponsorItem = this.closest(".sponsor-item");
            openModal(sponsorItem);
        });
    });

    modalClose.addEventListener("click", closeModal);

    // Close modal if clicked outside content
    window.addEventListener("click", function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    // Initialize the modal from URL if applicable
    triggerModalFromURL();
});
