
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Récits Utilisateur et Conditions d'Acceptation</title>
</head>
<body>

    <h1>Récits Utilisateur &amp; Conditions d'Acceptation</h1>

    <article>
        <h2>1. Consultation de la liste des tournois</h2>
        <p><strong>Récit utilisateur :</strong> En tant qu'utilisateur, je veux consulter la liste des tournois à venir pour mon jeu préféré afin de planifier ma participation ou de les suivre.</p>
        <h3>Conditions d'acceptation :</h3>
        <ul>
            <li>La liste affiche le nom, la date, le jeu associé et le statut des tournois à venir.</li>
            <li>Un filtre permet de trier ou d'afficher uniquement les tournois du jeu sélectionné.</li>
            <li>L'accès à cette liste ne nécessite pas d'être connecté.</li>
        </ul>
    </article>

    <article>
        <h2>2. Création d'une équipe e-sport</h2>
        <p><strong>Récit utilisateur :</strong> En tant que joueur connecté, je veux créer mon équipe de e-sport afin d'inscrire mon groupe à des compétitions.</p>
        <h3>Conditions d'acceptation :</h3>
        <ul>
            <li>L'utilisateur doit être authentifié pour accéder au formulaire de création.</li>
            <li>Le système demande au minimum un nom d'équipe et un logo (optionnel).</li>
            <li>L'utilisateur qui crée l'équipe devient automatiquement le capitaine/propriétaire de celle-ci.</li>
        </ul>
    </article>

    <article>
        <h2>3. Adhésion d'un coach à une équipe</h2>
        <p><strong>Récit utilisateur :</strong> En tant que coach, je veux rejoindre une équipe existante sous le rôle de "Coach" afin d'encadrer les joueurs.</p>
        <h3>Conditions d'acceptation :</h3>
        <ul>
            <li>Le coach peut envoyer une demande d'adhésion à une équipe ou accepter une invitation envoyée par le capitaine.</li>
            <li>Une fois validé, le profil du coach est affiché dans la section "Staff / Staff technique" sur la page de l'équipe.</li>
            <li>Le rôle "Coach" est explicitement attribué dans le système.</li>
        </ul>
    </article>

    <article>
        <h2>4. Consultation du détail des équipes d'un tournoi</h2>
        <p><strong>Récit utilisateur :</strong> En tant qu'utilisateur, je veux consulter la fiche détaillée des équipes inscrites à un tournoi afin de connaître leurs membres et statistiques.</p>
        <h3>Conditions d'acceptation :</h3>
        <ul>
            <li>Depuis la page d'un tournoi, l'utilisateur peut cliquer sur une équipe pour voir sa composition (joueurs, coach).</li>
            <li>Les informations publiques de l'équipe et de ses membres sont lisibles sans restriction d'accès.</li>
        </ul>
    </article>

    <article>
        <h2>5. Modération des commentaires d'une équipe</h2>
        <p><strong>Récit utilisateur :</strong> En tant que modérateur connecté, je veux supprimer les commentaires inappropriés sur la page d'une équipe afin de maintenir un espace d'échange respectueux.</p>
        <h3>Conditions d'acceptation :</h3>
        <ul>
            <li>Seuls les utilisateurs ayant le rôle "Modérateur" ou "Admin" voient l'option "Supprimer" sur les commentaires.</li>
            <li>La suppression d'un commentaire le retire immédiatement de l'affichage public.</li>
            <li>Une trace ou un log de la suppression est enregistré côté administration.</li>
        </ul>
    </article>

    <article>
        <h2>6. Bannissement ou suppression d'un utilisateur abusif</h2>
        <p><strong>Récit utilisateur :</strong> En tant qu'administrateur, je veux supprimer ou bannir un utilisateur ayant publié des messages inappropriés afin de protéger la communauté.</p>
        <h3>Conditions d'acceptation :</h3>
        <ul>
            <li>Seul un compte ayant le rôle "Admin" peut exécuter l'action de bannissement/suppression.</li>
            <li>Le bannissement empêche l'utilisateur de se connecter ou de publier de nouveaux contenus.</li>
            <li>Un message de confirmation s'affiche avant de valider le bannissement ou la suppression du compte.</li>
        </ul>
    </article>

    <article>
        <h2>7. Suivi du déroulement d'un tournoi</h2>
        <p><strong>Récit utilisateur :</strong> En tant qu'utilisateur, je veux consulter la progression et l'arbre de compétition d'un tournoi afin de suivre l'avancement des matchs en direct.</p>
        <h3>Conditions d'acceptation :</h3>
        <ul>
            <li>La page du tournoi affiche le format (ex. arbre à élimination directe, poules) et les scores actualisés.</li>
            <li>Le statut du tournoi (En cours, Terminé, À venir) et le calendrier des matchs sont clairement visibles.</li>
        </ul>
    </article>

    <article>
        <h2>8. Consultation de l'espace commentaire d'une équipe</h2>
        <p><strong>Récit utilisateur :</strong> En tant qu'utilisateur, je veux accéder à la page de mon équipe pour lire et suivre les commentaires laissés par les membres ou les fans.</p>
        <h3>Conditions d'acceptation :</h3>
        <ul>
            <li>La section des commentaires est accessible directement depuis la page de profil de l'équipe.</li>
            <li>Les commentaires s'affichent par ordre chronologique (du plus récent au plus ancien ou inversement).</li>
        </ul>
    </article>

    <article>
        <h2>9. Modification des informations personnelles</h2>
        <p><strong>Récit utilisateur :</strong> En tant qu'utilisateur connecté, je veux modifier mes informations personnelles (ex. adresse e-mail) afin de maintenir mon compte à jour.</p>
        <h3>Conditions d'acceptation :</h3>
        <ul>
            <li>Un formulaire dans le profil permet de modifier l'adresse e-mail et d'autres données personnelles.</li>
            <li>La modification de l'e-mail nécessite une confirmation (mot de passe actuel ou envoi d'un e-mail de vérification).</li>
            <li>La saisie d'un format d'adresse e-mail invalide déclenche une erreur.</li>
        </ul>
    </article>

    <article>
        <h2>10. Gestion et configuration d'un tournoi hébergé</h2>
        <p><strong>Récit utilisateur :</strong> En tant qu'organisateur (hôte) d'un tournoi, je veux modifier les paramètres du tournoi (équipes inscrites, format, statut) afin de gérer le bon déroulement de l'événement.</p>
        <h3>Conditions d'acceptation :</h3>
        <ul>
            <li>Seul l'hôte (ou un Admin) a accès au panneau de configuration du tournoi concerné.</li>
            <li>L'hôte peut valider/refuser des équipes, modifier le format (ex. élimination directe, rondes) et changer le statut (ex. Inscriptions ouvertes, En cours, Terminé).</li>
            <li>Les modifications apportées sont mises à jour en temps réel sur la page publique du tournoi.</li>
        </ul>
    </article>

</body>
</html>