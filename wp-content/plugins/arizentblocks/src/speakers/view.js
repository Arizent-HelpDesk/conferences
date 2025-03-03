document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.querySelector('.speaker-search-bar');
    const speakerGroups = document.querySelectorAll('.speaker-group');
    const noResultsMessage = document.querySelector('.speaker-no-results');
    const speakerItems = document.querySelectorAll('.speaker-item');

    const modal = document.getElementById('speaker-modal');
    const modalClose = modal.querySelector('.speaker-modal-close');
    const modalHeaderWrapper = modal.querySelector('.speaker-modal-header');
    const modalBodyWrapper = modal.querySelector('.speaker-modal-body');
    const speakerScrollPrompt = modal.querySelector('.speaker-scroll-prompt-arrow');

    // Open modal
    const getSpeakerData = (speakerItem) => {
        const sessions = speakerItem.getAttribute('data-sessions') || '[]';

        return {
            name: speakerItem.getAttribute('data-name') || '',
            firstName: speakerItem.getAttribute('data-first-name') || '',
            lastName: speakerItem.getAttribute('data-last-name') || '',
            job: speakerItem.getAttribute('data-job') || '',
            company: speakerItem.getAttribute('data-company') || '',
            image: speakerItem.getAttribute('data-image') || '',
            description: speakerItem.getAttribute('data-description') || '',
            type: speakerItem.getAttribute('data-speaker-type') || '',
            sessions: JSON.parse(sessions),
            speakerId: speakerItem.getAttribute('data-id') || '',
            email: speakerItem.getAttribute('data-social-email') || '',
            linkedinLink: speakerItem.getAttribute('data-social-linkedin') || '',
            xLink: speakerItem.getAttribute('data-social-x') || '',
        }
    }

    const formatSessionDate = (dateString) => {
        const date = new Date(dateString); // Convert string to a Date object
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', timeZone: 'UTC' };
        return date.toLocaleDateString('en-US', options); // Format as "Monday, June 2, 2025"
    };

    const renderModalContent = (speakerData) => {
        const {name, firstName, lastName, job, company, image, type, description, sessions, email, linkedinLink, xLink, speakerId} = speakerData;
        
        const backgroundImage = type === 'Keynote' 
        ? 'https://digitalbankdev.wpenginepowered.com/wp-content/uploads/2025/02/speaker-background-600x600-2.png' 
        : 'https://digitalbankdev.wpenginepowered.com/wp-content/uploads/2025/02/speaker-background-600x600-1.png';

        const sessionsHTML = sessions.length
            ? sessions.map(session => `
                <div class="speaker-modal-session-wrapper">
                    <div class="speaker-modal-session-details-wrapper">
                        <div class="speaker-modal-session-detail-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M14.5 18C13.8 18 13.2083 17.7583 12.725 17.275C12.2417 16.7917 12 16.2 12 15.5C12 14.8 12.2417 14.2083 12.725 13.725C13.2083 13.2417 13.8 13 14.5 13C15.2 13 15.7917 13.2417 16.275 13.725C16.7583 14.2083 17 14.8 17 15.5C17 16.2 16.7583 16.7917 16.275 17.275C15.7917 17.7583 15.2 18 14.5 18ZM5 22C4.45 22 3.97917 21.8042 3.5875 21.4125C3.19583 21.0208 3 20.55 3 20V6C3 5.45 3.19583 4.97917 3.5875 4.5875C3.97917 4.19583 4.45 4 5 4H6V2H8V4H16V2H18V4H19C19.55 4 20.0208 4.19583 20.4125 4.5875C20.8042 4.97917 21 5.45 21 6V20C21 20.55 20.8042 21.0208 20.4125 21.4125C20.0208 21.8042 19.55 22 19 22H5ZM5 20H19V10H5V20ZM5 8H19V6H5V8Z" fill="black"/>
                            </svg>
                            <div>${formatSessionDate(session.date)}</div>
                        </div>
                        <div class="speaker-modal-session-detail-item">
                            <div class="speaker-modal-session-detail-time">${session.startTime} - ${session.endTime}</div>
                        </div>
                    </div>
                    <div class="speaker-modal-session-title"><a href="/agenda-digital-banking-2025/?session_id=${session.id}" target="_blank">${session.title}</a></div>
                </div>
            `).join('')
            : '';

        const speakerSocials = linkedinLink || xLink ? `
            <div class="speaker-socials-wrapper">
            ${linkedinLink ? `<a href="${linkedinLink}" target="_blank">
                    <img src="https://digitalbankdev.wpenginepowered.com/wp-content/uploads/2025/03/social_icon_linkedin@3x.png" style="height: 32px; width: auto;">
                </a>` : ''}
            ${xLink ? `<a href="${xLink}" target="_blank">
                    <img src="https://digitalbankdev.wpenginepowered.com/wp-content/uploads/2025/03/social_icon_xtwitter@3x.png" style="height: 32px; width: auto;">
                </a>` : ''}
            </div>
            ` : '';

        modalHeaderWrapper.innerHTML = `
            <div class="speaker-modal-header-content-wrapper">
                <img class="speaker-modal-image" ${backgroundImage ? `style="background-image: url(${backgroundImage});"` : ''} src="${image}" alt="${firstName} ${lastName}">
                <div class="speaker-modal-info-wrapper">
                    ${firstName && lastName ? `<div class="speaker-modal-name">${firstName}&nbsp;${lastName}</div>` : `<div class="speaker-modal-name">${name}</div>`}
                    ${job ? `<div class="speaker-modal-job">${job}</div>` : ''}
                    ${company ? `<div class="speaker-modal-company">${company}</div>` : ''}
                    ${email ? `<a href="mailto:${email}" class="speaker-social-email">${email}</a>` : ''}
                    ${speakerSocials}
                </div>
            </div>`;
        
        

        modalBodyWrapper.innerHTML = `
            ${description ? `<div class="speaker-modal-description">${description}</div>` : ''}
            ${sessions.length ? `
                <div class="speaker-modal-sessions">
                    <div>
                        <div class="speaker-modal-session-list-header">Featured Sessions</div>
                        <div class="speaker-modal-sessions-list-wrapper">${sessionsHTML}</div>
                    </div>
                </div>` : ''}
        `;

    }

    const openModal = (speakerItem) => {
        const speakerData = getSpeakerData(speakerItem);
        renderModalContent(speakerData);
        const speakerID = speakerItem.getAttribute('data-id');
        const url = new URL(window.location.href);
        url.searchParams.set('speaker_id', speakerID);
        history.pushState(null, '', url.toString());
        modal.classList.remove('hidden');
        if (modalBodyWrapper) {
            modalBodyWrapper.scrollTop = 0;
            modalBodyWrapper.addEventListener('scroll', checkScrollPosition);
        }
        checkScrollPosition();
        dataLayerPush('conferenceVirtualPageView', speakerData);
    }

    // Close modal
    const closeModal = () => {
        if (modalBodyWrapper) {
            modalBodyWrapper.removeEventListener('scroll', checkScrollPosition);
        }
        modal.classList.add('hidden');
        if (!speakerScrollPrompt.classList.contains('at-bottom')) {
            speakerScrollPrompt.classList.add('at-bottom');
        }
        speakerScrollPrompt.style.display = 'flex';
        // Remove the speaker_id parameter from the URL
        const url = new URL(window.location.href);
        url.searchParams.delete('speaker_id');
        history.replaceState(null, '', url.toString());
    };


    // Trigger Modal from URL
    const triggerModalFromURL = () => {
        const urlParams = new URLSearchParams(window.location.search);
        const speakerId = urlParams.get('speaker_id');
        if (speakerId) {
            const speakerItem = document.querySelector(`.speaker-item[data-id="${speakerId}"]`);
            if (speakerItem) {
                openModal(speakerItem);
            } else {
                console.warn(`Session with ID "${speakerId}" not found.`);
            }
        }
    }

    const checkScrollPosition = () => {
        if ( !modalBodyWrapper || !speakerScrollPrompt ) {
            return;
        }

        if (modalBodyWrapper.scrollHeight <= parseInt(getComputedStyle(modalBodyWrapper).maxHeight) + 80) {
            speakerScrollPrompt.style.display = 'none';
        }

        // Check if the scroll is at the bottom
        const isAtBottom = modalBodyWrapper.scrollTop + modalBodyWrapper.clientHeight >= modalBodyWrapper.scrollHeight;
        // Toggle visibility of the scroll prompt
        if (isAtBottom) {
            speakerScrollPrompt.classList.add('at-bottom');
        } else {
            if (speakerScrollPrompt.classList.contains('at-bottom')) {
                speakerScrollPrompt.classList.remove('at-bottom');
            }
        }
    };

    // Function to update the padding for the first visible speaker-group
    const updateFirstVisibleClass = () => {
        const visibleGroups = Array.from(speakerGroups).filter(group => 
            !group.style.display === 'none'
        );

        // Remove existing first-visible class
        speakerGroups.forEach(group => group.classList.remove('first-visible'));

        if (visibleGroups.length > 0) {
            visibleGroups[0].classList.add('first-visible');
        }
    }

    /* Event Listeners */
    speakerItems.forEach(item => {
        item.addEventListener('click', () => openModal(item));
    });

    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            closeModal();
        }
    });

    modalClose.addEventListener('click', closeModal);

    // Auto Scroll Hover event handler
    // Auto scroll removed - need to optimize for mobile
    /* 
    let isScrolling = false;
    speakerScrollPrompt.addEventListener('mouseover', () => {
        isScrolling = true;
        scrollInterval = setInterval(() => {
        if (isScrolling) {
            modalBodyWrapper.scrollTop += 1;
        }
        }, 5);
    });

    speakerScrollPrompt.addEventListener('mouseout', () => {
        isScrolling = false;
        clearInterval(scrollInterval);
    });
    */

    // placed to accomodate speaker modules without search enabled
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const searchTerm = searchInput.value.toLowerCase();
            let hasResults = false;

            speakerGroups.forEach(group => {
                const items = group.querySelectorAll('.speaker-item');
                let groupHasResults = false;

                items.forEach(item => {
                    const name = item.querySelector('.speaker-info-name').textContent.toLowerCase();
                    const job = item.querySelector('.speaker-info-job').textContent.toLowerCase();
                    const company = item.querySelector('.speaker-info-company').textContent.toLowerCase();

                    if (name.includes(searchTerm) || job.includes(searchTerm) || company.includes(searchTerm)) {
                        item.style.display = 'block'; // Show matching items
                        groupHasResults = true;
                    } else {
                        item.style.display = 'none'; // Completely hide non-matching items
                    }
                });

                if (groupHasResults) {
                    group.style.display = 'flex'; // Show groups with matching items
                    hasResults = true;
                } else {
                    group.style.display = 'none'; // Completely hide groups without matching items
                }
            });

            // Show or hide the "No results" message
            if (noResultsMessage) {
                if (!hasResults) {
                    noResultsMessage.innerHTML = `
                    <div class="speaker-module-content-wrapper">    
                        <div class="speaker-group">
                            <div class="speaker-list">
                                <div class="no-results-speaker-item">
                                    <img src="https://digitalbankdev.wpenginepowered.com/wp-content/uploads/2025/02/generic_avatar_@2x.png" alt="no results">
                                    <div class="speaker-info">
                                        <div class="speaker-info-name">No speakers match the search criteria</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>`;
                } else {
                    noResultsMessage.innerHTML = ''; // Fade out the message
                }
            }

            // Update the first visible group padding
            updateFirstVisibleClass();
        });
    }

    // Initial call to set the first-visible class on page load
    updateFirstVisibleClass();
    triggerModalFromURL();
});