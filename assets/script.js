function validerObjet() {
    const champs = ['titre', 'type_objet', 'lieu', 'date_objet', 'contact'];

    for (const id of champs) {
        const champ = document.getElementById(id);
        if (champ && champ.value.trim() === '') {
            alert('Veuillez remplir tous les champs obligatoires.');
            champ.focus();
            return false;
        }
    }

    return true;
}

function validerReclamation() {
    const champs = ['objet_id', 'nom_etudiant', 'email', 'message'];

    for (const id of champs) {
        const champ = document.getElementById(id);
        if (champ && champ.value.trim() === '') {
            alert('Veuillez remplir tous les champs obligatoires.');
            champ.focus();
            return false;
        }
    }

    const email = document.getElementById('email');
    if (email && !email.value.includes('@')) {
        alert('Veuillez saisir une adresse email valide.');
        email.focus();
        return false;
    }

    return true;
}

function confirmerSuppression() {
    return confirm('Voulez-vous vraiment supprimer cet element ?');
}

function rechercherTableau() {
    const recherche = document.getElementById('recherche');
    const lignes = document.querySelectorAll('tbody tr');

    if (!recherche) {
        return;
    }

    const texteRecherche = recherche.value.toLowerCase();

    lignes.forEach(function (ligne) {
        const texteLigne = ligne.textContent.toLowerCase();
        ligne.style.display = texteLigne.includes(texteRecherche) ? '' : 'none';
    });
}

function preparerStatuts() {
    const statuts = document.querySelectorAll('.statut');

    statuts.forEach(function (statut) {
        const texte = statut.textContent.trim().toLowerCase();
        statut.classList.remove('statut-perdu', 'statut-trouve', 'statut-recupere');

        if (texte === 'perdu') {
            statut.classList.add('statut-perdu');
        } else if (texte === 'trouve' || texte === 'trouvé') {
            statut.classList.add('statut-trouve');
        } else if (texte === 'recupere' || texte === 'récupéré') {
            statut.classList.add('statut-recupere');
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {
    const recherche = document.getElementById('recherche');

    if (recherche) {
        recherche.addEventListener('keyup', rechercherTableau);
    }

    preparerStatuts();
});
