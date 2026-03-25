import './bootstrap';

document.addEventListener('change', (event) => {
    if (!(event.target instanceof HTMLInputElement)) {
        return;
    }

    if (event.target.type !== 'date' || event.target.value === '') {
        return;
    }

    const form = event.target.closest('form[data-auto-submit]');

    if (!(form instanceof HTMLFormElement)) {
        return;
    }

    form.requestSubmit();
});
