import './bootstrap';
import * as bootstrap from 'bootstrap';
import Chart from 'chart.js/auto';

window.bootstrap = bootstrap;
window.Chart = Chart;

const initializeCharacterCounter = (input) => {
    if (input.dataset.counterInitialized === 'true') return;

    const max = Number(input.dataset.counterMax);
    if (!Number.isFinite(max) || max < 0) return;

    const counter = document.createElement('div');
    counter.className = 'character-counter';
    counter.setAttribute('aria-live', 'polite');
    const inputGroup = input.closest('.input-group');
    (inputGroup ?? input).insertAdjacentElement('afterend', counter);
    input.dataset.counterInitialized = 'true';

    const updateCounter = () => {
        const length = input.value.length;
        counter.textContent = `${length} / ${max}`;
        counter.classList.toggle('is-near-limit', length > max * 0.9 && length <= max);
        counter.classList.toggle('is-over-limit', length > max);
    };

    input.addEventListener('input', updateCounter);
    updateCounter();
};

const initializeCharacterCounters = (root = document) => {
    root.querySelectorAll('[data-counter-max]').forEach((input) => {
        initializeCharacterCounter(input);
    });
};

const initializePricePreviews = (root = document) => {
    root.querySelectorAll('[data-price-preview]').forEach((input) => {
        const preview = document.querySelector(`[data-price-preview-for="${input.id}"]`);
        if (!preview) return;

        const updatePreview = () => {
            const value = Number(input.value);
            preview.textContent = Number.isFinite(value)
                ? `Rp ${new Intl.NumberFormat('id-ID').format(value)}`
                : 'Rp 0';
        };

        input.addEventListener('input', updatePreview);
        updatePreview();
    });
};

const initializeImagePreviews = (root = document) => {
    root.querySelectorAll('[data-image-preview]').forEach((input) => {
        input.addEventListener('change', () => {
            const preview = document.querySelector(`[data-image-preview-for="${input.id}"]`);
            if (!preview) return;

            const file = input.files?.[0];
            if (!file || !file.type.startsWith('image/')) {
                preview.classList.add('d-none');
                preview.querySelector('img')?.removeAttribute('src');
                return;
            }

            const reader = new FileReader();
            reader.addEventListener('load', () => {
                preview.querySelector('img').src = reader.result;
                preview.classList.remove('d-none');
            });
            reader.readAsDataURL(file);
        });
    });
};

const initializeAdminFormHelpers = () => {
    initializeCharacterCounters();
    initializePricePreviews();
    initializeImagePreviews();

    const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            mutation.addedNodes.forEach((node) => {
                if (!(node instanceof HTMLElement)) return;
                initializeCharacterCounters(node);
                initializePricePreviews(node);
                initializeImagePreviews(node);
            });
        });
    });

    observer.observe(document.body, { childList: true, subtree: true });
};

document.addEventListener('DOMContentLoaded', initializeAdminFormHelpers);
