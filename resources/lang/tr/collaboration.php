<?php

declare(strict_types=1);

return [
    'someone' => 'Biri',
    'busy' => 'Başka biri şu anda bu kaydı kaydediyor. Birazdan tekrar deneyin.',
    'foreign_upload' => 'Bir görsel, onu yükleyen kişi tarafından kaydedilmeyi bekliyor. Önce onlardan kaydetmesini isteyin.',

    'modes' => [
        'browsing' => 'Gözatıyor',
        'creating' => 'Oluşturuyor',
        'viewing' => 'Görüntülüyor',
        'editing' => 'Düzenliyor',
    ],

    'values' => [
        'empty' => '(boş)',
        'yes' => 'Evet',
        'no' => 'Hayır',
    ],

    'column' => [
        'label' => 'Kayıttaki kişiler',
        'empty' => 'Burada başka kimse yok',
    ],

    'pull' => [
        'title' => 'Form güncellendi',
        'taken' => 'Güncellendi: :fields',
        'conflicts' => 'Kaydederken bir sürüm seçeceksiniz: :fields',
    ],

    'conflict' => [
        'heading' => ':name ile değişiklikleri çöz',
        'description' => '{1} Siz ve :name bu alanı değiştirdiniz.|[2,*] Siz ve :name bu alanları değiştirdiniz.',
        'modal' => ':name farklı değerler kaydetti. Kendi sürümünüzü korumak için tekrar kaydedin, onlarınkini korumak için iptal edin.',
        'mine' => 'Benimkini koru',
        'theirs' => ':name sürümünü kullan',
        'submit' => 'Seçimlerimi kaydet',
        'stale' => 'Kayıt tekrar değişti. Bu pencereyi kapatıp yeniden kaydedin.',
    ],

    'discard' => [
        'heading' => 'Paylaşılan taslak atılsın mı?',
        'description' => 'Düzenleyebildiğiniz alanlarda herkesin kaydedilmemiş değişiklikleri son kaydedilen sürüme dönecek.',
        'action' => 'Taslağı at',
    ],

    'comments' => [
        'none' => 'Henüz yorum yok.',
        'placeholder' => 'Bir yorum yazın. Birinden bahsetmek için @ yazın.',
        'on' => 'Hakkında',
        'whole_record' => 'Tüm kayıt',
        'post' => 'Yorum yap',
        'resolve' => 'Çözüldü',
        'reopen' => 'Yeniden aç',
        'resolved' => ':name tarafından çözüldü',
        'resolved_heading' => 'Çözülenler (:count)',
        'mentioned' => ':name sizden :record üzerinde bahsetti',
        'view' => 'Görüntüle',
    ],

    'panel' => [
        'label' => 'Yorumlar ve geçmiş',
        'heading' => 'Yorumlar ve geçmiş',
        'close' => 'Kapat',
        'comments' => 'Yorumlar',
        'history' => 'Geçmiş',
        'no_history' => 'Henüz hiçbir şey değişmedi.',
        'restore' => ':time tarihli taslağı geri yükle',
        'restore_confirm' => 'Paylaşılan taslak herkes için :time tarihindeki haline geri yüklensin mi? Mevcut taslak geçmişte saklanır.',
        'restored' => 'Taslak herkes için geri yüklendi',
        'reasons' => [
            'edit' => ':name tarafından düzenlendi',
            'save' => ':name tarafından kaydedildi',
            'before' => ':name geri yüklemeden önce',
            'restore' => ':name tarafından geri yüklendi',
            'discard' => 'Taslak atılmadan önce',
        ],
    ],

    'debug' => [
        'label' => 'İşbirliği denetleyicisi',
        'heading' => 'İşbirliği denetleyicisi',
        'description' => 'Bu sekmenin senkronize ettiği şey. Alan içerikleri asla gösterilmez.',
        'close' => 'Kapat',
    ],

    // Sent to the browser.
    'client' => [
        'connecting' => 'Bağlanıyor…',
        'synced' => 'Tüm değişiklikler paylaşıldı',
        'syncing' => 'Paylaşılıyor…',
        'unsaved' => 'Taslak kaydedilmedi',
        'offline' => 'Çevrimdışı — yeniden deneniyor',
        'stopped' => 'Canlı düzenleme durduruldu — değişiklikler kaydedilirken birleştirilecek',
        'denied' => 'Artık erişiminiz yok',
        'deleted' => 'Bu kayıt silindi',
        'busy_field' => ':name bu alanı düzenliyor. Değişiklikler kaydedilirken birleştirilecek.',
        'locked_field' => ':name bu alanı düzenliyor',
        'deleted_by' => ':name bu kaydı sildi',
        'copy' => 'Metnimi kopyala',
        'copied' => 'Kopyalandı',
        'restore' => 'Geri yükle',
        'saved' => ':name kaydetti',
        'not_recovered' => 'Yeniden yüklemeden önceki bazı gönderilmemiş değişiklikler kurtarılamadı',
        'pull' => 'Değişiklikleri al',
        'discard' => 'Paylaşılan taslağı at',
        'people' => 'Buradaki kişiler',
        'alone' => 'Burada başka kimse yok',
        'you' => 'Siz, başka bir sekme',
        'idle' => 'Uzakta',
        'in_field' => ':field alanında',
        'more' => ':count daha',
        'jump' => ':name konumuna git',
        'follow' => 'Takip et',
        'follow_title' => ':name kişisinin bulunduğu alanı takip etmeye devam et',
        'following' => ':name takip ediliyor',
        'stop_following' => 'Takibi bırak',
    ],
];
