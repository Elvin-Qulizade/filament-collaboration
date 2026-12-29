<?php

declare(strict_types=1);

return [
    'someone' => '누군가',
    'busy' => '다른 사람이 이 레코드를 저장하는 중입니다. 잠시 후 다시 시도하세요.',
    'foreign_upload' => '이미지를 업로드한 사람이 아직 저장하지 않았습니다. 먼저 저장해 달라고 요청하세요.',

    'modes' => [
        'browsing' => '둘러보는 중',
        'creating' => '생성 중',
        'viewing' => '보는 중',
        'editing' => '편집 중',
    ],

    'values' => [
        'empty' => '(비어 있음)',
        'yes' => '예',
        'no' => '아니요',
    ],

    'column' => [
        'label' => '레코드에 있는 사람',
        'empty' => '여기에 아무도 없습니다',
    ],

    'pull' => [
        'title' => '양식이 업데이트됨',
        'taken' => '업데이트됨: :fields',
        'conflicts' => '저장할 때 버전을 선택합니다: :fields',
    ],

    'conflict' => [
        'heading' => ':name 님과의 변경 사항 해결',
        'description' => '{1} 당신과 :name 님이 이 필드를 변경했습니다.|[2,*] 당신과 :name 님이 이 필드들을 변경했습니다.',
        'modal' => ':name 님이 다른 값을 저장했습니다. 내 버전을 유지하려면 다시 저장하고, 상대방 버전을 유지하려면 취소하세요.',
        'mine' => '내 버전 유지',
        'theirs' => ':name 님의 버전 사용',
        'submit' => '선택 사항 저장',
        'stale' => '레코드가 다시 변경되었습니다. 이 대화상자를 닫고 다시 저장하세요.',
    ],

    'discard' => [
        'heading' => '공유 초안을 삭제할까요?',
        'description' => '편집 가능한 필드에서 모든 사람의 저장되지 않은 변경 사항이 마지막으로 저장된 버전으로 되돌아갑니다.',
        'action' => '초안 삭제',
    ],

    'comments' => [
        'none' => '아직 댓글이 없습니다.',
        'placeholder' => '댓글을 작성하세요. @를 입력해 누군가를 멘션하세요.',
        'on' => '대상',
        'whole_record' => '전체 레코드',
        'post' => '댓글 달기',
        'resolve' => '해결됨으로 표시',
        'reopen' => '다시 열기',
        'resolved' => ':name 님이 해결함',
        'resolved_heading' => '해결됨 (:count)',
        'mentioned' => ':name 님이 :record 에서 당신을 멘션했습니다',
        'view' => '보기',
    ],

    'panel' => [
        'label' => '댓글 및 기록',
        'heading' => '댓글 및 기록',
        'close' => '닫기',
        'comments' => '댓글',
        'history' => '기록',
        'no_history' => '아직 변경된 내용이 없습니다.',
        'restore' => ':time 시점의 초안 복원',
        'restore_confirm' => '공유 초안을 모두를 위해 :time 시점 상태로 복원할까요? 현재 초안은 기록에 보관됩니다.',
        'restored' => '모두를 위해 초안이 복원되었습니다',
        'reasons' => [
            'edit' => ':name 님이 편집함',
            'save' => ':name 님이 저장함',
            'before' => ':name 님이 복원하기 전',
            'restore' => ':name 님이 복원함',
            'discard' => '초안이 삭제되기 전',
        ],
    ],

    'debug' => [
        'label' => '협업 검사기',
        'heading' => '협업 검사기',
        'description' => '이 탭이 동기화하는 내용입니다. 필드 내용은 절대 표시되지 않습니다.',
        'close' => '닫기',
    ],

    // Sent to the browser.
    'client' => [
        'connecting' => '연결 중…',
        'synced' => '모든 변경 사항이 공유됨',
        'syncing' => '공유 중…',
        'unsaved' => '초안이 저장되지 않음',
        'offline' => '오프라인 — 재시도 중',
        'stopped' => '실시간 편집이 중지됨 — 저장 시 변경 사항이 병합됩니다',
        'denied' => '더 이상 접근 권한이 없습니다',
        'deleted' => '이 레코드는 삭제되었습니다',
        'busy_field' => ':name 님이 이 필드를 편집 중입니다. 저장 시 변경 사항이 병합됩니다.',
        'locked_field' => ':name 님이 이 필드를 편집 중입니다',
        'deleted_by' => ':name 님이 이 레코드를 삭제했습니다',
        'copy' => '내 텍스트 복사',
        'copied' => '복사됨',
        'restore' => '복원',
        'saved' => ':name 님이 저장함',
        'not_recovered' => '다시 로드하기 전의 일부 전송되지 않은 변경 사항을 복구할 수 없습니다',
        'pull' => '변경 사항 가져오기',
        'discard' => '공유 초안 삭제',
        'people' => '여기 있는 사람',
        'alone' => '여기에 아무도 없습니다',
        'you' => '나, 다른 탭',
        'idle' => '자리 비움',
        'in_field' => ':field 에 있음',
        'more' => ':count 명 더',
        'jump' => ':name 님에게 이동',
        'follow' => '팔로우',
        'follow_title' => ':name 님이 있는 필드로 계속 이동',
        'following' => ':name 님을 팔로우 중',
        'stop_following' => '팔로우 중지',
    ],
];
