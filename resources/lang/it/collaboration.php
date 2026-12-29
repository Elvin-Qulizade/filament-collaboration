<?php

declare(strict_types=1);

return [
    'someone' => 'Qualcuno',
    'busy' => 'Un\'altra persona sta salvando questo record. Riprova tra un momento.',
    'foreign_upload' => 'Un\'immagine è ancora in attesa di essere salvata da chi l\'ha caricata. Chiedi a quella persona di salvare prima.',

    'modes' => [
        'browsing' => 'Navigazione',
        'creating' => 'Creazione',
        'viewing' => 'Visualizzazione',
        'editing' => 'Modifica',
    ],

    'values' => [
        'empty' => '(vuoto)',
        'yes' => 'Sì',
        'no' => 'No',
    ],

    'column' => [
        'label' => 'Persone sul record',
        'empty' => 'Non c\'è nessun altro qui',
    ],

    'pull' => [
        'title' => 'Modulo aggiornato',
        'taken' => 'Aggiornato: :fields',
        'conflicts' => 'Sceglierai una versione al salvataggio: :fields',
    ],

    'conflict' => [
        'heading' => 'Risolvi le modifiche con :name',
        'description' => '{1} Tu e :name avete modificato questo campo.|[2,*] Tu e :name avete modificato questi campi.',
        'modal' => ':name ha salvato valori diversi. Salva di nuovo per mantenere i tuoi, oppure annulla per mantenere i loro.',
        'mine' => 'Mantieni i miei',
        'theirs' => 'Usa la versione di :name',
        'submit' => 'Salva le mie scelte',
        'stale' => 'Il record è cambiato di nuovo. Chiudi questa finestra e salva di nuovo.',
    ],

    'discard' => [
        'heading' => 'Scartare la bozza condivisa?',
        'description' => 'Le modifiche non salvate di tutti nei campi che puoi modificare torneranno all\'ultima versione salvata.',
        'action' => 'Scarta bozza',
    ],

    'comments' => [
        'none' => 'Ancora nessun commento.',
        'placeholder' => 'Scrivi un commento. Digita @ per menzionare qualcuno.',
        'on' => 'Su',
        'whole_record' => 'L\'intero record',
        'post' => 'Commenta',
        'resolve' => 'Risolvi',
        'reopen' => 'Riapri',
        'resolved' => 'Risolto da :name',
        'resolved_heading' => 'Risolti (:count)',
        'mentioned' => ':name ti ha menzionato su :record',
        'view' => 'Visualizza',
    ],

    'panel' => [
        'label' => 'Commenti e cronologia',
        'heading' => 'Commenti e cronologia',
        'close' => 'Chiudi',
        'comments' => 'Commenti',
        'history' => 'Cronologia',
        'no_history' => 'Non è ancora cambiato nulla.',
        'restore' => 'Ripristina la bozza delle :time',
        'restore_confirm' => 'Ripristinare la bozza condivisa com\'era alle :time, per tutti? La bozza attuale viene conservata nella cronologia.',
        'restored' => 'Bozza ripristinata per tutti',
        'reasons' => [
            'edit' => 'Modificato da :name',
            'save' => 'Salvato da :name',
            'before' => 'Prima del ripristino di :name',
            'restore' => 'Ripristinato da :name',
            'discard' => 'Prima che la bozza venisse scartata',
        ],
    ],

    'debug' => [
        'label' => 'Ispettore di collaborazione',
        'heading' => 'Ispettore di collaborazione',
        'description' => 'Cosa sta sincronizzando questa scheda. Il contenuto dei campi non viene mai mostrato.',
        'close' => 'Chiudi',
    ],

    // Sent to the browser.
    'client' => [
        'connecting' => 'Connessione…',
        'synced' => 'Tutte le modifiche condivise',
        'syncing' => 'Condivisione…',
        'unsaved' => 'Bozza non salvata',
        'offline' => 'Offline — nuovo tentativo in corso',
        'stopped' => 'Modifica in diretta interrotta — le modifiche verranno unite al salvataggio',
        'denied' => 'Non hai più accesso',
        'deleted' => 'Questo record è stato eliminato',
        'busy_field' => ':name sta modificando questo campo. Le modifiche verranno unite al salvataggio.',
        'locked_field' => ':name sta modificando questo campo',
        'deleted_by' => ':name ha eliminato questo record',
        'copy' => 'Copia il mio testo',
        'copied' => 'Copiato',
        'restore' => 'Ripristina',
        'saved' => ':name ha salvato',
        'not_recovered' => 'Alcune modifiche non inviate prima del ricaricamento non sono state recuperate',
        'pull' => 'Ottieni le modifiche',
        'discard' => 'Scarta la bozza condivisa',
        'people' => 'Persone qui',
        'alone' => 'Non c\'è nessun altro qui',
        'you' => 'Tu, un\'altra scheda',
        'idle' => 'Assente',
        'in_field' => 'In :field',
        'more' => ':count in più',
        'jump' => 'Vai a :name',
        'follow' => 'Segui',
        'follow_title' => 'Continua ad andare al campo in cui si trova :name',
        'following' => 'Stai seguendo :name',
        'stop_following' => 'Smetti di seguire',
    ],
];
