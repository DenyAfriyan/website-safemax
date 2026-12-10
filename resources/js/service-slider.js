const slider = document.querySelector('[data-service-slider]');

if (slider) {
    const slides = [...slider.querySelectorAll('[data-service-slide]')];
    const controls = slider.querySelectorAll('[data-service-select]');
    let activeIndex = 0;
    let timer;

    function nextSlide() {
        showSlide((activeIndex + 1) % slides.length);
    }

    function scheduleNext() {
        clearTimeout(timer);
        timer = setTimeout(nextSlide, 6000);
    }

    function showSlide(index) {
        clearTimeout(timer);
        activeIndex = index;
        for (const [slideIndex, slide] of slides.entries()) {
            slide.hidden = slideIndex !== index;
            const video = slide.querySelector('video');
            if (video) {
                video.pause();
                video.currentTime = 0;
            }
        }
        for (const control of controls) {
            if (control.dataset.serviceSelect === slides[index].dataset.serviceSlide) {
                control.setAttribute('aria-current', 'true');
            } else {
                control.removeAttribute('aria-current');
            }
        }
        const video = slides[index].querySelector('video');
        if (video) {
            video.play().catch(() => {
                if (activeIndex === index) scheduleNext();
            });
        } else {
            scheduleNext();
        }
    }

    for (const [index, slide] of slides.entries()) {
        const video = slide.querySelector('video');
        video?.addEventListener('ended', () => {
            if (activeIndex === index) nextSlide();
        });
        video?.addEventListener('error', () => {
            if (activeIndex === index) scheduleNext();
        });
    }
    for (const control of controls) {
        control.addEventListener('click', (event) => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            if (control.hasAttribute('aria-current')) return;
            showSlide(slides.findIndex((slide) => slide.dataset.serviceSlide === control.dataset.serviceSelect));
        });
    }
    if (slides.length) showSlide(0);
}
