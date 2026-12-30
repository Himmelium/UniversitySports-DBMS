(() => {
    const touched = new WeakSet();
    const timers = new WeakMap();
    const requests = new WeakMap();

    function errorNode(field) {
        const host = field.closest('label') || field.parentElement;
        let node = host.querySelector(':scope > .field-error');
        if (!node) {
            node = document.createElement('small');
            node.className = 'field-error';
            node.setAttribute('aria-live', 'polite');
            host.appendChild(node);
        }
        return node;
    }

    function setError(field, message) {
        const node = errorNode(field);
        field.setAttribute('aria-invalid', message ? 'true' : 'false');
        node.textContent = message;
        node.hidden = !message;
        return !message;
    }

    function localMessage(field) {
        const value = field.value.trim();
        if (!value) return field.required ? 'This field is required.' : '';
        if (field.dataset.validate === 'student-id' && !/^\d{5}$/.test(value)) return 'Enter a five-digit student ID.';
        if (field.dataset.validate === 'bracu-email') {
            if (!field.validity.valid || !/^[^\s@]+@g\.bracu\.ac\.bd$/i.test(value)) return 'Use an email ending in @g.bracu.ac.bd.';
        }
        if (field.dataset.validate === 'age-16') {
            if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) return 'Enter a valid date of birth.';
            const [year, month, day] = value.split('-').map(Number);
            const dob = new Date(year, month - 1, day);
            if (dob.getFullYear() !== year || dob.getMonth() !== month - 1 || dob.getDate() !== day) return 'Enter a valid date of birth.';
            const today = new Date();
            let age = today.getFullYear() - year;
            if (today.getMonth() + 1 < month || (today.getMonth() + 1 === month && today.getDate() < day)) age--;
            if (age < 16) return 'You must be at least 16 years old.';
        }
        if (field.validity.valueMissing) return 'This field is required.';
        if (field.validity.typeMismatch) return field.type === 'email' ? 'Enter a valid email address.' : 'Enter a valid value.';
        if (field.validity.patternMismatch) return field.title || 'Use the requested format.';
        if (field.validity.rangeUnderflow) return `Enter a value of at least ${field.min}.`;
        if (field.validity.rangeOverflow) return `Enter a value no greater than ${field.max}.`;
        if (field.validity.tooShort) return `Enter at least ${field.minLength} characters.`;
        if (field.validity.tooLong) return `Use at most ${field.maxLength} characters.`;
        if (field.validity.badInput) return 'Enter a valid value.';
        if (field.validity.stepMismatch) return 'Enter a value using the required step.';
        return '';
    }

    async function checkUnique(field) {
        const kind = field.dataset.uniqueCheck;
        if (!kind || localMessage(field)) return;
        const value = field.value.trim();
        const seq = (requests.get(field) || 0) + 1;
        requests.set(field, seq);
        try {
            const response = await fetch(`check_unique.php?kind=${encodeURIComponent(kind)}&value=${encodeURIComponent(value)}`, {headers: {'Accept': 'application/json'}});
            const result = await response.json();
            if (requests.get(field) !== seq || field.value.trim() !== value || !touched.has(field)) return;
            if (!result.available) setError(field, result.message || 'This value is already in use.');
            else setError(field, '');
        } catch (_) {
            // Local format checks remain active if the availability request is unavailable.
        }
    }

    function validateField(field, runUnique = false) {
        if (!field.name || ['hidden', 'submit', 'button', 'reset'].includes(field.type)) return true;
        const valid = setError(field, localMessage(field));
        if (valid && runUnique) {
            clearTimeout(timers.get(field));
            timers.set(field, setTimeout(() => checkUnique(field), 250));
        }
        return valid;
    }

    function pairedFields(form) {
        const group = form.querySelector('[data-required-group]');
        if (group) {
            const checked = group.querySelectorAll('input[type=checkbox]:checked').length;
            const message = checked ? '' : 'Choose at least one option.';
            group.setAttribute('aria-invalid', checked ? 'false' : 'true');
            let error = group.querySelector(':scope > .field-error');
            if (!error) { error = document.createElement('small'); error.className = 'field-error'; error.setAttribute('aria-live', 'polite'); group.appendChild(error); }
            error.textContent = message; error.hidden = !message;
        }
        if (form.dataset.validateSportRange) {
            const minimum = form.elements.minimum_players;
            const maximum = form.elements.maximum_players;
            if (minimum && maximum && minimum.value && maximum.value) {
                if (Number(minimum.value) > Number(maximum.value)) setError(maximum, 'Maximum players must be at least the minimum players.');
                else if (maximum.dataset.pairError === '1') { delete maximum.dataset.pairError; setError(maximum, ''); }
            }
        }
        if (form.dataset.validateMatch) {
            const tournament = form.elements.tournament_id;
            const home = form.elements.home_team_id;
            const away = form.elements.away_team_id;
            const scheduled = form.elements.scheduled_at;
            const hint = form.querySelector('#tournament-date-hint');
            if (tournament && scheduled && hint) {
                const option = tournament.selectedOptions[0];
                const start = option?.dataset.start;
                const end = option?.dataset.end;
                if (start && end) {
                    hint.textContent = `Tournament dates: ${start} to ${end}`;
                    scheduled.min = start + 'T00:00';
                    scheduled.max = end + 'T23:59';
                } else {
                    hint.textContent = 'No tournament selected.';
                    scheduled.removeAttribute('min');
                    scheduled.removeAttribute('max');
                }
                if (scheduled.value) validateField(scheduled);
            }
            if (tournament && home && away) {
                [home, away].forEach(select => {
                    const previous = select.value;
                    let first = '';
                    Array.from(select.options).forEach(option => {
                        const available = option.dataset.tournament === tournament.value;
                        option.hidden = !available;
                        option.disabled = !available;
                        if (available && !first) first = option.value;
                    });
                    if (!Array.from(select.options).some(option => option.value === previous && !option.disabled)) select.value = first;
                });
            }
            if (home && away && home.value && away.value && home.value === away.value) {
                setError(away, 'Choose two different teams.');
            } else if (away && away.dataset.sameTeamError === '1') {
                delete away.dataset.sameTeamError;
                setError(away, '');
            }
        }
    }

    function nextDay(value) {
        const date = new Date(value + 'T00:00:00Z');
        date.setUTCDate(date.getUTCDate() + 1);
        return date.toISOString().slice(0, 10);
    }

    function tournamentDates(form) {
        const sport = form.elements.sport_id;
        const deadline = form.elements.registration_deadline;
        const start = form.elements.start_date;
        const end = form.elements.end_date;
        if (!sport || !deadline || !start || !end) return;

        // The minimum deadline is supplied by the server using the university date.
        const earliestDeadline = deadline.min;
        const validDeadline = deadline.value && deadline.value >= earliestDeadline;
        const earliestEvent = validDeadline ? nextDay(deadline.value) : nextDay(earliestDeadline);
        start.min = earliestEvent;
        end.min = start.value && start.value > earliestEvent ? start.value : earliestEvent;

        [deadline, start, end].forEach(field => {
            if (touched.has(field) || field.value) validateField(field);
        });
        if (deadline.value && deadline.value < earliestDeadline) {
            setError(deadline, 'Registration deadline must be after today.');
        }
        if (start.value && deadline.value && start.value <= deadline.value) {
            setError(start, 'Start date must be after the registration deadline.');
        }
        if (end.value && deadline.value && end.value <= deadline.value) {
            setError(end, 'End date must be after the registration deadline.');
        } else if (end.value && start.value && end.value < start.value) {
            setError(end, 'End date must be on or after the start date.');
        }

        clearTimeout(form.__dateCheckTimer);
        const request = (form.__dateCheckRequest || 0) + 1;
        form.__dateCheckRequest = request;
        delete start.dataset.serverDateClash;
        if (!validDeadline || !sport.value || !start.value || !end.value ||
            localMessage(start) || localMessage(end) || start.value <= deadline.value ||
            end.value <= deadline.value || end.value < start.value) return;
        form.__dateCheckTimer = setTimeout(async () => {
            try {
                const query = new URLSearchParams({sport_id: sport.value, start_date: start.value, end_date: end.value});
                const response = await fetch(`check_tournament_dates.php?${query}`, {headers: {'Accept': 'application/json'}});
                const data = await response.json();
                if (form.__dateCheckRequest !== request) return;
                if (data.clash) {
                    start.dataset.serverDateClash = '1';
                    setError(start, 'These dates overlap another tournament for this sport.');
                }
            } catch (_) {
                // The server checks for overlapping dates again on submission.
            }
        }, 250);
    }

    document.querySelectorAll('form').forEach(form => {
        form.noValidate = true;
        form.querySelectorAll('input, select, textarea').forEach(field => {
            if (!field.name || field.type === 'hidden') return;
            const markAndCheck = () => {
                touched.add(field);
                validateField(field, true);
                pairedFields(form);
                if (form.dataset.validateTournament) tournamentDates(form);
            };
            field.addEventListener('input', markAndCheck);
            field.addEventListener('change', markAndCheck);
            field.addEventListener('blur', markAndCheck);
        });
        form.querySelectorAll('[data-required-group] input[type=checkbox]').forEach(box => box.addEventListener('change', () => pairedFields(form)));
        pairedFields(form);
        form.addEventListener('submit', event => {
            let valid = true;
            form.querySelectorAll('input, select, textarea').forEach(field => {
                if (!field.name || field.type === 'hidden') return;
                touched.add(field);
                if (!validateField(field, true)) valid = false;
            });
            pairedFields(form);
            if (form.dataset.validateTournament) {
                tournamentDates(form);
                if (form.querySelector('[aria-invalid="true"]')) valid = false;
            }
            if (form.querySelector('[aria-invalid="true"]')) valid = false;
            if (!valid) {
                event.preventDefault();
                const first = form.querySelector('[aria-invalid="true"]');
                if (first) {
                    if (first.matches('[data-required-group]')) first.querySelector('input')?.focus();
                    else first.focus();
                }
            }
        });
    });
})();
