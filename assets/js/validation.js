(() => {
    'use strict';

    const allowedCities = new Set(['', 'yaounde', 'douala', 'sangmelima', 'bafoussam']);
    const allowedTypes = new Set(['', 'maison', 'villa', 'appartement', 'studio']);
    const allowedBudgets = new Set(['', '15000', '20000', '25000', '30000', '40000', '50000', 'plus']);
    const allowedSorts = new Set(['pertinence', 'prix_asc', 'prix_desc']);

    function feedbackFor(field) {
        let feedback = field.parentElement.querySelector('.field-feedback');
        if (!feedback) {
            feedback = document.createElement('span');
            feedback.className = 'field-feedback';
            feedback.setAttribute('aria-live', 'polite');
            field.insertAdjacentElement('afterend', feedback);
        }
        return feedback;
    }

    function setError(field, message) {
        const feedback = feedbackFor(field);
        feedback.textContent = message;
        field.setAttribute('aria-invalid', message ? 'true' : 'false');
        return !message;
    }

    function validateForm(form) {
        const kind = form.dataset.validate;
        let valid = true;

        if (kind === 'newsletter') {
            const email = form.elements.email;
            email.value = email.value.trim();
            valid = setError(email, email.value === ''
                ? 'Saisissez votre adresse e-mail.'
                : (!email.validity.valid ? 'Saisissez une adresse e-mail valide.' : '')) && valid;
        }

        if (kind === 'recherche') {
            const city = form.elements.ville;
            const type = form.elements.type;
            const budget = form.elements.budget;
            valid = setError(city, allowedCities.has(city.value) ? '' : 'Choisissez une ville proposée.') && valid;
            valid = setError(type, allowedTypes.has(type.value) ? '' : 'Choisissez un type de bien proposé.') && valid;
            valid = setError(budget, allowedBudgets.has(budget.value) ? '' : 'Choisissez un budget proposé.') && valid;
        }

        if (kind === 'filtres') {
            const city = form.elements.ville;
            const price = form.elements.prix_max;
            const checkedTypes = [...form.querySelectorAll('input[name="type[]"]:checked')];
            valid = setError(city, allowedCities.has(city.value) ? '' : 'Choisissez une ville proposée.') && valid;
            valid = setError(price, price.validity.valid ? '' : 'Le prix doit être compris entre 0 et 1 000 000 FCFA.') && valid;
            checkedTypes.forEach((field) => {
                valid = setError(field, allowedTypes.has(field.value) ? '' : 'Catégorie invalide.') && valid;
            });
        }

        if (kind === 'tri') {
            const sort = form.elements.tri;
            valid = setError(sort, allowedSorts.has(sort.value) ? '' : 'Choisissez un mode de tri proposé.') && valid;
        }

        if (!valid) {
            const firstInvalid = form.querySelector('[aria-invalid="true"]');
            firstInvalid?.focus();
        }
        return valid;
    }

    document.querySelectorAll('form[data-validate]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!validateForm(form)) event.preventDefault();
        });

        form.addEventListener('input', (event) => {
            if (event.target.matches('input, select')) setError(event.target, '');
        });
        form.addEventListener('change', (event) => {
            if (event.target.matches('input, select')) setError(event.target, '');
        });
    });

    const formulaireInscription = document.querySelector('form[data-validation="inscription"]');

    if (formulaireInscription) {
        const motDePasse = formulaireInscription.elements.mot_de_passe;
        const confirmationMotDePasse = formulaireInscription.elements.confirmation_mot_de_passe;
        const messageConfirmation = document.getElementById('erreur_confirmation');

        const verifierConfirmation = () => {
            const nonCorrespondants = confirmationMotDePasse.value !== ''
                && motDePasse.value !== confirmationMotDePasse.value;

            confirmationMotDePasse.setCustomValidity(
                nonCorrespondants ? 'Les mots de passe ne correspondent pas.' : ''
            );
            confirmationMotDePasse.setAttribute('aria-invalid', nonCorrespondants ? 'true' : 'false');
            messageConfirmation.textContent = nonCorrespondants
                ? 'Les mots de passe ne correspondent pas.'
                : '';
        };

        motDePasse.addEventListener('input', verifierConfirmation);
        confirmationMotDePasse.addEventListener('input', verifierConfirmation);

        formulaireInscription.addEventListener('submit', (event) => {
            verifierConfirmation();

            if (!formulaireInscription.checkValidity()) {
                event.preventDefault();
                formulaireInscription.reportValidity();
            }
        });
    }
})();
