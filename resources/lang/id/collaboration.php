<?php

declare(strict_types=1);

return [
    'someone' => 'Seseorang',
    'busy' => 'Orang lain sedang menyimpan rekaman ini. Coba lagi sebentar lagi.',
    'foreign_upload' => 'Sebuah gambar masih menunggu disimpan oleh orang yang mengunggahnya. Minta mereka menyimpan terlebih dahulu.',

    'modes' => [
        'browsing' => 'Menelusuri',
        'creating' => 'Membuat',
        'viewing' => 'Melihat',
        'editing' => 'Mengedit',
    ],

    'values' => [
        'empty' => '(kosong)',
        'yes' => 'Ya',
        'no' => 'Tidak',
    ],

    'column' => [
        'label' => 'Orang di rekaman ini',
        'empty' => 'Tidak ada orang lain di sini',
    ],

    'pull' => [
        'title' => 'Formulir diperbarui',
        'taken' => 'Diperbarui: :fields',
        'conflicts' => 'Anda akan memilih versi saat menyimpan: :fields',
    ],

    'conflict' => [
        'heading' => 'Selesaikan perubahan dengan :name',
        'description' => '{1} Anda dan :name mengubah kolom ini.|[2,*] Anda dan :name mengubah kolom-kolom ini.',
        'modal' => ':name menyimpan nilai yang berbeda. Simpan lagi untuk mempertahankan milik Anda, atau batalkan untuk mempertahankan milik mereka.',
        'mine' => 'Pertahankan milik saya',
        'theirs' => 'Gunakan versi dari :name',
        'submit' => 'Simpan pilihan saya',
        'stale' => 'Rekaman berubah lagi. Tutup dialog ini dan simpan sekali lagi.',
    ],

    'discard' => [
        'heading' => 'Buang draf bersama?',
        'description' => 'Perubahan yang belum disimpan dari semua orang pada kolom yang dapat Anda edit akan kembali ke versi terakhir yang disimpan.',
        'action' => 'Buang draf',
    ],

    'comments' => [
        'none' => 'Belum ada komentar.',
        'placeholder' => 'Tulis komentar. Ketik @ untuk menyebut seseorang.',
        'on' => 'Pada',
        'whole_record' => 'Seluruh rekaman',
        'post' => 'Komentar',
        'resolve' => 'Selesaikan',
        'reopen' => 'Buka lagi',
        'resolved' => 'Diselesaikan oleh :name',
        'resolved_heading' => 'Terselesaikan (:count)',
        'mentioned' => ':name menyebut Anda di :record',
        'view' => 'Lihat',
    ],

    'panel' => [
        'label' => 'Komentar & riwayat',
        'heading' => 'Komentar & riwayat',
        'close' => 'Tutup',
        'comments' => 'Komentar',
        'history' => 'Riwayat',
        'no_history' => 'Belum ada yang berubah.',
        'restore' => 'Pulihkan draf dari :time',
        'restore_confirm' => 'Pulihkan draf bersama seperti pada :time, untuk semua orang? Draf saat ini akan disimpan di riwayat.',
        'restored' => 'Draf dipulihkan untuk semua orang',
        'reasons' => [
            'edit' => 'Diedit oleh :name',
            'save' => 'Disimpan oleh :name',
            'before' => 'Sebelum :name memulihkan',
            'restore' => 'Dipulihkan oleh :name',
            'discard' => 'Sebelum draf dibuang',
        ],
    ],

    'debug' => [
        'label' => 'Pemeriksa kolaborasi',
        'heading' => 'Pemeriksa kolaborasi',
        'description' => 'Yang disinkronkan oleh tab ini. Isi kolom tidak pernah ditampilkan.',
        'close' => 'Tutup',
    ],

    // Sent to the browser.
    'client' => [
        'connecting' => 'Menghubungkan…',
        'synced' => 'Semua perubahan dibagikan',
        'syncing' => 'Membagikan…',
        'unsaved' => 'Draf belum disimpan',
        'offline' => 'Offline — mencoba lagi',
        'stopped' => 'Pengeditan langsung dihentikan — perubahan akan digabungkan saat disimpan',
        'denied' => 'Anda tidak lagi memiliki akses',
        'deleted' => 'Rekaman ini telah dihapus',
        'busy_field' => ':name sedang mengedit kolom ini. Perubahan akan digabungkan saat disimpan.',
        'locked_field' => ':name sedang mengedit kolom ini',
        'deleted_by' => ':name menghapus rekaman ini',
        'copy' => 'Salin teks saya',
        'copied' => 'Disalin',
        'restore' => 'Pulihkan',
        'saved' => ':name menyimpan',
        'not_recovered' => 'Beberapa perubahan yang belum terkirim sebelum pemuatan ulang tidak dapat dipulihkan',
        'pull' => 'Dapatkan perubahan',
        'discard' => 'Buang draf bersama',
        'people' => 'Orang di sini',
        'alone' => 'Tidak ada orang lain di sini',
        'you' => 'Anda, tab lain',
        'idle' => 'Tidak aktif',
        'in_field' => 'Di :field',
        'more' => ':count lagi',
        'jump' => 'Lompat ke :name',
        'follow' => 'Ikuti',
        'follow_title' => 'Terus pergi ke kolom tempat :name berada',
        'following' => 'Mengikuti :name',
        'stop_following' => 'Berhenti mengikuti',
    ],
];
