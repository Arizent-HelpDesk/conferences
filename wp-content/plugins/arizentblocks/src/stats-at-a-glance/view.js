document.addEventListener('DOMContentLoaded', () => {
    const statElements = document.querySelectorAll('.stats-module-data-item-num');

    const startCounting = (element) => {
        // Look for the first data-* attribute
        const targetAttribute = Object.keys(element.dataset).find(attr => element.dataset[attr]);
        const targetValue = parseInt(element.dataset[targetAttribute], 10);

        // Skip if no valid target value
        if (isNaN(targetValue) || targetValue < 0) {
            console.warn(`Invalid target value for element:`, element);
            return;
        }

        const duration = 1500; // Animation duration in milliseconds (1.5 seconds)
        const startTime = performance.now();

        const animate = (currentTime) => {
            const elapsedTime = currentTime - startTime;
            const progress = Math.min(elapsedTime / duration, 1); // Ensure progress doesn't exceed 1

            // Balanced easing function
            const easedProgress = progress < 0.85
                ? 1 - Math.pow(1 - progress, 3) // Normal ease-out for the first 85%
                : 1 - Math.pow(1 - (progress - 0.85) * 6.67, 3) * 0.2; // Slower ease-out for the final 15%

            // Calculate the current value
            const currentNumber = Math.floor(targetValue * easedProgress);

            // Retain the original suffix (e.g., %, +)
            const suffix = element.textContent.replace(/\d+/g, '').trim();
            element.textContent = `${currentNumber}${suffix}`;

            if (progress < 1) {
                requestAnimationFrame(animate);
            } else {
                // Ensure the final value is set
                element.textContent = `${targetValue}${suffix}`;
            }
        };

        requestAnimationFrame(animate);
    };

    // Use IntersectionObserver to detect when elements are in the viewport
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    startCounting(entry.target);
                    observer.unobserve(entry.target); // Stop observing once animation starts
                }
            });
        },
        { threshold: 0.5 } // Start counting when 50% of the element is visible
    );

    statElements.forEach((element) => {
        observer.observe(element);
    });
});
