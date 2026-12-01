for (const gallery of document.querySelectorAll('[data-project-gallery]')) {
    const dialog = gallery.querySelector('[data-gallery-dialog]');
    const preview = gallery.querySelector('[data-gallery-preview]');
    const count = gallery.querySelector('[data-gallery-count]');
    const images = [...gallery.querySelectorAll('[data-gallery-image]')];
    let activeIndex = 0;

    function showImage(index) {
        activeIndex = (index + images.length) % images.length;
        const link = images[activeIndex];
        preview.src = link.href;
        preview.alt = link.querySelector('img').alt;
        count.textContent = count.dataset.format
            .replace(':number', String(activeIndex + 1))
            .replace(':total', String(images.length));
    }

    images.forEach((link, index) => {
        link.addEventListener('click', (event) => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;

            event.preventDefault();
            showImage(index);
            dialog.showModal();
        });
    });

    for (const button of dialog.querySelectorAll('[data-gallery-step]')) {
        button.addEventListener('click', () => showImage(activeIndex + Number(button.dataset.galleryStep)));
    }

    dialog.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') showImage(activeIndex - 1);
        if (event.key === 'ArrowRight') showImage(activeIndex + 1);
    });

    dialog.addEventListener('click', (event) => {
        if (event.target !== dialog) return;

        const { left, right, top, bottom } = dialog.getBoundingClientRect();
        if (event.clientX < left || event.clientX > right || event.clientY < top || event.clientY > bottom) {
            dialog.close();
        }
    });
}
