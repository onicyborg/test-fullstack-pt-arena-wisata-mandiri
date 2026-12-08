(() => {
    const form = document.querySelector('.fc-request-form');
    if (!form) return;

    const region = form.closest('#permintaan');
    const feedback = region.querySelector('[data-request-feedback]');
    const toast = region.querySelector('[data-request-toast]');
    const toastTitle = toast.querySelector('[data-toast-title]');
    const toastMessage = toast.querySelector('[data-toast-message]');
    const status = region.querySelector('[data-toast-success]');
    const alert = region.querySelector('[data-toast-error]');
    const submit = form.querySelector('button[type="submit"]');
    let returnFocus;
    let announcement;

    function notify(type, title, message, focusTarget) {
        returnFocus = focusTarget;
        toast.dataset.type = type;
        toastTitle.textContent = title;
        toastMessage.textContent = message;
        toast.hidden = false;
        status.textContent = '';
        alert.textContent = '';
        cancelAnimationFrame(announcement);
        announcement = requestAnimationFrame(() => {
            (type === 'success' ? status : alert).textContent = `${title}. ${message}`;
        });
    }

    function dismissToast() {
        const focusWasInside = toast.contains(document.activeElement);
        toast.hidden = true;
        cancelAnimationFrame(announcement);
        status.textContent = '';
        alert.textContent = '';
        if (focusWasInside) {
            (returnFocus?.closest('[hidden]') ? form.querySelector('[data-step]:not([hidden]) legend') : returnFocus)?.focus();
        }
    }

    toast.querySelector('button').addEventListener('click', dismissToast);
    region.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !toast.hidden) dismissToast();
    });

    function validationMessage(field) {
        const value = field.value.trim();
        if (field.readOnly || !field.willValidate) return '';
        if (field.name === 'participants' && (field.validity.badInput || (value && !/^[1-9][0-9]*$/.test(value)))) {
            return 'Masukkan jumlah peserta minimal 1.';
        }
        if (field.required && !value) return 'Kolom ini wajib diisi.';
        if (field.maxLength > 0 && Array.from(value).length > field.maxLength) {
            return `Maksimal ${field.maxLength} karakter.`;
        }
        if (field.type === 'email' && value) {
            const [local, domain, ...extra] = value.split('@');
            if (extra.length || !/^[a-z0-9.!#$%&'*+/=?^_`{|}~-]+$/i.test(local)
                || !domain?.includes('.') || domain.split('.').some(part => !/^[a-z0-9](?:[a-z0-9-]*[a-z0-9])?$/i.test(part))) {
                return 'Masukkan alamat email yang valid.';
            }
        }
        if (field.type === 'tel' && value) {
            const digits = value.replace(/[^0-9]/g, '').length;
            if (!/^\+?[0-9 ()-]+$/.test(value) || digits < 7 || digits > 15) {
                return 'Masukkan nomor telepon dengan 7–15 digit.';
            }
        }
        return '';
    }

    function updateField(field) {
        const error = document.getElementById(`${field.id}-error`);
        const message = validationMessage(field);
        error.textContent = message;
        error.hidden = !message;
        if (message) {
            field.setAttribute('aria-invalid', 'true');
            field.setAttribute('aria-describedby', error.id);
        } else {
            field.removeAttribute('aria-invalid');
            field.removeAttribute('aria-describedby');
        }
        return Boolean(message);
    }

    function validate(section) {
        return [...section.querySelectorAll('.fc-form-field input, .fc-form-field textarea')].filter(updateField)[0];
    }

    function showInvalid(field) {
        field.focus();
        notify('error', 'Periksa isian', 'Perbaiki kolom yang ditandai untuk melanjutkan.', field);
    }

    form.addEventListener('input', ({ target }) => {
        if (!target.matches('.fc-form-field [aria-invalid="true"]')) return;
        const stillInvalid = updateField(target);
        const section = target.closest('fieldset') ?? form;
        if (!stillInvalid && !section.querySelector('[aria-invalid="true"]') && toast.dataset.type === 'error') dismissToast();
    });

    function send() {
        if (toast.dataset.type === 'error') dismissToast();
        submit.disabled = true;
        submit.textContent = 'Mengirim…';
    }

    const submitLabel = submit.textContent;
    window.addEventListener('pageshow', () => {
        submit.disabled = false;
        submit.textContent = submitLabel;
    });

    function setupRegistration() {
        const steps = [...form.querySelectorAll('[data-step]')];
        const progress = form.querySelector('[data-progress]');
        const label = form.querySelector('[data-progress-label]');
        const bars = [...progress.querySelectorAll('.fc-step-bars span')];
        const back = form.querySelector('[data-back]');
        const next = form.querySelector('[data-next]');
        const review = form.querySelector('[data-review]');
        let current = Number(form.dataset.start) || 0;

        function renderReview() {
            const entries = [];
            steps.slice(0, 2).forEach(step => {
                step.querySelectorAll('input, textarea').forEach(field => {
                    const term = document.createElement('dt');
                    const description = document.createElement('dd');
                    term.textContent = field.labels[0].textContent.replace(/\s*\*\s*$/, '').trim();
                    description.textContent = field.value.trim() || 'Tidak diisi';
                    entries.push(term, description);
                });
            });
            review.replaceChildren(...entries);
        }

        function show(step, moveFocus = false) {
            current = step;
            steps.forEach((panel, index) => {
                panel.hidden = index !== step;
                panel.classList.toggle('fc-step-enter', moveFocus && index === step);
            });
            bars.forEach((bar, index) => bar.classList.toggle('fc-step-current', index <= step));
            label.textContent = `Langkah ${step + 1} dari ${steps.length}. ${steps[step].dataset.step}`;
            back.hidden = step === 0;
            next.hidden = step === steps.length - 1;
            submit.hidden = !next.hidden;
            if (next.hidden) renderReview();
            const legend = steps[step].querySelector('legend');
            legend.tabIndex = -1;
            if (moveFocus) legend.focus();
        }

        function advance() {
            const invalid = validate(steps[current]);
            if (invalid) {
                showInvalid(invalid);
                return;
            }
            dismissToast();
            show(current + 1, true);
        }

        back.addEventListener('click', () => {
            dismissToast();
            show(current - 1, true);
        });
        next.addEventListener('click', advance);
        form.addEventListener('submit', event => {
            if (current < steps.length - 1) {
                event.preventDefault();
                advance();
                return;
            }
            for (let index = 0; index < steps.length - 1; index += 1) {
                const invalid = validate(steps[index]);
                if (invalid) {
                    event.preventDefault();
                    show(index);
                    showInvalid(invalid);
                    return;
                }
            }
            send();
        });

        progress.hidden = false;
        show(current);
    }

    if (form.matches('[data-registration]')) {
        setupRegistration();
    } else {
        form.addEventListener('submit', event => {
            const invalid = validate(form);
            if (invalid) {
                event.preventDefault();
                showInvalid(invalid);
                return;
            }
            send();
        });
    }

    form.noValidate = true;
    if (feedback) {
        const type = feedback.dataset.requestFeedback;
        const invalid = form.querySelector('[aria-invalid="true"]');
        feedback.removeAttribute('role');
        const focusTarget = invalid ?? feedback;
        const title = type === 'success' ? 'Berhasil dikirim' : (invalid ? 'Periksa isian' : 'Pengiriman gagal');
        window.addEventListener('pageshow', () => requestAnimationFrame(() => {
            if (type === 'error' && document.activeElement === document.body) focusTarget.focus();
            notify(type, title, feedback.textContent.trim(), focusTarget);
        }), { once: true });
    }
})();
