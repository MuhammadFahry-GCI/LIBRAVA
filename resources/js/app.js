const sidebar = document.querySelector('#sidebar');
const backdrop = document.querySelector('.mobile-backdrop');

document.querySelector('[data-menu-toggle]')?.addEventListener('click', () => {
    sidebar?.classList.add('is-open');
    backdrop?.classList.add('is-visible');
});

document.querySelector('[data-menu-close]')?.addEventListener('click', () => {
    sidebar?.classList.remove('is-open');
    backdrop?.classList.remove('is-visible');
});

const dismissFlash = (flash) => {
    if (!(flash instanceof HTMLElement) || flash.classList.contains('is-dismissing')) {
        return;
    }

    flash.classList.add('is-dismissing');
    window.setTimeout(() => flash.remove(), 220);
};

document.querySelectorAll('[data-dismiss]').forEach((button) => {
    button.addEventListener('click', () => dismissFlash(button.closest('.flash')));
});

document.querySelectorAll('.flash[data-autodismiss]').forEach((flash) => {
    const delay = Number(flash.dataset.autodismiss);

    if (Number.isFinite(delay) && delay > 0) {
        window.setTimeout(() => dismissFlash(flash), delay);
    }
});

document.querySelectorAll('[data-return-confirm-open]').forEach((button) => {
    const dialogId = button.getAttribute('aria-controls');
    const dialog = dialogId ? document.getElementById(dialogId) : null;

    if (!(dialog instanceof HTMLDialogElement)) {
        return;
    }

    button.addEventListener('click', () => dialog.showModal());
});

document.querySelectorAll('[data-return-confirm-cancel]').forEach((button) => {
    button.addEventListener('click', () => button.closest('dialog')?.close());
});

document.querySelectorAll('dialog[data-return-confirm]').forEach((dialog) => {
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
});

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.passwordTarget);

        if (!(input instanceof HTMLInputElement)) {
            return;
        }

        const isVisible = input.type === 'text';
        input.type = isVisible ? 'password' : 'text';
        button.textContent = isVisible ? 'Tampilkan' : 'Sembunyikan';
        button.setAttribute('aria-label', isVisible ? 'Tampilkan password' : 'Sembunyikan password');
        button.setAttribute('aria-pressed', String(!isVisible));
    });
});

document.querySelectorAll('[data-cover-input]').forEach((input) => {
    input.addEventListener('change', () => {
        const file = input.files?.[0];
        const preview = document.querySelector('[data-cover-preview]');
        const previewWrap = document.querySelector('[data-cover-preview-wrap]');

        if (!(file instanceof File) || !(preview instanceof HTMLImageElement) || !(previewWrap instanceof HTMLElement)) {
            return;
        }

        const reader = new FileReader();
        reader.addEventListener('load', () => {
            if (typeof reader.result === 'string') {
                preview.src = reader.result;
                previewWrap.hidden = false;
            }
        });
        reader.readAsDataURL(file);
    });
});
