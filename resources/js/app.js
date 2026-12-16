const DISMISS_ALERT_SELECTOR = '[data-dismiss-alert]';
const DIALOG_TRIGGER_SELECTOR = '[data-dialog-target]';
const DIALOG_CLOSE_SELECTOR = '[data-dialog-close]';
const IMAGE_UPLOAD_SELECTOR = '[data-image-upload]';
const USER_MENU_SELECTOR = '[data-user-menu]';

const MAX_IMAGE_BYTES = 5 * 1024 * 1024;
const ALLOWED_IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

function dismissAlert(button) {
    button.closest('[data-alert]')?.remove();
}

function openDialog(trigger) {
    const dialog = document.getElementById(trigger.dataset.dialogTarget);

    if (!(dialog instanceof HTMLDialogElement)) {
        return;
    }

    dialog.returnFocusTo = trigger;
    dialog.showModal();
}

function wireDialogs() {
    document.querySelectorAll(DIALOG_TRIGGER_SELECTOR).forEach((trigger) => {
        trigger.addEventListener('click', () => openDialog(trigger));
    });

    document.querySelectorAll('dialog').forEach((dialog) => {
        dialog.querySelectorAll(DIALOG_CLOSE_SELECTOR).forEach((button) => {
            button.addEventListener('click', () => dialog.close());
        });

        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) {
                dialog.close();
            }
        });

        dialog.addEventListener('close', () => {
            dialog.returnFocusTo?.focus();
        });
    });
}

function wireImageUploads() {
    document.querySelectorAll(IMAGE_UPLOAD_SELECTOR).forEach((root) => {
        const input = root.querySelector('[data-image-input]');
        const preview = root.querySelector('[data-image-preview]');
        const placeholder = root.querySelector('[data-image-placeholder]');
        const error = root.querySelector('[data-image-error]');
        const dropzone = root.querySelector('[data-image-dropzone]') ?? root;

        if (!input || !preview) {
            return;
        }

        const showError = (message) => {
            if (!error) {
                return;
            }

            error.textContent = message;
            error.classList.remove('hidden');
        };

        const clearError = () => {
            if (!error) {
                return;
            }

            error.textContent = '';
            error.classList.add('hidden');
        };

        const showPreview = (file) => {
            clearError();

            if (!ALLOWED_IMAGE_TYPES.includes(file.type)) {
                showError('Please choose a JPG, PNG, or WebP image.');
                input.value = '';

                return;
            }

            if (file.size > MAX_IMAGE_BYTES) {
                showError('The image must be 5 MB or smaller.');
                input.value = '';

                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
            placeholder?.classList.add('hidden');
        };

        input.addEventListener('change', () => {
            const file = input.files?.[0];

            if (file) {
                showPreview(file);
            }
        });

        ['dragenter', 'dragover'].forEach((eventName) => {
            dropzone.addEventListener(eventName, (event) => {
                event.preventDefault();
                dropzone.classList.add('border-yummy-primary', 'bg-orange-50');
            });
        });

        ['dragleave', 'drop'].forEach((eventName) => {
            dropzone.addEventListener(eventName, (event) => {
                event.preventDefault();
                dropzone.classList.remove('border-yummy-primary', 'bg-orange-50');
            });
        });

        dropzone.addEventListener('drop', (event) => {
            const file = event.dataTransfer?.files?.[0];

            if (!file) {
                return;
            }

            const transfer = new DataTransfer();
            transfer.items.add(file);
            input.files = transfer.files;
            showPreview(file);
        });
    });
}

/**
 * Close open account menus (native <details>) on an outside click or Escape,
 * returning focus to the menu button after Escape.
 */
function wireUserMenus() {
    const menus = document.querySelectorAll(USER_MENU_SELECTOR);

    if (menus.length === 0) {
        return;
    }

    document.addEventListener('click', (event) => {
        menus.forEach((menu) => {
            if (menu.open && !menu.contains(event.target)) {
                menu.open = false;
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') {
            return;
        }

        menus.forEach((menu) => {
            if (menu.open) {
                menu.open = false;
                menu.querySelector('summary')?.focus();
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll(DISMISS_ALERT_SELECTOR).forEach((button) => {
        button.addEventListener('click', () => dismissAlert(button));
    });

    wireDialogs();
    wireImageUploads();
    wireUserMenus();
});
