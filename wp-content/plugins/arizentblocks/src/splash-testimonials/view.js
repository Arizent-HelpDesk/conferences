document.addEventListener("DOMContentLoaded", function () {
    const carouselWrapper = document.querySelector(".splash-testimonial-items-wrapper");
    const slides = document.querySelectorAll(".splash-testimonial-item");
    const prevButton = document.querySelector(".testimonial-arrow-svg-wrapper.back");
    const nextButton = document.querySelector(".testimonial-arrow-svg-wrapper.forward");
    const dots = document.querySelectorAll(".splash-dot");
    const progressCircle = document.querySelector(".testimonial-progress");
    const pausePlayButton = document.querySelector(".testimonial-pause-play-button");

    let currentIndex = 0;
    let autoPlayInterval;
    let isPaused = false;
    let autoPlayCycle = 0;
    const slideCount = slides.length;
    let slideWidth = document.querySelector(".splash-testimonial-carousel").offsetWidth;

    // Update slide width dynamically
    const updateSlideWidth = () => {
        slideWidth = document.querySelector(".splash-testimonial-carousel").offsetWidth;
    };

    // Function to update carousel position
    const updateCarousel = () => {
        const offset = -currentIndex * slideWidth;
        carouselWrapper.style.transform = `translateX(${offset}px)`;
        updateDots();
    };

    // Function to update active dot
    const updateDots = () => {
        dots.forEach((dot, idx) => {
            dot.classList.toggle("active", idx === currentIndex);
        });
    };

    // Function to go to next slide
    const goToNext = () => {
        currentIndex = (currentIndex + 1) % slideCount;
        updateCarousel();
        resetAutoPlay();
    };

    // Function to go to previous slide
    const goToPrevious = () => {
        currentIndex = (currentIndex - 1 + slideCount) % slideCount;
        updateCarousel();
        resetAutoPlay();
    };

    // Click event for next button
    nextButton.addEventListener("click", goToNext);
    
    // Click event for previous button
    prevButton.addEventListener("click", goToPrevious);

    // Click event for dots
    dots.forEach((dot, index) => {
        dot.addEventListener("click", () => {
            currentIndex = index;
            updateCarousel();
            resetAutoPlay();
        });
    });

    // Auto-play function
    const startAutoPlay = () => {
        if (!isPaused) {
            autoPlayInterval = setInterval(goToNext, 5000);
        }
    };

    // Reset auto-play on user interaction
    const resetAutoPlay = () => {
        clearInterval(autoPlayInterval);
        startAutoPlay();
    };

    // Pause/Play Button
    pausePlayButton.addEventListener("click", () => {
        isPaused = !isPaused;
        if (isPaused) {
            clearInterval(autoPlayInterval);
            pausePlayButton.classList.add("play");
            pausePlayButton.classList.remove("pause");
        } else {
            pausePlayButton.classList.add("pause");
            pausePlayButton.classList.remove("play");
            startAutoPlay();
        }
    });

    // Initialize the carousel
    updateSlideWidth();
    updateCarousel();
    startAutoPlay();

    // Update slide width & offset on window resize
    window.addEventListener("resize", () => {
        updateSlideWidth();
        updateCarousel();
    });
});
