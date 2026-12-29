<?php

declare(strict_types=1);

return [
    'someone' => 'Alguien',
    'busy' => 'Otra persona está guardando este registro. Vuelve a intentarlo en un momento.',
    'foreign_upload' => 'Una imagen todavía espera a que la guarde quien la subió. Pídele que la guarde primero.',

    'modes' => [
        'browsing' => 'Explorando',
        'creating' => 'Creando',
        'viewing' => 'Viendo',
        'editing' => 'Editando',
    ],

    'values' => [
        'empty' => '(vacío)',
        'yes' => 'Sí',
        'no' => 'No',
    ],

    'column' => [
        'label' => 'Personas en el registro',
        'empty' => 'No hay nadie más aquí',
    ],

    'pull' => [
        'title' => 'Formulario actualizado',
        'taken' => 'Actualizado: :fields',
        'conflicts' => 'Elegirás una versión al guardar: :fields',
    ],

    'conflict' => [
        'heading' => 'Resolver cambios con :name',
        'description' => '{1} Tú y :name cambiaron este campo.|[2,*] Tú y :name cambiaron estos campos.',
        'modal' => ':name guardó valores diferentes. Guarda de nuevo para conservar los tuyos, o cancela para conservar los suyos.',
        'mine' => 'Conservar el mío',
        'theirs' => 'Usar la versión de :name',
        'submit' => 'Guardar mis elecciones',
        'stale' => 'El registro cambió de nuevo. Cierra este cuadro y guarda otra vez.',
    ],

    'discard' => [
        'heading' => '¿Descartar el borrador compartido?',
        'description' => 'Los cambios sin guardar de todos en los campos que puedes editar volverán a la última versión guardada.',
        'action' => 'Descartar borrador',
    ],

    'comments' => [
        'none' => 'Todavía no hay comentarios.',
        'placeholder' => 'Escribe un comentario. Escribe @ para mencionar a alguien.',
        'on' => 'Sobre',
        'whole_record' => 'Todo el registro',
        'post' => 'Comentar',
        'resolve' => 'Resolver',
        'reopen' => 'Reabrir',
        'resolved' => 'Resuelto por :name',
        'resolved_heading' => 'Resueltos (:count)',
        'mentioned' => ':name te mencionó en :record',
        'view' => 'Ver',
    ],

    'panel' => [
        'label' => 'Comentarios e historial',
        'heading' => 'Comentarios e historial',
        'close' => 'Cerrar',
        'comments' => 'Comentarios',
        'history' => 'Historial',
        'no_history' => 'Todavía no ha cambiado nada.',
        'restore' => 'Restaurar el borrador de :time',
        'restore_confirm' => '¿Restaurar el borrador compartido como estaba a las :time, para todos? El borrador actual se conserva en el historial.',
        'restored' => 'Borrador restaurado para todos',
        'reasons' => [
            'edit' => 'Editado por :name',
            'save' => 'Guardado por :name',
            'before' => 'Antes de que :name restaurara',
            'restore' => 'Restaurado por :name',
            'discard' => 'Antes de descartar el borrador',
        ],
    ],

    'debug' => [
        'label' => 'Inspector de colaboración',
        'heading' => 'Inspector de colaboración',
        'description' => 'Lo que esta pestaña está sincronizando. El contenido de los campos nunca se muestra.',
        'close' => 'Cerrar',
    ],

    // Sent to the browser.
    'client' => [
        'connecting' => 'Conectando…',
        'synced' => 'Todos los cambios compartidos',
        'syncing' => 'Compartiendo…',
        'unsaved' => 'Borrador sin guardar',
        'offline' => 'Sin conexión — reintentando',
        'stopped' => 'Edición en vivo detenida — los cambios se combinarán al guardar',
        'denied' => 'Ya no tienes acceso',
        'deleted' => 'Este registro fue eliminado',
        'busy_field' => ':name está editando este campo. Los cambios se combinarán al guardar.',
        'locked_field' => ':name está editando este campo',
        'deleted_by' => ':name eliminó este registro',
        'copy' => 'Copiar mi texto',
        'copied' => 'Copiado',
        'restore' => 'Restaurar',
        'saved' => ':name guardó',
        'not_recovered' => 'Algunos cambios no enviados antes de la recarga no se pudieron recuperar',
        'pull' => 'Obtener cambios',
        'discard' => 'Descartar borrador compartido',
        'people' => 'Personas aquí',
        'alone' => 'No hay nadie más aquí',
        'you' => 'Tú, otra pestaña',
        'idle' => 'Ausente',
        'in_field' => 'En :field',
        'more' => ':count más',
        'jump' => 'Ir a :name',
        'follow' => 'Seguir',
        'follow_title' => 'Seguir yendo al campo donde está :name',
        'following' => 'Siguiendo a :name',
        'stop_following' => 'Dejar de seguir',
    ],
];
