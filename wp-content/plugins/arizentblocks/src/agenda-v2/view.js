document.addEventListener('DOMContentLoaded', () => {
    // Filter Variables
    const dateButtons = document.querySelectorAll('.agenda-date-button');
    const tagButtons = document.querySelectorAll('.agenda-tag-button');
    // const trackButtons = document.querySelectorAll('.agenda-track-button');
    const trackButtons = document.querySelectorAll('.sticky-track-bar-button, .track-chip');
    const searchBar = document.querySelector('.agenda-search-bar');
    const clearFiltersButton = document.querySelector('.clear-filters');
    const filterBarToggle = document.querySelector('.filter-bar-toggle');
    const filterParameters = document.querySelector('.filter-parameters');
    // Agenda Organizaion Variables
    const sessionItems = document.querySelectorAll('.agenda-session-item');
    const dayGroups = document.querySelectorAll('.agenda-day-group');
    const timeBuckets = document.querySelectorAll('.agenda-time-bucket');
    // Modal Variables
    const modal = document.querySelector('.agenda-session-modal');
    const modalContentWrapper = document.querySelector('.agenda-modal-content');
    const modalHeaderWrapper = document.querySelector('.agenda-modal-header');
    const modalBodyWrapper = document.querySelector('.agenda-modal-body');
    const scrollPrompt = document.querySelector('.scroll-prompt-arrow');
    
    // need to set a site-wide var to auto-hide registration CTAs
    // const registrationOpen = false;
    
    let activeDate = 'all';
    let activeTags = [];
    let activeTracks = [];
    let searchQuery = '';

    const updateActiveFiltersDisplay = () => {
        // Active Filter Variables
        const activeFiltersWrapper = document.querySelector('.active-filters-wrapper');
        const activeDateContainer = document.querySelector('.agenda-active-filters .active-date');
        const activeTagsContainer = document.querySelector('.agenda-active-filters .active-tags');
        const activeTracksContainer = document.querySelector('.agenda-active-filters .active-tracks');

        const hasActiveDate = activeDate !== 'all';
        const hasActiveTags = activeTags.length > 0;
        const hasActiveTracks = activeTracks.length > 0;
        const hasActiveSearch = searchQuery.trim() !== '';
        const hasFilters = hasActiveTags || hasActiveTracks || hasActiveSearch || hasActiveDate; 

        clearFiltersButton.style.display = hasFilters ? 'block' : 'none';
        activeFiltersWrapper.style.display = hasFilters ? 'flex' : 'none';
        activeDateContainer.style.display = hasActiveDate ? 'flex' : 'none';
        activeTagsContainer.style.display = hasActiveTags ? 'flex' : 'none';
        activeTracksContainer.style.display = hasActiveTracks ? 'flex' : 'none';

        // Ensure 'All Tags' is selected if no tags are active
        if (activeTags.length === 0) {
            document.querySelector('.agenda-tag-button[data-tag="all"]').classList.add('selected');
        } else {
            document.querySelector('.agenda-tag-button[data-tag="all"]').classList.remove('selected');
        }

        /*
        if (activeTracks.length === 0) {
            document.querySelector('.agenda-track-button[data-track-name="all"]').classList.add('selected');
        } else {
            document.querySelector('.agenda-track-button[data-track-name="all"]').classList.remove('selected');
        }
        */

        if (activeTracks.length === 0) {
            document.querySelector('.sticky-track-bar-button[data-track-name="all"]').classList.add('selected');
        } else {
            document.querySelector('.sticky-track-bar-button[data-track-name="all"]').classList.remove('selected');
        }

        // Populate the active date section
        if (activeDateContainer) {
            activeDateContainer.innerHTML = hasActiveDate
                ? `
                    <button class="active-filter-button active-date-button" data-date="${activeDate}">
                        ${formatSessionDate(activeDate)}
                        <span class="remove-filter">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                <path d="M3.2 9.5L2.5 8.8L5.3 6L2.5 3.2L3.2 2.5L6 5.3L8.8 2.5L9.5 3.2L6.7 6L9.5 8.8L8.8 9.5L6 6.7L3.2 9.5Z" fill="#333333"/>
                            </svg>
                        </span>
                    </button>
                `
                : '';
        }

        // Populate the active tags section
        if (activeTagsContainer) {
            activeTagsContainer.innerHTML = activeTags
                .map(tag => `
                    <button class="active-filter-button active-tag" data-tag="${tag}">
                        ${tag}
                        <span class="remove-filter">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                <path d="M3.2 9.5L2.5 8.8L5.3 6L2.5 3.2L3.2 2.5L6 5.3L8.8 2.5L9.5 3.2L6.7 6L9.5 8.8L8.8 9.5L6 6.7L3.2 9.5Z" fill="#333333"/>
                            </svg>
                        </span>
                    </button>
                `)
                .join('');
        }

        // Populate the active tracks section
        if (activeTracksContainer) {
            activeTracksContainer.innerHTML = activeTracks
                .map(track => `
                    <button class="active-filter-button active-track" data-track-name="${track}">
                        ${track}
                        <span class="remove-filter">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                <path d="M3.2 9.5L2.5 8.8L5.3 6L2.5 3.2L3.2 2.5L6 5.3L8.8 2.5L9.5 3.2L6.7 6L9.5 8.8L8.8 9.5L6 6.7L3.2 9.5Z" fill="#333333"/>
                            </svg>
                        </span>
                    </button>
                `)
                .join('');
        }

        attachDateRemovalListener();
        attachTagRemovalListeners();
        attachTrackRemovalListeners();
    };

    // Attach event listeners to remove tags
    const attachTagRemovalListeners = () => {
        const activeTagButtons = document.querySelectorAll('.active-tag');
        activeTagButtons.forEach(button => {
            button.addEventListener('click', () => {
                const tag = button.getAttribute('data-tag');
    
                // Remove the tag from the active tags array
                activeTags = activeTags.filter(t => t !== tag);
    
                // Update the dropdown to remove the active state from the corresponding button
                const dropdownButton = document.querySelector(`.agenda-tag-button[data-tag="${tag}"]`);
                if (dropdownButton) {
                    dropdownButton.classList.remove('selected');
                }
    
                // If no tags are left, reset "All Tags" to selected
                if (activeTags.length === 0) {
                    const allTagsButton = document.querySelector('.agenda-tag-button[data-tag="all"]');
                    if (allTagsButton) {
                        allTagsButton.classList.add('selected');
                    }
                }
    
                // Apply filters and update the UI
                applyFilters();
                updateActiveFiltersDisplay();
            });
        });
    };

    // Attach event listeners to remove Tracks
    const attachTrackRemovalListeners = () => {
        const activeTrackButtons = document.querySelectorAll('.active-track');
        activeTrackButtons.forEach(button => {
            button.addEventListener('click', () => {
                const track = button.getAttribute('data-track-name');
                
                // Remove the tag from the active tags array
                activeTracks = activeTracks.filter(t => t !== track);
    
                // Update the dropdown to remove the active state from the corresponding button
                /*
                const dropdownButton = document.querySelector(`.agenda-track-button[data-track-name="${track}"]`);
                if (dropdownButton) {
                    dropdownButton.classList.remove('selected');
                }
    
                // If no tracks are left, reset "All Tracks" to selected
                if (activeTracks.length === 0) {
                    const allTracksButton = document.querySelector('.agenda-track-button[data-track-name="all"]');
                    if (allTracksButton) {
                        allTracksButton.classList.add('selected');
                    }
                }
                */

                const dropdownButton = document.querySelector(`.sticky-track-bar-button[data-track-name="${track}"], .track-chip[data-track-name="${track}"]`);
                if (dropdownButton) {
                    dropdownButton.classList.remove('selected');
                }
    
                // If no tracks are left, reset "All Tracks" to selected
                if (activeTracks.length === 0) {
                    const allTracksButton = document.querySelector('.sticky-track-bar-button[data-track-name="all"]');
                    if (allTracksButton) {
                        allTracksButton.classList.add('selected');
                    }
                }

    
                // Apply filters and update the UI
                applyFilters();
                updateActiveFiltersDisplay();
            });
        });
    };

    const attachDateRemovalListener = () => {
        const activeDateButton = document.querySelector('.active-date-button');
    
        if (activeDateButton) {
            activeDateButton.addEventListener('click', () => {
                // Reset active date to 'all'
                activeDate = 'all';
    
                // Deselect all date buttons and re-select "All Sessions"
                const dateButtons = document.querySelectorAll('.agenda-date-button');
                dateButtons.forEach(button => button.classList.remove('selected'));
    
                const allDateButton = document.querySelector('.agenda-date-button[data-date="all"]');
                if (allDateButton) {
                    allDateButton.classList.add('selected');
                }
    
                // Reapply filters and update UI
                applyFilters();
                updateActiveFiltersDisplay();
            });
        }
    };

    const adjustSessionSpacing = () => {
        // Adjust spacing for session items
        document.querySelectorAll('.agenda-sessions').forEach((wrapper) => {
            const visibleSessions = Array.from(wrapper.querySelectorAll('.agenda-session-item:not(.hidden)'));
            wrapper.querySelectorAll('.agenda-session-item').forEach((item) => (item.style.marginBottom = '0'));
            visibleSessions.forEach((session, index) => {
                if (index < visibleSessions.length - 1) {
                    session.style.marginBottom = '15px';
                }
            });
        });
    };

    const applyFilters = () => {
        // Filtering logic
        sessionItems.forEach((item) => {
            const sessionDate = item.getAttribute('data-date');
            const tags = item.getAttribute('data-tags').split(',').map(tag => tag.trim());
            const track = item.getAttribute('data-track-name');
            const sessionType = item.getAttribute('data-session-type');
            const title = item.getAttribute('data-title').toLowerCase();
            const speakers = item.getAttribute('data-speakers').toLowerCase();

            const matchesDate = activeDate === 'all' || sessionDate === activeDate;
            const matchesTags = activeTags.length === 0 || activeTags.some((tag) => tags.includes(tag));
            const matchesTrack = activeTracks.length === 0 || activeTracks.includes(track);
            const matchesSearch = !searchQuery || title.includes(searchQuery) || speakers.includes(searchQuery) || tags.some(tag => tag.toLowerCase().includes(searchQuery)) || track.toLowerCase().includes(searchQuery) || sessionType.toLowerCase().includes(searchQuery);
            
            const isVisible = matchesDate && matchesTags && matchesTrack && matchesSearch;
            item.classList.toggle('hidden', !isVisible);
        });

        // Adjust visibility for time buckets and day dividers
        timeBuckets.forEach((bucket) => {
            const visibleSessions = bucket.querySelectorAll('.agenda-session-item:not(.hidden)');
            console.log('Time Bucket hidden event handler:')
            bucket.classList.toggle('hidden', visibleSessions.length === 0);
        });

        dayGroups.forEach((group) => {
            const visibleBuckets = group.querySelectorAll('.agenda-time-bucket:not(.hidden)');
            const dayDivider = group.querySelector('.agenda-day-divider');

            if (visibleBuckets.length > 0) {
                group.classList.remove('hidden');
                dayDivider.style.display = '';
            } else {
                group.classList.add('hidden');
                dayDivider.style.display = 'none';
            }
        });

        // Removed to test updated CSS construction
        // adjustSessionSpacing();
        updateActiveFiltersDisplay();
    };

    const getSessionData = (sessionItem) => {
        const speakers = sessionItem.getAttribute('data-speakers') || '[]';
        const sponsors = sessionItem.getAttribute('data-sponsors') || '[]'

        return {
            title: sessionItem.getAttribute('data-title') || 'No title available',
            description: sessionItem.getAttribute('data-description') || '',
            speakers: JSON.parse(speakers),
            location: sessionItem.getAttribute('data-location') || '',
            date: sessionItem.getAttribute('data-date') || '',
            duration: sessionItem.getAttribute('data-duration') || '',
            eyebrow: sessionItem.getAttribute('data-eyebrow') || '',
            tags: sessionItem.getAttribute('data-tags') || '',
            virtualSessionLink: sessionItem.getAttribute('data-session-virtual-link') || '',
            trackName: sessionItem.getAttribute('data-track-name') || '',
            trackColor: sessionItem.getAttribute('data-track-color') || '',
            trackSecondaryColor: sessionItem.getAttribute('data-track-secondary-color') || '',
            sessionType: sessionItem.getAttribute('data-session-type') || '',
            startTime: sessionItem.getAttribute('data-start-time') || '',
            endTime: sessionItem.getAttribute('data-end-time') || '',
            sponsorLeadCopy: sessionItem.getAttribute('data-sponsor-lead') || '',
            sponsors: JSON.parse(sponsors),
            modalType: 'Session',
            sessionId: sessionItem.getAttribute('data-id') || '',
        };
    };


    const formatSessionDate = (dateString) => {
        const date = new Date(dateString); // Convert string to a Date object
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', timeZone: 'UTC' };
        return date.toLocaleDateString('en-US', options); // Format as "Monday, June 2, 2025"
    };

    // Render the modal content using innerHTML
    const renderModalContent = (sessionData) => {
        const { title, description, speakers, sponsors, sponsorLeadCopy, location, date, startTime, endTime, duration, eyebrow, tags, virtualSessionLink, modalType, sessionId, trackName, trackColor, trackSecondaryColor } = sessionData;

        const speakersHTML = speakers.length
            ? speakers.map(speaker => `
                <a class="agenda-modal-speaker-link-wrapper" href="${speaker.speakerPermalink}" target="_blank">
                    <div class="agenda-modal-speaker">
                        ${speaker.headshot ? `<img src="${speaker.headshot}" alt="${speaker.name}" class="agenda-modal-speaker-headshot" style="background-image: url('${speaker.backgroundTexture}');"/>` : ''}
                        <div class="agenda-modal-speaker-details">
                            ${speaker.firstName && speaker.lastName ? `<div class="agenda-modal-speaker-name">${speaker.firstName}&nbsp;${speaker.lastName}</div>` : `<div class="agenda-modal-speaker-name">${speaker.name}</div>`}
                            ${speaker.jobTitle ? `<div class="agenda-modal-speaker-job-title">${speaker.jobTitle}</div>` : ''}
                            ${speaker.company ? `<div class="agenda-modal-speaker-company">${speaker.company}</div>` : ''}
                        </div>
                    </div>
                </a>
            `).join('')
            : '';

        const sponsorsHTML = sponsors.length
            ? sponsors.map(sponsor => {
                const sponsorLink = sponsor.sponsorPermalink || sponsor.url;
                return `
                <a href="${sponsorLink}" target="_blank">
                    <div class="agenda-modal-sponsor">
                        ${sponsor.logo ? `<img src="${sponsor.logo}" alt="${sponsor.name}" />` : ''}
                    </div>
                </a>
            `}).join('')
            : '';

        // Process tags - first separate the tags string into an array
        const tagsArray = tags ? tags.split(',').map(tag => tag.trim()) : [];    

        // Generate the tags HTML, excluding the first tag (eyebrow)
        const tagsHTML = tagsArray.length > 0
            ? tagsArray.filter(tag => tag !== eyebrow).map(tag => `
                <div class="agenda-modal-tag">${tag}</div>
                `).join('')
            : '';

        // Check if we have tags excluding the eyebrow
        const hasRemainingTags = tagsArray.filter(tag => tag !== eyebrow).length > 0;
        // eyebrow ? `<div class="agenda-session-modal-eyebrow">${eyebrow}</div>` : ''

        // Track chip HTML - similar to how it's implemented in PHP
        const trackChipHTML = trackName ? 
        `<div class="agenda-modal-track-chip-wrapper">
            <div class="agenda-modal-track-chip">
                ${trackName}
            </div>
        </div>` : '';

        modalHeaderWrapper.innerHTML = `
            <div class="agenda-session-modal-details-wrapper">
                <div class="agenda-session-modal-detail-item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M14.5 18C13.8 18 13.2083 17.7583 12.725 17.275C12.2417 16.7917 12 16.2 12 15.5C12 14.8 12.2417 14.2083 12.725 13.725C13.2083 13.2417 13.8 13 14.5 13C15.2 13 15.7917 13.2417 16.275 13.725C16.7583 14.2083 17 14.8 17 15.5C17 16.2 16.7583 16.7917 16.275 17.275C15.7917 17.7583 15.2 18 14.5 18ZM5 22C4.45 22 3.97917 21.8042 3.5875 21.4125C3.19583 21.0208 3 20.55 3 20V6C3 5.45 3.19583 4.97917 3.5875 4.5875C3.97917 4.19583 4.45 4 5 4H6V2H8V4H16V2H18V4H19C19.55 4 20.0208 4.19583 20.4125 4.5875C20.8042 4.97917 21 5.45 21 6V20C21 20.55 20.8042 21.0208 20.4125 21.4125C20.0208 21.8042 19.55 22 19 22H5ZM5 20H19V10H5V20ZM5 8H19V6H5V8Z" fill="black"/>
                    </svg>
                    <div>${formatSessionDate(date)}</div>
                </div>
                <div class="agenda-session-modal-detail-item">
                    <div class="agenda-session-detail-time">${startTime} - ${endTime} <span class="agenda-session-detail-duration">(${duration})</span></div>
                </div>
            </div>
            ${trackChipHTML}
            <h2 class="agenda-modal-title">${title}</h2>
            ${location ? 
            `<div class="agenda-session-modal-detail-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M12 12C12.55 12 13.0208 11.8042 13.4125 11.4125C13.8042 11.0208 14 10.55 14 10C14 9.45 13.8042 8.97917 13.4125 8.5875C13.0208 8.19583 12.55 8 12 8C11.45 8 10.9792 8.19583 10.5875 8.5875C10.1958 8.97917 10 9.45 10 10C10 10.55 10.1958 11.0208 10.5875 11.4125C10.9792 11.8042 11.45 12 12 12ZM12 19.35C14.0333 17.4833 15.5417 15.7875 16.525 14.2625C17.5083 12.7375 18 11.3833 18 10.2C18 8.38333 17.4208 6.89583 16.2625 5.7375C15.1042 4.57917 13.6833 4 12 4C10.3167 4 8.89583 4.57917 7.7375 5.7375C6.57917 6.89583 6 8.38333 6 10.2C6 11.3833 6.49167 12.7375 7.475 14.2625C8.45833 15.7875 9.96667 17.4833 12 19.35ZM12 22C9.31667 19.7167 7.3125 17.5958 5.9875 15.6375C4.6625 13.6792 4 11.8667 4 10.2C4 7.7 4.80417 5.70833 6.4125 4.225C8.02083 2.74167 9.88333 2 12 2C14.1167 2 15.9792 2.74167 17.5875 4.225C19.1958 5.70833 20 7.7 20 10.2C20 11.8667 19.3375 13.6792 18.0125 15.6375C16.6875 17.5958 14.6833 19.7167 12 22Z" fill="#333333"/>
                </svg>
                <div>${location}</div>
            </div>` : ''}
            <div class="agenda-modal-header-btn-wrapper">
                ${virtualSessionLink ? `<a class="agenda-modal-virtual-session-link" href="${virtualSessionLink}" target="_blank">Join Virtually</a>` : ''}
                <div class="agenda-modal-share-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M13.5 18C12.8056 18 12.2153 17.7569 11.7292 17.2708C11.2431 16.7847 11 16.1944 11 15.5C11 15.375 11.0278 15.1736 11.0833 14.8958L6.14583 11.875C5.92361 12.0694 5.67326 12.2222 5.39479 12.3333C5.11646 12.4444 4.81819 12.5 4.5 12.5C3.80556 12.5 3.21528 12.2569 2.72917 11.7708C2.24306 11.2847 2 10.6944 2 10C2 9.30556 2.24306 8.71528 2.72917 8.22917C3.21528 7.74306 3.80556 7.5 4.5 7.5C4.81944 7.5 5.11806 7.55556 5.39583 7.66667C5.67361 7.77778 5.92361 7.93056 6.14583 8.125L11.0833 5.10417C11.0556 5.00694 11.0347 4.91104 11.0208 4.81646C11.0069 4.72188 11 4.61639 11 4.5C11 3.80556 11.2431 3.21528 11.7292 2.72917C12.2153 2.24306 12.8056 2 13.5 2C14.1944 2 14.7847 2.24306 15.2708 2.72917C15.7569 3.21528 16 3.80556 16 4.5C16 5.19444 15.7569 5.78472 15.2708 6.27083C14.7847 6.75694 14.1944 7 13.5 7C13.1806 7 12.8819 6.94444 12.6042 6.83333C12.3264 6.72222 12.0764 6.56944 11.8542 6.375L6.91667 9.39583C6.94444 9.49306 6.96528 9.58896 6.97917 9.68354C6.99306 9.77813 7 9.88361 7 10C7 10.1164 6.99306 10.2219 6.97917 10.3165C6.96528 10.411 6.94444 10.5069 6.91667 10.6042L11.8542 13.625C12.0764 13.4306 12.3267 13.2778 12.6052 13.1667C12.8835 13.0556 13.1818 13 13.5 13C14.1944 13 14.7847 13.2431 15.2708 13.7292C15.7569 14.2153 16 14.8056 16 15.5C16 16.1944 15.7569 16.7847 15.2708 17.2708C14.7847 17.7569 14.1944 18 13.5 18ZM13.5 16.5C13.7833 16.5 14.0208 16.4042 14.2125 16.2125C14.4042 16.0208 14.5 15.7833 14.5 15.5C14.5 15.2167 14.4042 14.9792 14.2125 14.7875C14.0208 14.5958 13.7833 14.5 13.5 14.5C13.2167 14.5 12.9792 14.5958 12.7875 14.7875C12.5958 14.9792 12.5 15.2167 12.5 15.5C12.5 15.7833 12.5958 16.0208 12.7875 16.2125C12.9792 16.4042 13.2167 16.5 13.5 16.5ZM4.5 11C4.78333 11 5.02083 10.9042 5.2125 10.7125C5.40417 10.5208 5.5 10.2833 5.5 10C5.5 9.71667 5.40417 9.47917 5.2125 9.2875C5.02083 9.09583 4.78333 9 4.5 9C4.21667 9 3.97917 9.09583 3.7875 9.2875C3.59583 9.47917 3.5 9.71667 3.5 10C3.5 10.2833 3.59583 10.5208 3.7875 10.7125C3.97917 10.9042 4.21667 11 4.5 11ZM13.5 5.5C13.7833 5.5 14.0208 5.40417 14.2125 5.2125C14.4042 5.02083 14.5 4.78333 14.5 4.5C14.5 4.21667 14.4042 3.97917 14.2125 3.7875C14.0208 3.59583 13.7833 3.5 13.5 3.5C13.2167 3.5 12.9792 3.59583 12.7875 3.7875C12.5958 3.97917 12.5 4.21667 12.5 4.5C12.5 4.78333 12.5958 5.02083 12.7875 5.2125C12.9792 5.40417 13.2167 5.5 13.5 5.5Z" fill="black"/>
                    </svg>
                    <div class="agenda-modal-share-btn-copy">Share</div>
                </div>
            </div>
        `;

        modalBodyWrapper.innerHTML = `
            ${sponsors.length ? `
            <div class="session-sponsors">
                <div class="session-sponsor-text">${sponsorLeadCopy}</div>
                <div class="session-sponsors-wrapper">
                ${sponsorsHTML}
                </div>
            </div>` : ''}
            ${description ? `
            <div class="agenda-modal-description">${description}</div>` : ''
            }
            ${speakers.length ? `
            <div class="agenda-modal-speakers">
                <h3>Speakers</h3>
                <div class="agenda-modal-speaker-list">
                ${speakersHTML}
                </div>
            </div>` : ''}
            ${hasRemainingTags ? `
            <div class="agenda-modal-tags">
                <h3>Topics Covered</h3>
                <div class="agenda-modal-tag-list">
                ${tagsHTML}
                </div>
            </div>` : ''}
        `;

        // Set track color variables on the modal content wrapper
        if (trackName && trackColor && trackSecondaryColor) {
            modalContentWrapper.style.setProperty('--track-color', trackColor);
            modalContentWrapper.style.setProperty('--track-secondary-color', trackSecondaryColor);
        } else {
            // Reset variables if no track
            modalContentWrapper.style.removeProperty('--track-color');
            modalContentWrapper.style.removeProperty('--track-secondary-color');
        }

        // Reattach event listener to the close button
        modalContentWrapper.querySelector('.agenda-session-modal-close').addEventListener('click', closeModal);
        modalContentWrapper.querySelector('.agenda-modal-share-btn').addEventListener('click', copyShareUrl);
    };

    const openModal = (sessionItem) => {
        const sessionData = getSessionData(sessionItem);
        renderModalContent(sessionData);
        const sessionID = sessionItem.getAttribute('data-id');
        const url = new URL(window.location.href);
        url.searchParams.set('session_id', sessionID);
        history.pushState(null, '', url.toString());
        modal.classList.remove('hidden');
        if (modalBodyWrapper) {
            modalBodyWrapper.scrollTop = 0; // Reset scroll position
            modalBodyWrapper.addEventListener('scroll', checkScrollPosition);
        }
        checkScrollPosition();
        
        dataLayerPush('conferenceVirtualPageView', sessionData);
    };

    const closeModal = () => {
        if (modalBodyWrapper) {
            modalBodyWrapper.removeEventListener('scroll', checkScrollPosition);
        }
        modalContentWrapper.querySelector('.agenda-modal-share-btn').removeEventListener('click', copyShareUrl);
        modal.classList.add('hidden');
        if (!scrollPrompt.classList.contains('at-bottom')) {
            scrollPrompt.classList.add('at-bottom');
        }
        scrollPrompt.style.display = 'flex';
        // Remove session ID from URL
        const url = new URL(window.location.href);
        url.searchParams.delete('session_id');
        history.replaceState(null, '', url.toString());
    };

    const triggerModalFromURL = () => {
        const url = new URL(window.location.href);
        const sessionID = url.searchParams.get('session_id');
        if (sessionID) {
            const sessionItem = document.querySelector(`.agenda-session-item[data-id="${sessionID}"]`);
            if (sessionItem) {
                openModal(sessionItem);
            } else {
                console.warn(`Session with ID "${sessionID}" not found.`);
            }
        }
    };

    // Check modal scrollable body height from bottom to show/hide scroll prompt
    const checkScrollPosition = () => {
        if ( !modalBodyWrapper || !scrollPrompt ) {
            return;
        }

        if (modalBodyWrapper.scrollHeight <= parseInt(getComputedStyle(modalBodyWrapper).maxHeight)) {
            scrollPrompt.style.display = 'none';
        }

        // Check if the scroll is at the bottom
        const isAtBottom = modalBodyWrapper.scrollTop + modalBodyWrapper.clientHeight >= modalBodyWrapper.scrollHeight;
        // Toggle visibility of the scroll prompt
        if (isAtBottom) {
            scrollPrompt.classList.add('at-bottom');
        } else {
            if (scrollPrompt.classList.contains('at-bottom')) {
                scrollPrompt.classList.remove('at-bottom');
            }
        }
    };

    const copyShareUrl = () => {
        const agendaShareButtonEl = document.querySelector('.agenda-modal-share-btn');
        const shareLink = window.location.href;
        navigator.clipboard.writeText(shareLink);
        agendaShareButtonEl.querySelector('.agenda-modal-share-btn-copy').innerHTML = 'Link Copied';
    }

    // Event listeners
    filterBarToggle.addEventListener('click', () => {
        const isExpanded = filterBarToggle.getAttribute('aria-expanded') === 'true';
        filterBarToggle.setAttribute('aria-expanded', !isExpanded);
        filterParameters.classList.toggle('active', !isExpanded);
    });

    dateButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const selectedDate = button.getAttribute('data-date');
            const dateFilterData = {
                filterInfo: selectedDate,
                filterType: 'Date',
            };
            if (activeDate === selectedDate && selectedDate !== 'all') {
                // If the clicked date is already selected and not "all", reset to "all"
                activeDate = 'all';
                dateButtons.forEach((btn) => btn.classList.remove('selected'));
                document.querySelector('.agenda-date-button[data-date="all"]').classList.add('selected');
            } else {
                // Otherwise, set the clicked date as active
                activeDate = selectedDate;
                dateButtons.forEach((btn) => btn.classList.remove('selected'));
                button.classList.add('selected');
                dataLayerPush('searchFilter', dateFilterData);
            }
    
            applyFilters();
        });
    });

    tagButtons.forEach((button) => {
        button.addEventListener('click', () => {
            searchQuery = '';
            searchBar.value = '';
            const tag = button.getAttribute('data-tag');
            const tagFilterData = {
                filterInfo: tag,
                filterType: 'Tag',
            };
            if (tag === 'all') {
                activeTags = [];
                tagButtons.forEach((btn) => btn.classList.remove('selected'));
                button.classList.add('selected');
            } else {
                button.classList.toggle('selected');
                if (button.classList.contains('selected')) {
                    activeTags.push(tag);
                    dataLayerPush('searchFilter', tagFilterData);
                } else {
                    activeTags = activeTags.filter((t) => t !== tag);
                }
                document.querySelector('.agenda-tag-button[data-tag="all"]').classList.remove('selected');
            }
            applyFilters();
        });
    });

    /*
    trackButtons.forEach((button) => {
        button.addEventListener('click', () => {
            searchQuery = '';
            searchBar.value = '';
            const track = button.getAttribute('data-track-name');
            const trackFilterData = {
                filterInfo: track,
                filterType: 'Track',
            };
            if (track === 'all') {
                activeTracks = [];
                trackButtons.forEach((btn) => btn.classList.remove('selected'));
                button.classList.add('selected');
            } else {
                button.classList.toggle('selected');
                if (button.classList.contains('selected')) {
                    activeTracks.push(track);
                    dataLayerPush('searchFilter', trackFilterData);
                } else {
                    activeTracks = activeTracks.filter((t) => t !== track);
                }
                // document.querySelector('.agenda-track-button[data-track-name="all"]').classList.remove('selected');
                document.querySelector('.sticky-track-bar-button[data-track-name="all"]').classList.remove('selected');
            }
            applyFilters();
        });
    });
    */
    trackButtons.forEach(button => {
        button.addEventListener('click', () => {
          const track = button.getAttribute('data-track-name');
          const isAll = track === 'all';
      
          if (isAll) {
            // reset “all”
            activeTracks = [];
            trackButtons.forEach(btn => btn.classList.remove('selected'));
            trackButtons
              .forEach(btn => {
                if (btn.getAttribute('data-track-name') === 'all') {
                  btn.classList.add('selected');
                }
              });
          } else {
            // will we select or deselect?
            const willSelect = !button.classList.contains('selected');
      
            // grab only the buttons with *this* track name
            const matching = Array.from(trackButtons).filter(btn =>
              btn.getAttribute('data-track-name') === track
            );
      
            // toggle them all together
            matching.forEach(btn =>
              btn.classList.toggle('selected', willSelect)
            );
      
            if (willSelect) {
              activeTracks.push(track);
              dataLayerPush('searchFilter', { filterInfo: track, filterType: 'Track' });
            } else {
              activeTracks = activeTracks.filter(t => t !== track);
            }
      
            // make sure “all” buttons are un-selected
            trackButtons
              .forEach(btn => {
                if (btn.getAttribute('data-track-name') === 'all') {
                  btn.classList.remove('selected');
                }
              });
          }
      
          applyFilters();
          updateActiveFiltersDisplay();
        });
      });


    searchBar.addEventListener('input', (e) => {
        searchQuery = e.target.value.toLowerCase();
        activeDate = 'all';
        activeTags = [];
        activeTracks = [];
        // activeSessionTypes = [];
        // Remove the 'selected' class from all filter buttons
        tagButtons.forEach((button) => button.classList.remove('selected'));
        trackButtons.forEach((button) => button.classList.remove('selected'));
        // sessionTypeButtons.forEach((button) => button.classList.remove('selected'));

        // Reset the date buttons to the "All Sessions" button
        dateButtons.forEach((button) => button.classList.remove('selected'));
        document.querySelector('.agenda-date-button[data-date="all"]').classList.add('selected');
        applyFilters();
    });

    clearFiltersButton.addEventListener('click', () => {
        activeDate = 'all';
        activeTags = [];
        activeTracks = [];
        // activeSessionTypes = [];
        searchQuery = '';
        // Remove the 'selected' class from all tag buttons
        tagButtons.forEach((button) => button.classList.remove('selected'));
        trackButtons.forEach((button) => button.classList.remove('selected'));
        // sessionTypeButtons.forEach((button) => button.classList.remove('selected'));

        // Reset the date buttons to the "All Sessions" button
        dateButtons.forEach((button) => button.classList.remove('selected'));
        document.querySelector('.agenda-date-button[data-date="all"]').classList.add('selected');

        // Clear the search bar
        searchBar.value = '';

        applyFilters();
    });

     // Add event listeners to session items
     sessionItems.forEach(item => {
        const button = item.querySelector('.agenda-session-details-button');
        if (button) {
            button.addEventListener('click', () => openModal(item));
        }
    });

    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            closeModal();
        }
    });

    // Auto Scroll Hover event handler
    /*
    let isScrolling = false;
    scrollPrompt.addEventListener('mouseover', () => {
        isScrolling = true;
        scrollInterval = setInterval(() => {
        if (isScrolling) {
            modalBodyWrapper.scrollTop += 1;
        }
        }, 5);
    });

    scrollPrompt.addEventListener('mouseout', () => {
        isScrolling = false;
        clearInterval(scrollInterval);
    });
    */
    triggerModalFromURL();
});
