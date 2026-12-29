<?php

declare(strict_types=1);

return [
    'someone' => '某人',
    'busy' => '另一位用户正在保存此记录，请稍后再试。',
    'foreign_upload' => '有一张图片还在等待上传者保存，请先让对方保存。',

    'modes' => [
        'browsing' => '浏览中',
        'creating' => '创建中',
        'viewing' => '查看中',
        'editing' => '编辑中',
    ],

    'values' => [
        'empty' => '（空）',
        'yes' => '是',
        'no' => '否',
    ],

    'column' => [
        'label' => '记录中的协作者',
        'empty' => '没有其他人在此',
    ],

    'pull' => [
        'title' => '表单已更新',
        'taken' => '已更新：:fields',
        'conflicts' => '保存时需要选择版本：:fields',
    ],

    'conflict' => [
        'heading' => '与 :name 解决冲突',
        'description' => '{1} 你和 :name 修改了同一字段。|[2,*] 你和 :name 修改了这些字段。',
        'modal' => ':name 保存了不同的内容。再次保存将保留你的版本，取消则保留对方的版本。',
        'mine' => '保留我的版本',
        'theirs' => '使用 :name 的版本',
        'submit' => '保存我的选择',
        'stale' => '记录再次被修改，请关闭此对话框后重新保存。',
    ],

    'discard' => [
        'heading' => '放弃共享草稿？',
        'description' => '你可编辑字段中所有人尚未保存的更改都会还原为上次保存的版本。',
        'action' => '放弃草稿',
    ],

    'comments' => [
        'none' => '暂无评论。',
        'placeholder' => '输入评论，输入 @ 可提及他人。',
        'on' => '关于',
        'whole_record' => '整条记录',
        'post' => '评论',
        'resolve' => '标记为已解决',
        'reopen' => '重新打开',
        'resolved' => '由 :name 解决',
        'resolved_heading' => '已解决（:count）',
        'mentioned' => ':name 在「:record」中提到了你',
        'view' => '查看',
    ],

    'panel' => [
        'label' => '评论与历史记录',
        'heading' => '评论与历史记录',
        'close' => '关闭',
        'comments' => '评论',
        'history' => '历史记录',
        'no_history' => '目前还没有任何更改。',
        'restore' => '恢复 :time 的草稿',
        'restore_confirm' => '要为所有人将共享草稿恢复到 :time 的状态吗？当前草稿会保留在历史记录中。',
        'restored' => '已为所有人恢复草稿',
        'reasons' => [
            'edit' => '由 :name 编辑',
            'save' => '由 :name 保存',
            'before' => ':name 恢复前',
            'restore' => '由 :name 恢复',
            'discard' => '草稿被放弃前',
        ],
    ],

    'debug' => [
        'label' => '协作检查器',
        'heading' => '协作检查器',
        'description' => '此标签页正在同步的内容。字段内容不会显示。',
        'close' => '关闭',
    ],

    // Sent to the browser.
    'client' => [
        'connecting' => '连接中…',
        'synced' => '所有更改已共享',
        'syncing' => '共享中…',
        'unsaved' => '草稿未保存',
        'offline' => '离线 — 正在重试',
        'stopped' => '实时编辑已停止 — 更改将在保存时合并',
        'denied' => '你已没有访问权限',
        'deleted' => '此记录已被删除',
        'busy_field' => ':name 正在编辑此字段，更改将在保存时合并。',
        'locked_field' => ':name 正在编辑此字段',
        'deleted_by' => ':name 删除了此记录',
        'copy' => '复制我的内容',
        'copied' => '已复制',
        'restore' => '恢复',
        'saved' => ':name 已保存',
        'not_recovered' => '重新加载前部分未发送的更改无法恢复',
        'pull' => '获取更改',
        'discard' => '放弃共享草稿',
        'people' => '在此的人',
        'alone' => '没有其他人在此',
        'you' => '你（另一个标签页）',
        'idle' => '暂离',
        'in_field' => '位于 :field',
        'more' => '另有 :count 人',
        'jump' => '前往 :name',
        'follow' => '跟随',
        'follow_title' => '持续跳转到 :name 所在的字段',
        'following' => '正在跟随 :name',
        'stop_following' => '停止跟随',
    ],
];
