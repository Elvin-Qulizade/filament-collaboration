<?php

declare(strict_types=1);

return [
    'someone' => 'Jemand',
    'busy' => 'Jemand anderes speichert diesen Datensatz gerade. Versuche es gleich noch einmal.',
    'foreign_upload' => 'Ein Bild wartet noch darauf, von der Person gespeichert zu werden, die es hochgeladen hat. Bitte sie, zuerst zu speichern.',

    'modes' => [
        'browsing' => 'Durchsuchen',
        'creating' => 'Erstellen',
        'viewing' => 'Ansehen',
        'editing' => 'Bearbeiten',
    ],

    'values' => [
        'empty' => '(leer)',
        'yes' => 'Ja',
        'no' => 'Nein',
    ],

    'column' => [
        'label' => 'Personen im Datensatz',
        'empty' => 'Sonst ist niemand hier',
    ],

    'pull' => [
        'title' => 'Formular aktualisiert',
        'taken' => 'Aktualisiert: :fields',
        'conflicts' => 'Du wählst beim Speichern eine Version: :fields',
    ],

    'conflict' => [
        'heading' => 'Änderungen mit :name klären',
        'description' => '{1} Du und :name haben dieses Feld geändert.|[2,*] Du und :name haben diese Felder geändert.',
        'modal' => ':name hat andere Werte gespeichert. Speichere erneut, um deine zu behalten, oder brich ab, um ihre zu behalten.',
        'mine' => 'Meine behalten',
        'theirs' => 'Version von :name verwenden',
        'submit' => 'Meine Auswahl speichern',
        'stale' => 'Der Datensatz hat sich erneut geändert. Schließe dieses Fenster und speichere noch einmal.',
    ],

    'discard' => [
        'heading' => 'Gemeinsamen Entwurf verwerfen?',
        'description' => 'Ungespeicherte Änderungen aller Beteiligten in den Feldern, die du bearbeiten kannst, werden auf die zuletzt gespeicherte Version zurückgesetzt.',
        'action' => 'Entwurf verwerfen',
    ],

    'comments' => [
        'none' => 'Noch keine Kommentare.',
        'placeholder' => 'Schreibe einen Kommentar. Tippe @, um jemanden zu erwähnen.',
        'on' => 'Zu',
        'whole_record' => 'Der gesamte Datensatz',
        'post' => 'Kommentieren',
        'resolve' => 'Erledigt',
        'reopen' => 'Wieder öffnen',
        'resolved' => 'Erledigt von :name',
        'resolved_heading' => 'Erledigt (:count)',
        'mentioned' => ':name hat dich bei :record erwähnt',
        'view' => 'Ansehen',
    ],

    'panel' => [
        'label' => 'Kommentare & Verlauf',
        'heading' => 'Kommentare & Verlauf',
        'close' => 'Schließen',
        'comments' => 'Kommentare',
        'history' => 'Verlauf',
        'no_history' => 'Es hat sich noch nichts geändert.',
        'restore' => 'Entwurf von :time wiederherstellen',
        'restore_confirm' => 'Den gemeinsamen Entwurf für alle auf den Stand von :time zurücksetzen? Der aktuelle Entwurf bleibt im Verlauf erhalten.',
        'restored' => 'Entwurf für alle wiederhergestellt',
        'reasons' => [
            'edit' => 'Bearbeitet von :name',
            'save' => 'Gespeichert von :name',
            'before' => 'Vor der Wiederherstellung durch :name',
            'restore' => 'Wiederhergestellt von :name',
            'discard' => 'Vor dem Verwerfen des Entwurfs',
        ],
    ],

    'debug' => [
        'label' => 'Kollaborations-Inspektor',
        'heading' => 'Kollaborations-Inspektor',
        'description' => 'Was dieser Tab synchronisiert. Feldinhalte werden nie angezeigt.',
        'close' => 'Schließen',
    ],

    // Sent to the browser.
    'client' => [
        'connecting' => 'Verbindung wird hergestellt…',
        'synced' => 'Alle Änderungen geteilt',
        'syncing' => 'Wird geteilt…',
        'unsaved' => 'Entwurf nicht gespeichert',
        'offline' => 'Offline — wird erneut versucht',
        'stopped' => 'Live-Bearbeitung gestoppt — Änderungen werden beim Speichern zusammengeführt',
        'denied' => 'Du hast keinen Zugriff mehr',
        'deleted' => 'Dieser Datensatz wurde gelöscht',
        'busy_field' => ':name bearbeitet dieses Feld. Änderungen werden beim Speichern zusammengeführt.',
        'locked_field' => ':name bearbeitet dieses Feld',
        'deleted_by' => ':name hat diesen Datensatz gelöscht',
        'copy' => 'Meinen Text kopieren',
        'copied' => 'Kopiert',
        'restore' => 'Wiederherstellen',
        'saved' => ':name hat gespeichert',
        'not_recovered' => 'Einige nicht gesendete Änderungen von vor dem Neuladen konnten nicht wiederhergestellt werden',
        'pull' => 'Änderungen abrufen',
        'discard' => 'Gemeinsamen Entwurf verwerfen',
        'people' => 'Personen hier',
        'alone' => 'Sonst ist niemand hier',
        'you' => 'Du, ein anderer Tab',
        'idle' => 'Abwesend',
        'in_field' => 'In :field',
        'more' => ':count weitere',
        'jump' => 'Zu :name springen',
        'follow' => 'Folgen',
        'follow_title' => 'Immer zu dem Feld gehen, in dem :name ist',
        'following' => 'Folgt :name',
        'stop_following' => 'Nicht mehr folgen',
    ],
];
