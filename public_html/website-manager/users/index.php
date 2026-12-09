<?php
require __DIR__ . '/../includes/bootstrap.php';
$me = cms_require_login();
require_can('users', 'view');
$users = db_all('SELECT u.*, r.name AS role FROM cms_users u JOIN cms_roles r ON r.id = u.role_id ORDER BY u.status = "disabled", u.name');
$roles = db_all('SELECT id, name, description FROM cms_roles ORDER BY id');
$roleOpts = [];
foreach ($roles as $r) {
    $roleOpts[(string) $r['id']] = $r['name'];
}
$once = $_SESSION['cms_token_once'] ?? null;
unset($_SESSION['cms_token_once']);
$canEdit = can('users', 'edit');
$labels = ['view' => 'View', 'create' => 'Create', 'edit' => 'Edit', 'publish' => 'Publish', 'delete' => 'Delete'];
$moduleNames = ['dashboard' => 'Dashboard', 'products' => 'Products', 'solutions' => 'Solutions', 'blogs' => 'Blogs & comments', 'downloads' => 'Downloads', 'reviews' => 'Reviews', 'media' => 'Media Library', 'analytics' => 'Analytics', 'trash' => 'Recycle Bin', 'activity' => 'Activity Log'];

cms_header(['title' => 'User Management', 'section' => 'users', 'crumbs' => [['Administration', null], ['User Management', null]]]);
echo page_head('User Management', 'CMS accounts are separate from the employee portal and customer sign-in. There is no public registration.',
    $canEdit ? btn('Invite user', ['variant' => 'primary', 'icon' => 'plus', 'attrs' => 'data-modal-open="modal-user-0"']) : '');
if ($once): ?>
  <div class="alert alert-info token-box" role="status">
    <?= icon('key') ?>
    <div class="grow">
      <strong><?= $once['purpose'] === 'invite' ? 'Invitation link' : 'Password reset link' ?> for <?= e($once['name']) ?></strong>
      <p class="small"><?= $once['sent'] ? 'It was also emailed to them.' : 'Email sending is not configured, so send this link to them yourself.' ?> It works once and expires in <?= (int) $once['hours'] ?> hour<?= (int) $once['hours'] === 1 ? '' : 's' ?>. It is shown only now.</p>
      <div class="row"><code class="grow" style="word-break:break-all"><?= e($once['link']) ?></code><?= btn('Copy', ['size' => 'sm', 'icon' => 'copy', 'attrs' => 'data-copy="' . e($once['link']) . '"']) ?></div>
    </div>
  </div>
<?php endif; ?>
<div class="tabs" data-tabs data-hash role="tablist">
  <button type="button" role="tab" class="is-active" data-tab="tab-users">Users <span class="count"><?= count($users) ?></span></button>
  <button type="button" role="tab" data-tab="tab-roles">Roles & permissions</button>
</div>
<div class="tab-panel is-active" id="tab-users">
  <section class="card">
    <?= table_toolbar('users-table', ['role' => ['All roles', array_values($roleOpts)]], 'Search users…') ?>
    <div class="table-wrap">
      <table class="table table-cards" id="users-table">
        <thead><tr><th class="sortable">User</th><th class="sortable">Role</th><th>Status</th><th class="sortable">Last sign-in</th><th class="col-actions"></th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): $uid = (int) $u['id']; $isSuper = (int) $u['role_id'] === CMS_SUPER_ADMIN_ROLE; ?>
          <tr>
            <td><div class="cell-main"><span class="avatar<?= $isSuper ? ' avatar-brand' : '' ?>"><?= e(mb_strtoupper(implode('', array_map(static fn($w) => mb_substr($w, 0, 1), array_slice(preg_split('/\s+/', trim($u['name'])), -2))))) ?></span><span><strong><?= e($u['name']) ?><?= $uid === $me['id'] ? ' <span class="muted small">(you)</span>' : '' ?></strong><small><?= e($u['email']) ?><?= $u['username'] ? ' · ' . e($u['username']) : '' ?></small></span></div></td>
            <td data-label="Role" data-col="role"><span class="chip<?= $isSuper ? ' chip-brand' : '' ?>"><?= e($u['role']) ?></span></td>
            <td data-label="Status"><?= status_badge($u['status']) ?></td>
            <td data-label="Last sign-in" class="nowrap"><?= e(fmt_date($u['last_login_at'])) ?></td>
            <td class="col-actions"><?php if ($canEdit):
                $items = [['Edit user', 'edit', 'data-modal-open="modal-user-' . $uid . '"']];
                if ($u['status'] !== 'disabled') {
                    $items[] = [$u['status'] === 'invited' ? 'New invitation link' : 'Password reset link', 'key', 'data-user-do="reset" data-id="' . $uid . '"'];
                    $items[] = ['Sign out all sessions', 'logout', 'data-user-do="signout" data-id="' . $uid . '"'];
                }
                if ($uid !== $me['id']) {
                    $items[] = '-';
                    $items[] = $u['status'] === 'disabled'
                        ? ['Enable account', 'check', 'data-user-do="enable" data-id="' . $uid . '"']
                        : ['Disable account', 'lock', 'data-user-do="disable" data-id="' . $uid . '" data-confirm="delete" data-confirm-title="Disable ' . e($u['name']) . '?" data-confirm-body="They are signed out everywhere and cannot sign in until the account is enabled again. Their content and history are kept." data-confirm-ok="Disable account"'];
                }
                echo row_menu($items);
            endif; ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>
<div class="tab-panel" id="tab-roles">
  <div class="role-cards" style="margin-bottom:16px">
    <?php foreach ($roles as $r): ?><div class="role-card"><strong><?= icon('shield') ?><?= e($r['name']) ?></strong><p><?= e($r['description']) ?></p></div><?php endforeach; ?>
  </div>
  <form class="card" method="post" action="<?= e(url('users/action')) ?>">
    <?= csrf_field() ?><input type="hidden" name="do" value="permissions">
    <header class="card-h"><div><h2>Module permissions</h2><p>Permissions are checked on the server for every page and action. User Management, Settings and permanent delete are always Super Admin only.</p></div>
      <select class="select select-sm" id="perm-role" aria-label="Role"><?php foreach ($roles as $r): ?><option value="<?= (int) $r['id'] ?>"<?= (int) $r['id'] === 2 ? ' selected' : '' ?>><?= e($r['name']) ?></option><?php endforeach; ?></select></header>
    <?php foreach ($roles as $r): $rid = (int) $r['id']; $granted = cms_permissions_for_role($rid); ?>
    <div class="table-wrap perm-panel" data-role="<?= $rid ?>"<?= $rid !== 2 ? ' hidden' : '' ?>>
      <table class="table perm">
        <thead><tr><th>Module</th><?php foreach ($labels as $l): ?><th><?= e($l) ?></th><?php endforeach; ?></tr></thead>
        <tbody>
        <?php foreach (CMS_MODULES as $module => $actions): if (!isset($moduleNames[$module])) { continue; } ?>
          <tr><td><strong><?= e($moduleNames[$module]) ?></strong></td>
          <?php foreach (array_keys($labels) as $a): ?>
            <td><?php if (in_array($a, $actions, true)): $on = $rid === CMS_SUPER_ADMIN_ROLE || isset($granted[$module . '.' . $a]); ?>
              <input type="checkbox" class="check" name="perm[<?= $rid ?>][<?= e($module) ?>][<?= e($a) ?>]" value="1"<?= $on ? ' checked' : '' ?><?= $rid === CMS_SUPER_ADMIN_ROLE || !$canEdit ? ' disabled' : '' ?> aria-label="<?= e($r['name'] . ' ' . $labels[$a] . ' ' . $moduleNames[$module]) ?>">
            <?php else: ?><span class="muted">—</span><?php endif; ?></td>
          <?php endforeach; ?></tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endforeach; ?>
    <div class="card-f row"><span class="muted small grow">Super Admin always has full access. “Delete” moves items to the Recycle Bin and restores them.</span><?= $canEdit ? btn('Save permissions', ['variant' => 'primary', 'type' => 'submit']) : '' ?></div>
  </form>
</div>

<?php if ($canEdit):
    foreach (array_merge([['id' => 0, 'name' => '', 'email' => '', 'username' => '', 'role_id' => 3]], $users) as $u): $uid = (int) $u['id']; ?>
<div class="modal" id="modal-user-<?= $uid ?>" role="dialog" aria-modal="true" aria-labelledby="user-title-<?= $uid ?>" hidden>
  <div class="modal-box">
    <div class="modal-head"><h2 id="user-title-<?= $uid ?>"><?= $uid ? 'Edit ' . e($u['name']) : 'Invite user' ?></h2><button type="button" class="btn btn-ghost btn-icon" data-modal-close aria-label="Close"><?= icon('x') ?></button></div>
    <form class="form-grid" method="post" action="<?= e(url('users/action')) ?>">
      <?= csrf_field() ?><input type="hidden" name="do" value="<?= $uid ? 'update' : 'invite' ?>"><input type="hidden" name="id" value="<?= $uid ?>">
      <?= field('Full name', 'name', $u['name'], ['required' => true, 'max' => 120, 'error_key' => '-']) ?>
      <?= field('Email', 'email', $u['email'], ['type' => 'email', 'required' => true, 'max' => 254, 'error_key' => '-']) ?>
      <?= field('Username (optional)', 'username', (string) $u['username'], ['max' => 60, 'error_key' => '-', 'help' => 'Can be used instead of the email to sign in.']) ?>
      <?= field('Role', 'role_id', (string) $u['role_id'], ['type' => 'select', 'options' => $roleOpts, 'keyed' => true, 'error_key' => '-']) ?>
      <p class="field-wide small muted"><?= $uid ? 'Changing the role signs the user out so the new permissions apply at their next sign-in.' : 'The user gets a one-time link to set their own password. Administrators never see or choose another user\'s password.' ?></p>
      <div class="modal-actions field-wide" style="margin-top:0"><button type="button" class="btn btn-secondary" data-modal-close>Cancel</button><button type="submit" class="btn btn-primary"><?= $uid ? 'Save user' : 'Create invitation' ?></button></div>
    </form>
  </div>
</div>
<?php endforeach; endif; ?>
<form method="post" action="<?= e(url('users/action')) ?>" id="user-form" hidden><?= csrf_field() ?><input type="hidden" name="do"><input type="hidden" name="id"></form>
<?php cms_footer();
