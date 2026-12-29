<?php

declare(strict_types=1);

return [
    'someone' => 'Quelqu\'un',
    'busy' => 'Une autre personne enregistre cette fiche. Réessayez dans un instant.',
    'foreign_upload' => 'Une image attend encore d\'être enregistrée par la personne qui l\'a téléversée. Demandez-lui de l\'enregistrer d\'abord.',

    'modes' => [
        'browsing' => 'Consultation',
        'creating' => 'Création',
        'viewing' => 'Visualisation',
        'editing' => 'Modification',
    ],

    'values' => [
        'empty' => '(vide)',
        'yes' => 'Oui',
        'no' => 'Non',
    ],

    'column' => [
        'label' => 'Personnes sur la fiche',
        'empty' => 'Personne d\'autre ici',
    ],

    'pull' => [
        'title' => 'Formulaire mis à jour',
        'taken' => 'Mis à jour : :fields',
        'conflicts' => 'Vous choisirez une version en enregistrant : :fields',
    ],

    'conflict' => [
        'heading' => 'Résoudre les modifications avec :name',
        'description' => '{1} Vous et :name avez modifié ce champ.|[2,*] Vous et :name avez modifié ces champs.',
        'modal' => ':name a enregistré des valeurs différentes. Enregistrez à nouveau pour garder les vôtres, ou annulez pour garder les siennes.',
        'mine' => 'Garder les miennes',
        'theirs' => 'Utiliser la version de :name',
        'submit' => 'Enregistrer mes choix',
        'stale' => 'La fiche a encore changé. Fermez cette fenêtre et enregistrez à nouveau.',
    ],

    'discard' => [
        'heading' => 'Abandonner le brouillon partagé ?',
        'description' => 'Les modifications non enregistrées de tout le monde dans les champs que vous pouvez modifier reviendront à la dernière version enregistrée.',
        'action' => 'Abandonner le brouillon',
    ],

    'comments' => [
        'none' => 'Pas encore de commentaires.',
        'placeholder' => 'Écrivez un commentaire. Tapez @ pour mentionner quelqu\'un.',
        'on' => 'Sur',
        'whole_record' => 'Toute la fiche',
        'post' => 'Commenter',
        'resolve' => 'Résoudre',
        'reopen' => 'Rouvrir',
        'resolved' => 'Résolu par :name',
        'resolved_heading' => 'Résolus (:count)',
        'mentioned' => ':name vous a mentionné sur :record',
        'view' => 'Voir',
    ],

    'panel' => [
        'label' => 'Commentaires et historique',
        'heading' => 'Commentaires et historique',
        'close' => 'Fermer',
        'comments' => 'Commentaires',
        'history' => 'Historique',
        'no_history' => 'Rien n\'a encore changé.',
        'restore' => 'Restaurer le brouillon de :time',
        'restore_confirm' => 'Restaurer le brouillon partagé tel qu\'il était à :time, pour tout le monde ? Le brouillon actuel est conservé dans l\'historique.',
        'restored' => 'Brouillon restauré pour tout le monde',
        'reasons' => [
            'edit' => 'Modifié par :name',
            'save' => 'Enregistré par :name',
            'before' => 'Avant la restauration par :name',
            'restore' => 'Restauré par :name',
            'discard' => 'Avant l\'abandon du brouillon',
        ],
    ],

    'debug' => [
        'label' => 'Inspecteur de collaboration',
        'heading' => 'Inspecteur de collaboration',
        'description' => 'Ce que cet onglet synchronise. Le contenu des champs n\'est jamais affiché.',
        'close' => 'Fermer',
    ],

    // Sent to the browser.
    'client' => [
        'connecting' => 'Connexion…',
        'synced' => 'Toutes les modifications partagées',
        'syncing' => 'Partage…',
        'unsaved' => 'Brouillon non enregistré',
        'offline' => 'Hors ligne — nouvelle tentative',
        'stopped' => 'Édition en direct arrêtée — les modifications seront fusionnées à l\'enregistrement',
        'denied' => 'Vous n\'avez plus accès',
        'deleted' => 'Cette fiche a été supprimée',
        'busy_field' => ':name modifie ce champ. Les modifications seront fusionnées à l\'enregistrement.',
        'locked_field' => ':name modifie ce champ',
        'deleted_by' => ':name a supprimé cette fiche',
        'copy' => 'Copier mon texte',
        'copied' => 'Copié',
        'restore' => 'Restaurer',
        'saved' => ':name a enregistré',
        'not_recovered' => 'Certaines modifications non envoyées avant le rechargement n\'ont pas pu être récupérées',
        'pull' => 'Obtenir les modifications',
        'discard' => 'Abandonner le brouillon partagé',
        'people' => 'Personnes ici',
        'alone' => 'Personne d\'autre ici',
        'you' => 'Vous, un autre onglet',
        'idle' => 'Absent',
        'in_field' => 'Dans :field',
        'more' => ':count de plus',
        'jump' => 'Aller à :name',
        'follow' => 'Suivre',
        'follow_title' => 'Continuer à aller vers le champ où se trouve :name',
        'following' => 'Suivi de :name',
        'stop_following' => 'Arrêter de suivre',
    ],
];
