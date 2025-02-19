document.addEventListener('DOMContentLoaded', () => {
    const announcementsWrapper = document.querySelector('.splash-testimonial-content-wrapper');
    const dots = document.querySelectorAll('.splash-dot');
    const items = document.querySelectorAll('.splash-testimonial-item');
    const backArrow = document.querySelector('.testimonial-arrow-svg-wrapper.back');
    const forwardArrow = document.querySelector('.testimonial-arrow-svg-wrapper.forward');
    const progressCircle = document.querySelector('.testimonial-progress');
    const pausePlayButton = document.querySelector('.testimonial-pause-play-button');
    const circleWrapper = document.querySelector('.testimonial-circular-timer .testimonial-progress-circle .testimonial-progress'); // For flipping

    let currentIndex = 0;
    let isPaused = false;
    let autoScrollStartTime;
    let autoScrollElapsedTime = 0;
    const autoScrollDuration = 8000; // 8 seconds
    let animationFrameId;
    let autoPlayCycle = 0; // Tracks the even/odd cycles

    // Circle settings
    const circleCircumference = 2 * Math.PI * 18; // Radius is 22
    progressCircle.style.strokeDasharray = circleCircumference;

    const updateWrapperTransform = () => {
        const wrapperWidth = announcementsWrapper.offsetWidth;
        const offset = -currentIndex * wrapperWidth;
        announcementsWrapper.style.transform = `translateX(${offset}px)`;
    };

    const updateActiveItem = (index) => {
        items.forEach((item, idx) => {
            item.classList.toggle('active', idx === index);
        });

        dots.forEach((dot, idx) => {
            dot.classList.toggle('active', idx === index);
        });

        updateWrapperTransform();
    };

    const goToNext = () => {
        currentIndex = (currentIndex + 1) % items.length;
        updateActiveItem(currentIndex);
        resetAutoScroll(false); // False: auto-play triggered
    };

    const goToPrevious = () => {
        currentIndex = (currentIndex - 1 + items.length) % items.length;
        updateActiveItem(currentIndex);
        resetAutoScroll(true); // True: user interaction triggered
    };

    const startAutoScroll = () => {
        isPaused = false;
        pausePlayButton.classList.add('pause');
        pausePlayButton.classList.remove('play');
        autoScrollStartTime = performance.now() - autoScrollElapsedTime;

        const step = (currentTime) => {
            if (isPaused) return;

            autoScrollElapsedTime = currentTime - autoScrollStartTime;

            // Calculate progress for the circle
            const progress = Math.min(autoScrollElapsedTime / autoScrollDuration, 1);
            const dashOffset =
                autoPlayCycle % 2 === 0
                    ? circleCircumference * (1 - progress) // Even: count down
                    : circleCircumference * progress; // Odd: count up

            progressCircle.style.strokeDashoffset = dashOffset;

            if (progress < 1) {
                animationFrameId = requestAnimationFrame(step);
            } else {
                // Flip the circle on odd cycles
                if (autoPlayCycle % 2 === 0) {
                    progressCircle.style.transform = 'scale(-1, 1) rotate(180deg)';
                    progressCircle.style.transformOrigin = 'center';
                } else {
                    progressCircle.style.transform = 'scale(1, 1)';
                }
                autoPlayCycle++;
                goToNext();
            }
        };

        animationFrameId = requestAnimationFrame(step);
    };

    const stopAutoScroll = () => {
        isPaused = true;
        pausePlayButton.classList.add('play');
        pausePlayButton.classList.remove('pause');
        cancelAnimationFrame(animationFrameId);
    };

    const resetAutoScroll = (isUserInteraction = true) => {
        stopAutoScroll();

        // Reset for user interaction
        if (isUserInteraction) {
            autoPlayCycle = 0;
            progressCircle.style.transform = 'scale(1, 1)'; // Reset orientation
        }

        autoScrollElapsedTime = 0;
        progressCircle.style.strokeDashoffset = circleCircumference;
        startAutoScroll();
    };

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            currentIndex = index;
            updateActiveItem(currentIndex);
            resetAutoScroll(true);
        });
    });

    forwardArrow.addEventListener('click', goToNext);
    backArrow.addEventListener('click', goToPrevious);

    pausePlayButton.addEventListener('click', () => {
        if (isPaused) {
            startAutoScroll();
        } else {
            stopAutoScroll();
        }
    });

    window.addEventListener('resize', updateWrapperTransform);

    // Initialize
    updateWrapperTransform();
    startAutoScroll();
});
