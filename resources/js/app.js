import Alpine from 'alpinejs';
import PhotoSwipeLightbox from 'photoswipe/lightbox';
import 'photoswipe/style.css';

document.querySelectorAll('[data-product-gallery]').forEach((gallery) => {
    const galleryLinks = [...gallery.querySelectorAll('.product-gallery__zoom')];
    const thumbnailStrip = gallery.querySelector('.product-gallery__thumbs');

    if (thumbnailStrip) {
        let dragStartX = 0;
        let dragStartScroll = 0;
        let dragged = false;
        let activePointerId = null;

        thumbnailStrip.addEventListener('pointerdown', (event) => {
            if (event.pointerType !== 'mouse' || event.button !== 0) return;

            activePointerId = event.pointerId;
            dragStartX = event.clientX;
            dragStartScroll = thumbnailStrip.scrollLeft;
            dragged = false;
        });

        thumbnailStrip.addEventListener('pointermove', (event) => {
            if (event.pointerId !== activePointerId) return;

            const distance = event.clientX - dragStartX;
            if (!dragged && Math.abs(distance) > 4) {
                dragged = true;
                thumbnailStrip.setPointerCapture(event.pointerId);
                thumbnailStrip.classList.add('product-gallery__thumbs--dragging');
            }

            if (!dragged) return;

            thumbnailStrip.scrollLeft = dragStartScroll - distance;
        });

        const stopDragging = (event) => {
            if (event.pointerId !== activePointerId) return;

            if (thumbnailStrip.hasPointerCapture(event.pointerId)) {
                thumbnailStrip.releasePointerCapture(event.pointerId);
            }

            activePointerId = null;
            thumbnailStrip.classList.remove('product-gallery__thumbs--dragging');
        };

        thumbnailStrip.addEventListener('pointerup', stopDragging);
        thumbnailStrip.addEventListener('pointercancel', stopDragging);
        thumbnailStrip.addEventListener('click', (event) => {
            if (!dragged) return;

            event.preventDefault();
            event.stopImmediatePropagation();
            dragged = false;
        }, true);
    }

    galleryLinks.forEach((link) => {
        const image = link.querySelector('img');
        const setImageSize = () => {
            link.dataset.pswpWidth = image.naturalWidth;
            link.dataset.pswpHeight = image.naturalHeight;
        };

        if (image.complete) {
            setImageSize();
        } else {
            image.addEventListener('load', setImageSize, { once: true });
        }
    });

    const lightbox = new PhotoSwipeLightbox({
        gallery,
        children: '.product-gallery__zoom',
        pswpModule: () => import('photoswipe'),
        bgOpacity: 0.76,
        wheelToZoom: true,
    });

    lightbox.on('change', () => {
        const activeLink = galleryLinks[lightbox.pswp.currIndex];

        gallery.dispatchEvent(new CustomEvent('gallery-image-change', {
            detail: { id: Number(activeLink.dataset.imageId) },
        }));
    });

    lightbox.init();
});

window.Alpine = Alpine;
Alpine.start();
