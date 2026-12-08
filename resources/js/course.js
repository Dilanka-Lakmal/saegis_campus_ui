document.addEventListener("DOMContentLoaded", function () {
    const heroSlides = document.querySelectorAll(".hero-slide");
    const heroDots = document.querySelectorAll(".hero-dot");

    if (!heroSlides.length) return;

    let currentSlide = 0;
    let slideTimer = null;

    function nextSlide() {
        const nextIndex = (currentSlide + 1) % heroSlides.length;
        showSlide(nextIndex);
    }

    // Attach 'ended' listener to ALL video slides dynamically
    heroSlides.forEach((slide, idx) => {
        const video = slide.querySelector("video");
        if (video) {
            video.removeAttribute("loop");
            video.addEventListener("ended", function () {
                if (currentSlide === idx) {
                    nextSlide();
                }
            });
        }
    });

    function showSlide(index) {
        if (slideTimer) clearTimeout(slideTimer);

        // Pause and reset any playing videos on other slides
        heroSlides.forEach((slide) => {
            slide.classList.remove("active");
            const vid = slide.querySelector("video");
            if (vid) vid.pause();
        });

        heroDots.forEach((dot) => dot.classList.remove("active"));

        currentSlide = index;
        const targetSlide = heroSlides[currentSlide];

        targetSlide.classList.add("active");
        if (heroDots[currentSlide]) {
            heroDots[currentSlide].classList.add("active");
        }

        const slideType = targetSlide.getAttribute("data-type");

        if (slideType === "video") {
            const targetVideo = targetSlide.querySelector("video");
            if (targetVideo) {
                targetVideo.currentTime = 0;
                targetVideo.play().catch((err) => {
                    console.log("Video Play Error:", err);
                    // Fallback timer if browser blocks autoplay
                    slideTimer = setTimeout(nextSlide, 5000);
                });
            }
        } else {
            // Only auto-advance if there is more than 1 slide
            if (heroSlides.length > 1) {
                const duration = parseInt(targetSlide.getAttribute("data-duration")) || 5000;
                slideTimer = setTimeout(nextSlide, duration);
            }
        }
    }

    heroDots.forEach((dot) => {
        dot.addEventListener("click", function () {
            const slideIndex = parseInt(this.getAttribute("data-slide"));
            showSlide(slideIndex);
        });
    });

    showSlide(0);
});