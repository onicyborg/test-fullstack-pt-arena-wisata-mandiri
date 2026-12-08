(() => {
    const form = document.querySelector('[data-registration]');
    if (!form) return;

    const steps = [...form.querySelectorAll('[data-step]')];
    const progress = form.querySelector('[data-progress]');
    const label = form.querySelector('[data-progress-label]');
    const bars = [...progress.querySelectorAll('.fc-step-bars span')];
    const back = form.querySelector('[data-back]');
    const next = form.querySelector('[data-next]');
    const submit = form.querySelector('[data-submit]');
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
        steps.forEach((panel, index) => { panel.hidden = index !== step; });
        bars.forEach((bar, index) => bar.classList.toggle('fc-step-current', index <= step));
        label.textContent = `Langkah ${step + 1} dari ${steps.length}. ${steps[step].dataset.step}`;
        back.hidden = step === 0;
        next.hidden = step === steps.length - 1;
        submit.hidden = !next.hidden;
        if (next.hidden) renderReview();
        if (moveFocus) {
            const legend = steps[step].querySelector('legend');
            legend.tabIndex = -1;
            legend.focus();
        }
    }

    function firstInvalid(step) {
        return [...steps[step].querySelectorAll('input, textarea')].find(field => {
            const value = field.value.trim();
            let message = '';

            if (field.required && !value) {
                message = 'Kolom ini wajib diisi.';
            } else if (field.name === 'phone' && value) {
                const count = value.replace(/[^0-9]/g, '').length;
                if (!/^\+?[0-9 ()-]+$/.test(value) || count < 7 || count > 15) {
                    message = 'Masukkan nomor telepon dengan 7–15 digit.';
                }
            } else if (field.name === 'participants' && value && !/^[1-9][0-9]*$/.test(value)) {
                message = 'Masukkan jumlah peserta minimal 1.';
            }

            field.setCustomValidity(message);
            return !field.validity.valid;
        });
    }

    function advance() {
        const invalid = firstInvalid(current);
        if (invalid) {
            invalid.reportValidity();
            return;
        }
        show(current + 1, true);
    }

    back.addEventListener('click', () => show(current - 1, true));
    next.addEventListener('click', advance);
    form.addEventListener('submit', event => {
        if (current < steps.length - 1) {
            event.preventDefault();
            advance();
            return;
        }
        for (let index = 0; index < steps.length - 1; index += 1) {
            const invalid = firstInvalid(index);
            if (invalid) {
                event.preventDefault();
                show(index);
                invalid.reportValidity();
                return;
            }
        }
    });

    form.noValidate = true;
    progress.hidden = false;
    show(current);
    const invalid = steps[current].querySelector('[aria-invalid="true"]');
    if (invalid) {
        invalid.focus();
    } else if (current > 0) {
        document.querySelector('#fc-form-error')?.focus();
    }
})();
