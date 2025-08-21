document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".sponsor-module-wrapper").forEach((block) => {
        // Use block-scoped modal id declared in PHP
        const modalId = block.querySelector(".sponsor-modal")?.id;
        if (!modalId) return;
        const modal = document.getElementById(modalId);
        if (!modal) return;

        const modalClose = modal.querySelector(".sponsor-modal-close");
        const learnMoreButtons = block.querySelectorAll(".sponsor-learn-more");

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

        const getSponsorData = (sponsorItem) => ({
            id: sponsorItem.getAttribute("data-sponsor-id"),
            name: sponsorItem.getAttribute("data-sponsor-name"),
            product: sponsorItem.getAttribute("data-sponsor-product"),
            description: sponsorItem.getAttribute("data-sponsor-description"),
            logo: sponsorItem.getAttribute("data-sponsor-logo"),
            url: sponsorItem.getAttribute("data-sponsor-url"),
            video: sponsorItem.getAttribute("data-sponsor-video"),
            resources: JSON.parse(sponsorItem.getAttribute("data-sponsor-resources") || "[]"),
            demoDetails: JSON.parse(sponsorItem.getAttribute("data-sponsor-demos") || "[]"),
            labelBug: sponsorItem.getAttribute('data-sponsor-label-bug')
        });

        const renderModalContent = (data) => {
            const { name, product, description, logo, url, video, resources, demoDetails, labelBug } = data;
            modalLogoEl.src = logo || "";
            modalNameEl.textContent = name || "";
            modalSponsorProductEl.textContent = product || "";
            modalDescriptionEl.innerHTML = description || "";

            // bug label
            if (labelBug) {
                modalDemoEl.textContent = labelBug;
                modalDemoEl.style.display = "block";
            } else {
                modalDemoEl.textContent = "";
                modalDemoEl.style.display = "none";
            }

            // link
            if (url) {
                modalLinkEl.href = url;
                modalLinkEl.textContent = url;
                modalLinkEl.style.display = "block";
            } else {
                modalLinkEl.style.display = "none";
            }

            // video
            if (video) {
                modalSponsorVideoEl.src = video;
                modalSponsorVideoEl.style.display = "block";
            } else {
                modalSponsorVideoEl.style.display = "none";
            }

            // demos
            if (demoDetails && demoDetails.length > 0) {
                modalSponsorDemoEl.style.display = "block";
                modalSponsorDemoEl.innerHTML = `<h3 class="modal-sponsor-resource-section-title">Demo Presentation Information</h3>` +
                    demoDetails.map(d => `
                        <div class="modal-sponsor-demo-item">
                            <div class="modal-sponsor-demo-title">${d.demo_product || ''}</div>
                            <div class="modal-sponsor-demo-description">${d.demo_description || ''}</div>
                        </div>
                    `).join("");
            } else {
                modalSponsorDemoEl.style.display = "none";
                modalSponsorDemoEl.innerHTML = "";
            }

            // resources
            if (resources && resources.length > 0) {
                modalSponsorResourceWrapper.style.display = "block";
                modalSponsorResourceWrapper.innerHTML = `<h3 class="modal-sponsor-resource-section-title">Sponsor Resources</h3>` +
                    resources.map(r => `
                        <div class="modal-sponsor-resource-item">
                            <div class="modal-sponsor-resource-title">${r.sponsor_resource_title || ''}</div>
                            <div class="modal-sponsor-resource-content-wrapper">
                                <div class="modal-sponsor-resource-copy-wrapper">
                                    <div class="modal-sponsor-resource-description">${r.sponsor_resource_description || ''}</div>
                                    ${(r.sponsor_resource_cta_text && r.sponsor_resource_downloadable_link) ? `
                                        <div class="modal-sponsor-resource-cta-wrapper">
                                            <a href="${r.sponsor_resource_downloadable_link}" target="_blank">${r.sponsor_resource_cta_text}</a>
                                        </div>
                                    ` : ''}
                                </div>
                                ${r.sponsor_resource_promo_image ? `
                                    <div class="modal-sponsor-resource-image-wrapper">
                                        <img src="${r.sponsor_resource_promo_image}" alt="${r.sponsor_resource_title || ''}">
                                    </div>
                                ` : ''}
                            </div>
                        </div>
                    `).join("");
            } else {
                modalSponsorResourceWrapper.style.display = "none";
                modalSponsorResourceWrapper.innerHTML = "";
            }
        };

        const openModal = (sponsorItem) => {
            const data = getSponsorData(sponsorItem);
            renderModalContent(data);

            // push URL param scoped to sponsor id
            const url = new URL(window.location);
            url.searchParams.set("sponsor_id", data.id);
            window.history.pushState({}, "", url);

            modal.classList.remove("hidden");
            if (typeof dataLayerPush === 'function') {
                dataLayerPush('conferenceVirtualPageView', data);
            }
        };

        const closeModal = () => {
            modal.classList.add("hidden");
            const url = new URL(window.location);
            url.searchParams.delete("sponsor_id");
            window.history.replaceState({}, "", url);
        };

        const triggerModalFromURL = () => {
            const urlParams = new URLSearchParams(window.location.search);
            const sponsorId = urlParams.get("sponsor_id");
            if (sponsorId) {
                const sponsorItem = block.querySelector(`.sponsor-item[data-sponsor-id="${sponsorId}"]`);
                if (sponsorItem) openModal(sponsorItem);
            }
        };

        learnMoreButtons.forEach((btn) => {
            btn.addEventListener("click", function () {
                const sponsorItem = this.closest(".sponsor-item");
                if (sponsorItem) openModal(sponsorItem);
            });
        });

        modalClose?.addEventListener("click", closeModal);
        window.addEventListener("click", function (e) { if (e.target === modal) closeModal(); });

        triggerModalFromURL();
    });
});
