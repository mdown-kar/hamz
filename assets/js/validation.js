// Validation côté client du formulaire d'inscription.
(function () {
    'use strict';

    var form = document.getElementById('enfantForm');
    if (!form) return;

    var MAX_IMAGE = 2 * 1024 * 1024;  // 2 Mo
    var MAX_PDF = 5 * 1024 * 1024;    // 5 Mo
    var TEL_REGEX = /^[0-9+\s().-]{6,20}$/;

    function setError(el, message) {
        el.classList.add('invalid');
        errors.push(message);
    }

    var errors = [];

    form.addEventListener('submit', function (event) {
        errors = [];

        // Réinitialiser les états.
        form.querySelectorAll('.invalid').forEach(function (el) {
            el.classList.remove('invalid');
        });

        // Champs obligatoires.
        [
            ['code_enfant', 'Le code enfant est obligatoire.'],
            ['nom', 'Le nom est obligatoire.'],
            ['prenom', 'Le prénom est obligatoire.'],
            ['date_naissance', 'La date de naissance est obligatoire.'],
            ['sexe', 'Le sexe est obligatoire.']
        ].forEach(function (pair) {
            var el = form.elements[pair[0]];
            if (el && el.value.trim() === '') {
                setError(el, pair[1]);
            }
        });

        // Téléphone.
        var tel = form.elements['telephone'];
        if (tel && tel.value.trim() !== '' && !TEL_REGEX.test(tel.value.trim())) {
            setError(tel, 'Le numéro de téléphone est invalide.');
        }

        // Moyenne générale.
        var moyenne = form.elements['moyenne_generale'];
        if (moyenne && moyenne.value.trim() !== '') {
            var v = parseFloat(moyenne.value);
            if (isNaN(v) || v < 0 || v > 20) {
                setError(moyenne, 'La moyenne doit être comprise entre 0 et 20.');
            }
        }

        // Photo.
        var photo = form.elements['photo'];
        if (photo && photo.files.length > 0) {
            var img = photo.files[0];
            if (!/\.(jpe?g|png)$/i.test(img.name)) {
                setError(photo, 'La photo doit être au format JPG ou PNG.');
            } else if (img.size > MAX_IMAGE) {
                setError(photo, 'La photo dépasse 2 Mo.');
            }
        }

        // PDF.
        ['fichier_pdf_1', 'fichier_pdf_2'].forEach(function (name) {
            var input = form.elements[name];
            if (input && input.files.length > 0) {
                var f = input.files[0];
                if (!/\.pdf$/i.test(f.name)) {
                    setError(input, 'Le fichier ' + name + ' doit être un PDF.');
                } else if (f.size > MAX_PDF) {
                    setError(input, 'Le fichier ' + name + ' dépasse 5 Mo.');
                }
            }
        });

        if (errors.length > 0) {
            event.preventDefault();
            alert('Veuillez corriger les erreurs suivantes :\n\n- ' + errors.join('\n- '));
        }
    });
})();
