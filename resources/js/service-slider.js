const slider = document.querySelector('[data-service-slider]');

if (slider) {
    const slides = slider.querySelectorAll('[data-service-slide]');
    const controls = slider.querySelectorAll('[data-service-select]');

    for (const control of controls) {
        control.addEventListener('click', (event) => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;

            event.preventDefault();
            if (control.hasAttribute('aria-current')) return;

            for (const slide of slides) {
                slide.hidden = slide.dataset.serviceSlide !== control.dataset.serviceSelect;
            }

            for (const item of controls) {
                if (item === control) {
                    item.setAttribute('aria-current', 'true');
                } else {
                    item.removeAttribute('aria-current');
                }
            }
        });
    }
}
