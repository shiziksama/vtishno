import Alpine from 'alpinejs';
import PhotoSwipeLightbox from 'photoswipe/lightbox';
import 'photoswipe/style.css';

const toastRegion = document.querySelector('[data-toast-region]');

const showToast = (message, type = 'success') => {
    if (!toastRegion || !message) return;

    const toast = document.createElement('div');
    toast.className = `toast toast--${type}`;
    toast.setAttribute('role', type === 'error' ? 'alert' : 'status');
    toast.textContent = message;
    toastRegion.append(toast);

    requestAnimationFrame(() => toast.classList.add('toast--visible'));
    window.setTimeout(() => {
        toast.classList.remove('toast--visible');
        toast.addEventListener('transitionend', () => toast.remove(), { once: true });
        window.setTimeout(() => toast.remove(), 400);
    }, 4000);
};

const updateCartCount = (count) => {
    const badge = document.querySelector('[data-cart-count]');
    if (!badge || typeof count !== 'number') return;

    badge.textContent = count;
    badge.hidden = count === 0;
};

const responseError = async (response) => {
    try {
        const payload = await response.json();
        const validationMessage = Object.values(payload.errors || {}).flat()[0];
        return validationMessage || payload.message;
    } catch {
        return null;
    }
};

document.addEventListener('submit', async (event) => {
    const form = event.target.closest('form[data-ajax-form]');
    if (!form) return;

    event.preventDefault();
    if (form.dataset.submitting === 'true') return;

    form.dataset.submitting = 'true';
    const submitter = event.submitter;
    if (submitter) submitter.disabled = true;

    try {
        const response = await fetch(form.action, {
            method: form.method,
            body: new FormData(form),
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (!response.ok) {
            throw new Error(await responseError(response) || toastRegion?.dataset.errorMessage);
        }

        const payload = await response.json();

        if (payload.redirectUrl) {
            window.location.assign(payload.redirectUrl);
            return;
        }

        updateCartCount(payload.cartCount);

        const cartContent = document.querySelector('[data-cart-content]');
        if (cartContent && payload.cartHtml) {
            const template = document.createElement('template');
            template.innerHTML = payload.cartHtml.trim();
            cartContent.replaceWith(template.content.firstElementChild);
        }

        if (form.hasAttribute('data-reset-on-success')) form.reset();
        showToast(payload.message);
    } catch (error) {
        showToast(error.message || toastRegion?.dataset.errorMessage, 'error');
    } finally {
        delete form.dataset.submitting;
        if (submitter) submitter.disabled = false;
    }
});

document.addEventListener('change', (event) => {
    if (event.target.matches('[data-ajax-submit-on-change]')) {
        event.target.form?.requestSubmit();
    }
});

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
