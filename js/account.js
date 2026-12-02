// Progressive enhancement: forms still submit and validate without JavaScript.
const form = document.querySelector('.account-form');
if (form) {
    const inputs = [...form.querySelectorAll('input')];
    const registration = !!form.elements.confirm_password;
    const touched = new Set();
    const summary = document.createElement('div');
    summary.className = 'account-error';
    summary.hidden = true;
    summary.tabIndex = -1;
    summary.setAttribute('role', 'alert');
    form.prepend(summary);

    function label(input) {
        return input.labels[0].textContent.replace('(optional)', '').trim();
    }

    function message(input) {
        if (input.required && !input.value.trim()) return `Enter your ${label(input).toLowerCase()}.`;
        if (registration && input.name === 'password' && new TextEncoder().encode(input.value).length !== 6) return 'Use exactly 6 characters for your password.';
        if (input.name === 'confirm_password' && input.value !== form.elements.password.value) return 'Your passwords don’t match. Enter the same password again.';
        if (input.name === 'mobile' && !/^[0-9]{10}$/.test(input.value)) return 'Enter 10 digits, without spaces or a + sign.';
        return '';
    }

    function validate(input) {
        const error = message(input);
        const hint = document.getElementById(`${input.id}-error`);
        hint.textContent = error;
        hint.hidden = !error;
        input.setAttribute('aria-invalid', error ? 'true' : 'false');
        return error;
    }

    inputs.forEach(input => {
        const error = document.createElement('p');
        error.id = `${input.id}-error`;
        error.className = 'field-error';
        error.hidden = true;
        input.closest('.filter-field').append(error);
        input.setAttribute('aria-describedby', [input.getAttribute('aria-describedby'), error.id].filter(Boolean).join(' '));
        input.addEventListener('blur', () => { touched.add(input); validate(input); });
        input.addEventListener('input', () => {
            // Replace the submission summary with current inline guidance while editing.
            summary.hidden = true;
            if (touched.has(input)) validate(input);
            if (input.name === 'password' && registration && touched.has(form.elements.confirm_password)) validate(form.elements.confirm_password);
        });
        if (input.type !== 'password') return;

        const wrapper = document.createElement('div');
        wrapper.className = 'password-control';
        input.before(wrapper);
        wrapper.append(input);
        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.textContent = 'Show';
        toggle.className = 'password-toggle';
        toggle.setAttribute('aria-controls', input.id);
        toggle.setAttribute('aria-label', `Show ${label(input).toLowerCase()}`);
        toggle.setAttribute('aria-pressed', 'false');
        toggle.addEventListener('click', () => {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            toggle.textContent = show ? 'Hide' : 'Show';
            toggle.setAttribute('aria-pressed', String(show));
            toggle.setAttribute('aria-label', `${show ? 'Hide' : 'Show'} ${label(input).toLowerCase()}`);
        });
        wrapper.append(toggle);
        const caps = document.createElement('p');
        caps.className = 'field-hint';
        caps.setAttribute('aria-live', 'polite');
        caps.id = `${input.id}-caps`;
        input.closest('.filter-field').append(caps);
        input.setAttribute('aria-describedby', `${input.getAttribute('aria-describedby')} ${caps.id}`);
        const capsCheck = event => { caps.textContent = event.getModifierState('CapsLock') ? 'Caps Lock is on.' : ''; };
        input.addEventListener('keydown', capsCheck);
        input.addEventListener('keyup', capsCheck);
        input.addEventListener('blur', () => { caps.textContent = ''; });
    });

    form.noValidate = true;
    form.addEventListener('submit', event => {
        const invalid = inputs.filter(input => { touched.add(input); return validate(input); });
        if (!invalid.length) return;
        event.preventDefault();
        summary.replaceChildren();
        const heading = document.createElement('p');
        heading.textContent = 'Please check the following fields:';
        summary.append(heading);
        const list = document.createElement('ul');
        invalid.forEach(input => {
            const item = document.createElement('li');
            const link = document.createElement('a');
            link.href = `#${input.id}`;
            link.textContent = `${label(input)}: ${message(input)}`;
            link.addEventListener('click', event => { event.preventDefault(); input.focus(); });
            item.append(link);
            list.append(item);
        });
        summary.append(list);
        summary.hidden = false;
        summary.focus();
    });
    document.querySelector('[data-server-error]')?.focus();
}
