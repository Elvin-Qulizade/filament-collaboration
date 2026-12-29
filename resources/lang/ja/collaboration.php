<?php

declare(strict_types=1);

return [
    'someone' => '誰か',
    'busy' => '他のユーザーがこのレコードを保存しています。しばらくしてからもう一度お試しください。',
    'foreign_upload' => 'この画像はアップロードした本人が保存するまで待機しています。先に保存するよう依頼してください。',

    'modes' => [
        'browsing' => '閲覧中',
        'creating' => '作成中',
        'viewing' => '表示中',
        'editing' => '編集中',
    ],

    'values' => [
        'empty' => '（空）',
        'yes' => 'はい',
        'no' => 'いいえ',
    ],

    'column' => [
        'label' => 'レコードにいる人',
        'empty' => '他に誰もいません',
    ],

    'pull' => [
        'title' => 'フォームが更新されました',
        'taken' => '更新されました：:fields',
        'conflicts' => '保存時にバージョンを選択します：:fields',
    ],

    'conflict' => [
        'heading' => ':name との変更を解決',
        'description' => '{1} あなたと :name がこのフィールドを変更しました。|[2,*] あなたと :name がこれらのフィールドを変更しました。',
        'modal' => ':name が異なる値を保存しました。あなたの内容を残すには再度保存、相手の内容を残すにはキャンセルしてください。',
        'mine' => '自分のものを残す',
        'theirs' => ':name のバージョンを使う',
        'submit' => '選択内容を保存',
        'stale' => 'レコードが再び変更されました。このダイアログを閉じてもう一度保存してください。',
    ],

    'discard' => [
        'heading' => '共有ドラフトを破棄しますか？',
        'description' => '編集可能なフィールドにある全員の未保存の変更が、最後に保存されたバージョンに戻ります。',
        'action' => 'ドラフトを破棄',
    ],

    'comments' => [
        'none' => 'まだコメントはありません。',
        'placeholder' => 'コメントを入力してください。@ で誰かをメンションできます。',
        'on' => '対象',
        'whole_record' => 'レコード全体',
        'post' => 'コメント',
        'resolve' => '解決済みにする',
        'reopen' => '再オープン',
        'resolved' => ':name が解決済みにしました',
        'resolved_heading' => '解決済み（:count）',
        'mentioned' => ':name が :record であなたをメンションしました',
        'view' => '表示',
    ],

    'panel' => [
        'label' => 'コメントと履歴',
        'heading' => 'コメントと履歴',
        'close' => '閉じる',
        'comments' => 'コメント',
        'history' => '履歴',
        'no_history' => 'まだ変更はありません。',
        'restore' => ':time のドラフトを復元',
        'restore_confirm' => '共有ドラフトを :time 時点の状態に全員分戻しますか？現在のドラフトは履歴に残ります。',
        'restored' => 'ドラフトを全員分復元しました',
        'reasons' => [
            'edit' => ':name が編集',
            'save' => ':name が保存',
            'before' => ':name が復元する前',
            'restore' => ':name が復元',
            'discard' => 'ドラフトが破棄される前',
        ],
    ],

    'debug' => [
        'label' => 'コラボレーションインスペクター',
        'heading' => 'コラボレーションインスペクター',
        'description' => 'このタブが同期している内容です。フィールドの内容は表示されません。',
        'close' => '閉じる',
    ],

    // Sent to the browser.
    'client' => [
        'connecting' => '接続中…',
        'synced' => 'すべての変更を共有しました',
        'syncing' => '共有中…',
        'unsaved' => 'ドラフトは未保存です',
        'offline' => 'オフライン — 再試行中',
        'stopped' => 'ライブ編集が停止しました — 変更は保存時に統合されます',
        'denied' => 'アクセス権がなくなりました',
        'deleted' => 'このレコードは削除されました',
        'busy_field' => ':name がこのフィールドを編集中です。変更は保存時に統合されます。',
        'locked_field' => ':name がこのフィールドを編集中です',
        'deleted_by' => ':name がこのレコードを削除しました',
        'copy' => '自分のテキストをコピー',
        'copied' => 'コピーしました',
        'restore' => '復元',
        'saved' => ':name が保存しました',
        'not_recovered' => 'リロード前の一部の未送信の変更は復元できませんでした',
        'pull' => '変更を取得',
        'discard' => '共有ドラフトを破棄',
        'people' => 'ここにいる人',
        'alone' => '他に誰もいません',
        'you' => 'あなた（別のタブ）',
        'idle' => '離席中',
        'in_field' => ':field にいます',
        'more' => '他 :count 人',
        'jump' => ':name に移動',
        'follow' => 'フォロー',
        'follow_title' => ':name がいるフィールドへ移動し続けます',
        'following' => ':name をフォロー中',
        'stop_following' => 'フォローを解除',
    ],
];
