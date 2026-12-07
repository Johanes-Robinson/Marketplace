
import Alpine from 'alpinejs';
import './echo';

window.Alpine = Alpine;

Alpine.start();

const fieldLabel = (field) => {
    const container = field.closest('div');
    const label = container?.querySelector('label');

    return label?.textContent.trim().replace(/\s+/g, ' ') || 'Kolom ini';
};

document.addEventListener('invalid', (event) => {
    const field = event.target;

    if (!(field instanceof HTMLInputElement)
        && !(field instanceof HTMLSelectElement)
        && !(field instanceof HTMLTextAreaElement)) {
        return;
    }

    const label = fieldLabel(field);

    if (field.validity.valueMissing) {
        field.setCustomValidity(`${label} wajib diisi.`);
    } else if (field.validity.typeMismatch && field.type === 'email') {
        field.setCustomValidity('Masukkan alamat email yang valid.');
    } else if (field.validity.patternMismatch) {
        field.setCustomValidity(`Format ${label.toLowerCase()} tidak sesuai.`);
    } else if (field.validity.tooShort) {
        field.setCustomValidity(`${label} minimal ${field.minLength} karakter.`);
    } else if (field.validity.rangeUnderflow) {
        field.setCustomValidity(`${label} minimal ${field.min}.`);
    } else if (field.validity.rangeOverflow) {
        field.setCustomValidity(`${label} maksimal ${field.max}.`);
    }
}, true);

document.addEventListener('input', (event) => {
    if (event.target instanceof HTMLInputElement
        || event.target instanceof HTMLSelectElement
        || event.target instanceof HTMLTextAreaElement) {
        event.target.setCustomValidity('');
    }
}, true);

document.addEventListener('change', (event) => {
    if (event.target instanceof HTMLInputElement
        || event.target instanceof HTMLSelectElement
        || event.target instanceof HTMLTextAreaElement) {
        event.target.setCustomValidity('');
    }
}, true);

document.addEventListener('DOMContentLoaded', () => {
    const firstInvalidField = document.querySelector('[aria-invalid="true"]');
    const feedback = document.querySelector('#form-feedback[role="alert"]');
    const target = firstInvalidField ?? feedback;

    if (!target) {
        return;
    }

    window.requestAnimationFrame(() => {
        target.scrollIntoView({ behavior: 'smooth', block: 'center' });
        target.focus({ preventScroll: true });
    });
});
