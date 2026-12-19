<?php
/** User management actions. Super Admin only (enforced by can('users', ...)). */
require dirname(__DIR__) . '/includes/bootstrap.php';
$me = cms_require_login();
require_post_csrf();
require_can('users', 'edit');

$do = (string) ($_POST['do'] ?? '');
$back = url('users/index');

/** One-time link shown to the admin once (and emailed when mail is configured). */
function users_issue_link(array $user, string $purpose): void
{
    $ttl = $purpose === 'invite' ? 72 * 60 : 60;
    $token = cms_create_token((int) $user['id'], $purpose, $ttl);
    $link = cms_absolute_url(url('set-password', ['token' => $token]));
    $subject = $purpose === 'invite' ? 'Your FineDots WMS account' : 'Reset your FineDots WMS password';
    $body = ($purpose === 'invite'
        ? "Hello {$user['name']},\n\nAn account was created for you on the FineDots Website Management System (WMS). Set your password within 72 hours using this link:\n\n"
        : "Hello {$user['name']},\n\nUse this link within 60 minutes to set a new password for the FineDots Website Management System (WMS):\n\n")
        . $link . "\n\nIf you did not expect this email, you can ignore it.\n";
    $sent = cms_send_mail((string) $user['email'], $subject, $body);
    $_SESSION['cms_token_once'] = ['name' => $user['name'], 'link' => $link, 'sent' => $sent, 'purpose' => $purpose, 'hours' => $ttl / 60];
}

function users_active_super_admins(): int
{
    return (int) db_val("SELECT COUNT(*) FROM cms_users WHERE role_id = ? AND status = 'active'", [CMS_SUPER_ADMIN_ROLE]);
}

if ($do === 'permissions') {
    $matrix = (array) ($_POST['perm'] ?? []);
    $roles = db_all('SELECT id, name FROM cms_roles WHERE id <> ?', [CMS_SUPER_ADMIN_ROLE]);
    db_tx(static function () use ($roles, $matrix) {
        foreach ($roles as $r) {
            $rid = (int) $r['id'];
            db_exec('DELETE FROM cms_permissions WHERE role_id = ?', [$rid]);
            foreach (CMS_MODULES as $module => $actions) {
                if (in_array($module, ['users', 'settings'], true)) {
                    continue; // Super Admin only
                }
                foreach ($actions as $action) {
                    if (!empty($matrix[$rid][$module][$action])) {
                        db_exec('INSERT INTO cms_permissions (role_id, module, action) VALUES (?, ?, ?)', [$rid, $module, $action]);
                    }
                }
            }
        }
    });
    activity_log('permissions', null, null, 'Updated role permissions');
    flash('Permissions saved. They apply to every signed-in user immediately.');
    redirect($back . '#tab-roles');
}

if ($do === 'invite' || $do === 'update') {
    $id = (int) ($_POST['id'] ?? 0);
    $name = clean_text((string) ($_POST['name'] ?? ''), 120);
    $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
    $username = mb_strtolower(trim((string) ($_POST['username'] ?? '')));
    $roleId = (int) ($_POST['role_id'] ?? 0);
    $errors = [];
    if ($name === '') {
        $errors[] = 'Full name is required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        $errors[] = 'Enter a valid email address.';
    }
    if ($username !== '' && !preg_match('/^[a-z0-9._-]{3,60}$/', $username)) {
        $errors[] = 'Usernames use 3–60 lowercase letters, numbers, dots, dashes or underscores.';
    }
    if (!db_val('SELECT id FROM cms_roles WHERE id = ?', [$roleId])) {
        $errors[] = 'Choose a role.';
    }
    if (db_val('SELECT id FROM cms_users WHERE LOWER(email) = ? AND id <> ?', [$email, $id])) {
        $errors[] = 'Another user already has this email address.';
    }
    if ($username !== '' && db_val('SELECT id FROM cms_users WHERE LOWER(username) = ? AND id <> ?', [$username, $id])) {
        $errors[] = 'Another user already has this username.';
    }
    if ($do === 'update') {
        $u = db_one('SELECT * FROM cms_users WHERE id = ?', [$id]);
        if (!$u) {
            $errors[] = 'That user no longer exists.';
        } elseif ((int) $u['role_id'] === CMS_SUPER_ADMIN_ROLE && $roleId !== CMS_SUPER_ADMIN_ROLE && $u['status'] === 'active' && users_active_super_admins() <= 1) {
            $errors[] = 'There must always be at least one active Super Admin.';
        }
    }
    if ($errors) {
        flash("Not saved:\n• " . implode("\n• ", $errors), 'error');
        redirect($back);
    }
    if ($do === 'invite') {
        db_exec("INSERT INTO cms_users (name, email, username, role_id, status, created_by) VALUES (?, ?, ?, ?, 'invited', ?)",
            [$name, $email, $username !== '' ? $username : null, $roleId, $me['id']]);
        $newId = (int) cms_db()->lastInsertId();
        activity_log('user', 'user', $newId, 'Invited ' . $name . ' as ' . db_val('SELECT name FROM cms_roles WHERE id = ?', [$roleId]));
        users_issue_link(['id' => $newId, 'name' => $name, 'email' => $email], 'invite');
        flash('User invited.');
    } else {
        $roleChanged = (int) $u['role_id'] !== $roleId;
        db_exec('UPDATE cms_users SET name = ?, email = ?, username = ?, role_id = ?' . ($roleChanged ? ', session_version = session_version + 1' : '') . ' WHERE id = ?',
            [$name, $email, $username !== '' ? $username : null, $roleId, $id]);
        if ($roleChanged && $id === $me['id']) {
            $_SESSION['cms_sv'] = (int) db_val('SELECT session_version FROM cms_users WHERE id = ?', [$id]);
        }
        activity_log('user', 'user', $id, 'Updated user ' . $name . ($roleChanged ? ' (role changed)' : ''));
        flash('User saved.' . ($roleChanged && $id !== $me['id'] ? ' They were signed out so the new role applies.' : ''));
    }
    redirect($back);
}

$id = (int) ($_POST['id'] ?? 0);
$u = db_one('SELECT * FROM cms_users WHERE id = ?', [$id]);
if (!$u) {
    flash('That user no longer exists.', 'error');
    redirect($back);
}
switch ($do) {
    case 'reset':
        if ($u['status'] === 'disabled') {
            flash('Enable the account before sending a password link.', 'error');
            break;
        }
        users_issue_link($u, $u['status'] === 'invited' ? 'invite' : 'reset');
        activity_log('user', 'user', $id, ($u['status'] === 'invited' ? 'Re-issued invitation for ' : 'Issued a password reset link for ') . $u['name']);
        break;
    case 'disable':
        if ($id === $me['id']) {
            flash('You cannot disable your own account.', 'error');
            break;
        }
        if ((int) $u['role_id'] === CMS_SUPER_ADMIN_ROLE && $u['status'] === 'active' && users_active_super_admins() <= 1) {
            flash('There must always be at least one active Super Admin.', 'error');
            break;
        }
        db_exec("UPDATE cms_users SET status = 'disabled', session_version = session_version + 1 WHERE id = ?", [$id]);
        db_exec('UPDATE cms_user_tokens SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL', [$id]);
        activity_log('user', 'user', $id, 'Disabled ' . $u['name']);
        flash($u['name'] . ' can no longer sign in and was signed out everywhere.');
        break;
    case 'enable':
        $status = $u['password_hash'] ? 'active' : 'invited';
        db_exec('UPDATE cms_users SET status = ? WHERE id = ?', [$status, $id]);
        activity_log('user', 'user', $id, 'Enabled ' . $u['name']);
        flash($u['name'] . ' was enabled.' . ($status === 'invited' ? ' They still need to set a password: send them a new invitation link.' : ''));
        break;
    case 'signout':
        db_exec('UPDATE cms_users SET session_version = session_version + 1 WHERE id = ?', [$id]);
        if ($id === $me['id']) {
            activity_log('logout', 'user', $id, 'Signed out of all sessions');
            cms_end_session('You were signed out of all sessions.');
            redirect(url('login'));
        }
        activity_log('user', 'user', $id, 'Signed ' . $u['name'] . ' out of all sessions');
        flash($u['name'] . ' was signed out of all sessions.');
        break;
    default:
        flash('Unknown action.', 'error');
}
redirect($back);
