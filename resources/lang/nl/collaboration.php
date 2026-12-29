<?php

declare(strict_types=1);

return [
    'someone' => 'Iemand',
    'busy' => 'Iemand anders slaat dit record nu op. Probeer het zo weer.',
    'foreign_upload' => 'Een afbeelding wacht nog tot degene die hem heeft geüpload hem opslaat. Vraag die persoon om eerst op te slaan.',

    'modes' => [
        'browsing' => 'Bladeren',
        'creating' => 'Aanmaken',
        'viewing' => 'Bekijken',
        'editing' => 'Bewerken',
    ],

    'values' => [
        'empty' => '(leeg)',
        'yes' => 'Ja',
        'no' => 'Nee',
    ],

    'column' => [
        'label' => 'Mensen op dit record',
        'empty' => 'Er is verder niemand hier',
    ],

    'pull' => [
        'title' => 'Formulier bijgewerkt',
        'taken' => 'Bijgewerkt: :fields',
        'conflicts' => 'Je kiest een versie bij het opslaan: :fields',
    ],

    'conflict' => [
        'heading' => 'Wijzigingen oplossen met :name',
        'description' => '{1} Jij en :name hebben dit veld allebei gewijzigd.|[2,*] Jij en :name hebben deze velden allebei gewijzigd.',
        'modal' => ':name heeft andere waarden opgeslagen. Sla opnieuw op om die van jou te behouden, of annuleer om die van hen te behouden.',
        'mine' => 'De mijne behouden',
        'theirs' => 'Versie van :name gebruiken',
        'submit' => 'Mijn keuzes opslaan',
        'stale' => 'Het record is opnieuw gewijzigd. Sluit dit venster en sla opnieuw op.',
    ],

    'discard' => [
        'heading' => 'Gedeelde concept verwijderen?',
        'description' => 'Niet-opgeslagen wijzigingen van iedereen in de velden die jij kunt bewerken, gaan terug naar de laatst opgeslagen versie.',
        'action' => 'Concept verwijderen',
    ],

    'comments' => [
        'none' => 'Nog geen reacties.',
        'placeholder' => 'Schrijf een reactie. Typ @ om iemand te vermelden.',
        'on' => 'Bij',
        'whole_record' => 'Het hele record',
        'post' => 'Reageren',
        'resolve' => 'Oplossen',
        'reopen' => 'Heropenen',
        'resolved' => 'Opgelost door :name',
        'resolved_heading' => 'Opgelost (:count)',
        'mentioned' => ':name heeft je vermeld bij :record',
        'view' => 'Bekijken',
    ],

    'panel' => [
        'label' => 'Reacties en geschiedenis',
        'heading' => 'Reacties en geschiedenis',
        'close' => 'Sluiten',
        'comments' => 'Reacties',
        'history' => 'Geschiedenis',
        'no_history' => 'Er is nog niets veranderd.',
        'restore' => 'Concept van :time herstellen',
        'restore_confirm' => 'Het gedeelde concept voor iedereen herstellen naar de staat van :time? Het huidige concept blijft bewaard in de geschiedenis.',
        'restored' => 'Concept hersteld voor iedereen',
        'reasons' => [
            'edit' => 'Bewerkt door :name',
            'save' => 'Opgeslagen door :name',
            'before' => 'Voordat :name herstelde',
            'restore' => 'Hersteld door :name',
            'discard' => 'Voordat het concept werd verwijderd',
        ],
    ],

    'debug' => [
        'label' => 'Samenwerkingsinspecteur',
        'heading' => 'Samenwerkingsinspecteur',
        'description' => 'Wat dit tabblad synchroniseert. Veldinhoud wordt nooit getoond.',
        'close' => 'Sluiten',
    ],

    // Sent to the browser.
    'client' => [
        'connecting' => 'Verbinden…',
        'synced' => 'Alle wijzigingen gedeeld',
        'syncing' => 'Delen…',
        'unsaved' => 'Concept niet opgeslagen',
        'offline' => 'Offline — opnieuw proberen',
        'stopped' => 'Live bewerken gestopt — wijzigingen worden samengevoegd bij het opslaan',
        'denied' => 'Je hebt geen toegang meer',
        'deleted' => 'Dit record is verwijderd',
        'busy_field' => ':name bewerkt dit veld. Wijzigingen worden samengevoegd bij het opslaan.',
        'locked_field' => ':name bewerkt dit veld',
        'deleted_by' => ':name heeft dit record verwijderd',
        'copy' => 'Mijn tekst kopiëren',
        'copied' => 'Gekopieerd',
        'restore' => 'Herstellen',
        'saved' => ':name heeft opgeslagen',
        'not_recovered' => 'Sommige niet-verzonden wijzigingen van vóór het herladen konden niet worden hersteld',
        'pull' => 'Wijzigingen ophalen',
        'discard' => 'Gedeeld concept verwijderen',
        'people' => 'Mensen hier',
        'alone' => 'Er is verder niemand hier',
        'you' => 'Jij, ander tabblad',
        'idle' => 'Afwezig',
        'in_field' => 'In :field',
        'more' => ':count meer',
        'jump' => 'Ga naar :name',
        'follow' => 'Volgen',
        'follow_title' => 'Blijven gaan naar het veld waarin :name zich bevindt',
        'following' => 'Volgt :name',
        'stop_following' => 'Stoppen met volgen',
    ],
];
