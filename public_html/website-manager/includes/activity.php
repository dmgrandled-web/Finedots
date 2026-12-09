<?php
/** Activity log. Never pass passwords, tokens, keys or file contents in $summary. */

function activity_log(string $action, ?string $type, ?int $id, string $summary, ?int $userId = null, ?string $userName = null): void
{
    try {
        $u = $userId === null ? cms_user() : null;
        db_exec(
            'INSERT INTO cms_activity_log (user_id, user_name, action, content_type, content_id, summary, ip) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$userId ?? ($u['id'] ?? null), mb_substr($userName ?? ($u['name'] ?? 'System'), 0, 120), $action, $type, $id, mb_substr($summary, 0, 500), client_ip()]
        );
    } catch (Throwable $e) {
        error_log('FineDots CMS: activity log write failed: ' . get_class($e));
    }
}

const CMS_ACTIVITY_ICONS = [
    'published' => 'send', 'edited' => 'edit', 'created' => 'plus', 'deleted' => 'trash', 'purged' => 'trash',
    'uploaded' => 'upload', 'login' => 'lock', 'login_failed' => 'alert', 'logout' => 'logout', 'hidden' => 'eye-off',
    'restored' => 'restore', 'permissions' => 'shield', 'user' => 'user', 'settings' => 'settings',
    'reordered' => 'arrow-up-down', 'submitted' => 'send', 'comment' => 'message', 'media' => 'image', 'password' => 'key',
];
