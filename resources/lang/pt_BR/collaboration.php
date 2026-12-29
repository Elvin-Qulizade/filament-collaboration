<?php

declare(strict_types=1);

return [
    'someone' => 'Alguém',
    'busy' => 'Outra pessoa está salvando este registro. Tente novamente em instantes.',
    'foreign_upload' => 'Uma imagem ainda está aguardando ser salva por quem a enviou. Peça para essa pessoa salvar primeiro.',

    'modes' => [
        'browsing' => 'Navegando',
        'creating' => 'Criando',
        'viewing' => 'Visualizando',
        'editing' => 'Editando',
    ],

    'values' => [
        'empty' => '(vazio)',
        'yes' => 'Sim',
        'no' => 'Não',
    ],

    'column' => [
        'label' => 'Pessoas no registro',
        'empty' => 'Não há mais ninguém aqui',
    ],

    'pull' => [
        'title' => 'Formulário atualizado',
        'taken' => 'Atualizado: :fields',
        'conflicts' => 'Você escolherá uma versão ao salvar: :fields',
    ],

    'conflict' => [
        'heading' => 'Resolver alterações com :name',
        'description' => '{1} Você e :name alteraram este campo.|[2,*] Você e :name alteraram estes campos.',
        'modal' => ':name salvou valores diferentes. Salve novamente para manter os seus, ou cancele para manter os deles.',
        'mine' => 'Manter o meu',
        'theirs' => 'Usar a versão de :name',
        'submit' => 'Salvar minhas escolhas',
        'stale' => 'O registro mudou novamente. Feche esta caixa de diálogo e salve de novo.',
    ],

    'discard' => [
        'heading' => 'Descartar o rascunho compartilhado?',
        'description' => 'As alterações não salvas de todos nos campos que você pode editar voltarão para a última versão salva.',
        'action' => 'Descartar rascunho',
    ],

    'comments' => [
        'none' => 'Ainda não há comentários.',
        'placeholder' => 'Escreva um comentário. Digite @ para mencionar alguém.',
        'on' => 'Em',
        'whole_record' => 'O registro inteiro',
        'post' => 'Comentar',
        'resolve' => 'Resolver',
        'reopen' => 'Reabrir',
        'resolved' => 'Resolvido por :name',
        'resolved_heading' => 'Resolvidos (:count)',
        'mentioned' => ':name mencionou você em :record',
        'view' => 'Ver',
    ],

    'panel' => [
        'label' => 'Comentários e histórico',
        'heading' => 'Comentários e histórico',
        'close' => 'Fechar',
        'comments' => 'Comentários',
        'history' => 'Histórico',
        'no_history' => 'Ainda não houve mudanças.',
        'restore' => 'Restaurar o rascunho de :time',
        'restore_confirm' => 'Restaurar o rascunho compartilhado como estava às :time, para todos? O rascunho atual é mantido no histórico.',
        'restored' => 'Rascunho restaurado para todos',
        'reasons' => [
            'edit' => 'Editado por :name',
            'save' => 'Salvo por :name',
            'before' => 'Antes de :name restaurar',
            'restore' => 'Restaurado por :name',
            'discard' => 'Antes de o rascunho ser descartado',
        ],
    ],

    'debug' => [
        'label' => 'Inspetor de colaboração',
        'heading' => 'Inspetor de colaboração',
        'description' => 'O que esta aba está sincronizando. O conteúdo dos campos nunca é exibido.',
        'close' => 'Fechar',
    ],

    // Sent to the browser.
    'client' => [
        'connecting' => 'Conectando…',
        'synced' => 'Todas as alterações compartilhadas',
        'syncing' => 'Compartilhando…',
        'unsaved' => 'Rascunho não salvo',
        'offline' => 'Offline — tentando novamente',
        'stopped' => 'Edição ao vivo interrompida — as alterações serão mescladas ao salvar',
        'denied' => 'Você não tem mais acesso',
        'deleted' => 'Este registro foi excluído',
        'busy_field' => ':name está editando este campo. As alterações serão mescladas ao salvar.',
        'locked_field' => ':name está editando este campo',
        'deleted_by' => ':name excluiu este registro',
        'copy' => 'Copiar meu texto',
        'copied' => 'Copiado',
        'restore' => 'Restaurar',
        'saved' => ':name salvou',
        'not_recovered' => 'Algumas edições não enviadas antes da recarga não puderam ser recuperadas',
        'pull' => 'Obter alterações',
        'discard' => 'Descartar rascunho compartilhado',
        'people' => 'Pessoas aqui',
        'alone' => 'Não há mais ninguém aqui',
        'you' => 'Você, em outra aba',
        'idle' => 'Ausente',
        'in_field' => 'Em :field',
        'more' => ':count a mais',
        'jump' => 'Ir para :name',
        'follow' => 'Seguir',
        'follow_title' => 'Continuar indo para o campo em que :name está',
        'following' => 'Seguindo :name',
        'stop_following' => 'Parar de seguir',
    ],
];
