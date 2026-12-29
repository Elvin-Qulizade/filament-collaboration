<?php

declare(strict_types=1);

return [
    'someone' => 'Kimsə',
    'busy' => 'Başqa biri bu qeydi saxlayır. Bir az sonra yenidən cəhd edin.',
    'foreign_upload' => 'Şəkil hələ onu yükləyən şəxs tərəfindən saxlanılmayıb. Əvvəlcə onlardan saxlamağı xahiş edin.',

    'modes' => [
        'browsing' => 'Baxır',
        'creating' => 'Yaradır',
        'viewing' => 'Baxış',
        'editing' => 'Redaktə edir',
    ],

    'values' => [
        'empty' => '(boş)',
        'yes' => 'Bəli',
        'no' => 'Xeyr',
    ],

    'column' => [
        'label' => 'Qeyddə olan insanlar',
        'empty' => 'Burada başqa heç kim yoxdur',
    ],

    'pull' => [
        'title' => 'Forma yeniləndi',
        'taken' => 'Yeniləndi: :fields',
        'conflicts' => 'Saxlayarkən versiya seçəcəksiniz: :fields',
    ],

    'conflict' => [
        'heading' => ':name ilə dəyişiklikləri həll edin',
        'description' => '{1} Siz və :name eyni sahəni dəyişdiniz.|[2,*] Siz və :name bu sahələri dəyişdiniz.',
        'modal' => ':name fərqli dəyərlər saxladı. Öz versiyanızı saxlamaq üçün yenidən saxlayın, ya da onların versiyasını saxlamaq üçün ləğv edin.',
        'mine' => 'Mənimkini saxla',
        'theirs' => ':name-in versiyasını istifadə et',
        'submit' => 'Seçimlərimi saxla',
        'stale' => 'Qeyd yenidən dəyişdi. Bu pəncərəni bağlayıb yenidən saxlayın.',
    ],

    'discard' => [
        'heading' => 'Paylaşılan qaralama ləğv edilsin?',
        'description' => 'Redaktə edə bildiyiniz sahələrdə hər kəsin saxlanılmamış dəyişiklikləri son saxlanılan versiyaya qayıdacaq.',
        'action' => 'Qaralamanı ləğv et',
    ],

    'comments' => [
        'none' => 'Hələ heç bir şərh yoxdur.',
        'placeholder' => 'Şərh yazın. Kimisə etiketləmək üçün @ yazın.',
        'on' => 'Haqqında',
        'whole_record' => 'Bütün qeyd',
        'post' => 'Şərh et',
        'resolve' => 'Həll edildi',
        'reopen' => 'Yenidən aç',
        'resolved' => ':name tərəfindən həll edildi',
        'resolved_heading' => 'Həll edildi (:count)',
        'mentioned' => ':name sizi :record qeydində etiketlədi',
        'view' => 'Bax',
    ],

    'panel' => [
        'label' => 'Şərhlər və tarixçə',
        'heading' => 'Şərhlər və tarixçə',
        'close' => 'Bağla',
        'comments' => 'Şərhlər',
        'history' => 'Tarixçə',
        'no_history' => 'Hələ heç nə dəyişməyib.',
        'restore' => ':time tarixindəki qaralamanı bərpa et',
        'restore_confirm' => 'Paylaşılan qaralama hamı üçün :time tarixindəki halına bərpa edilsin? Hazırkı qaralama tarixçədə saxlanılacaq.',
        'restored' => 'Qaralama hamı üçün bərpa edildi',
        'reasons' => [
            'edit' => ':name tərəfindən redaktə edildi',
            'save' => ':name tərəfindən saxlanıldı',
            'before' => ':name bərpa etməzdən əvvəl',
            'restore' => ':name tərəfindən bərpa edildi',
            'discard' => 'Qaralama ləğv edilməzdən əvvəl',
        ],
    ],

    'debug' => [
        'label' => 'Əməkdaşlıq müfəttişi',
        'heading' => 'Əməkdaşlıq müfəttişi',
        'description' => 'Bu vərəqin sinxronlaşdırdığı məlumatlar. Sahə məzmunu heç vaxt göstərilmir.',
        'close' => 'Bağla',
    ],

    // Sent to the browser.
    'client' => [
        'connecting' => 'Qoşulur…',
        'synced' => 'Bütün dəyişikliklər paylaşıldı',
        'syncing' => 'Paylaşılır…',
        'unsaved' => 'Qaralama saxlanılmayıb',
        'offline' => 'Oflayn — yenidən cəhd edilir',
        'stopped' => 'Canlı redaktə dayandırıldı — dəyişikliklər saxlayarkən birləşdiriləcək',
        'denied' => 'Artıq girişiniz yoxdur',
        'deleted' => 'Bu qeyd silindi',
        'busy_field' => ':name bu sahəni redaktə edir. Dəyişikliklər saxlanarkən birləşdiriləcək.',
        'locked_field' => ':name bu sahəni redaktə edir',
        'deleted_by' => ':name bu qeydi sildi',
        'copy' => 'Mətnimi kopyala',
        'copied' => 'Kopyalandı',
        'restore' => 'Bərpa et',
        'saved' => ':name saxladı',
        'not_recovered' => 'Yenidən yükləmədən əvvəlki bəzi göndərilməmiş dəyişikliklər bərpa edilə bilmədi',
        'pull' => 'Dəyişiklikləri əldə et',
        'discard' => 'Paylaşılan qaralamanı ləğv et',
        'people' => 'Burdakı insanlar',
        'alone' => 'Burada başqa heç kim yoxdur',
        'you' => 'Siz, başqa vərəq',
        'idle' => 'Uzaqda',
        'in_field' => ':field sahəsində',
        'more' => ':count daha',
        'jump' => ':name-ə keç',
        'follow' => 'İzlə',
        'follow_title' => ':name-in olduğu sahəyə davamlı keç',
        'following' => ':name izlənilir',
        'stop_following' => 'İzləməni dayandır',
    ],
];
