<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
$perms = demo_permissions();
$actions = ['View', 'Create', 'Edit', 'Publish', 'Delete', 'Permanent delete'];
cms_header(['title' => 'User Management', 'section' => 'users', 'crumbs' => [['Administration', null], ['User Management', null]]]);
echo page_head('User Management', 'CMS accounts are separate from the employee portal and customer sign-in. There is no public registration.',
    btn('Add user', ['variant' => 'primary', 'icon' => 'plus', 'attrs' => 'data-modal-open="modal-user"']));
echo demo_note('Demo users. In Phase 2 the first Super Admin is created with a one-time setup command; there is no default password.');
?>
<div class="tabs" data-tabs data-hash role="tablist">
  <button type="button" role="tab" class="is-active" data-tab="tab-users">Users <span class="count"><?= count(demo_users()) ?></span></button>
  <button type="button" role="tab" data-tab="tab-roles">Roles & permissions</button>
</div>
<div class="tab-panel is-active" id="tab-users">
  <section class="card">
    <?= table_toolbar('users-table', ['role' => ['All roles', array_keys(demo_roles())]], 'Search users…') ?>
    <div class="table-wrap">
      <table class="table table-cards" id="users-table">
        <thead><tr><th class="sortable">User</th><th class="sortable">Role</th><th>Status</th><th class="sortable">Last sign-in</th><th class="col-actions"></th></tr></thead>
        <tbody>
        <?php foreach (demo_users() as $u): ?>
          <tr>
            <td><div class="cell-main"><span class="avatar<?= $u['role'] === 'Super Admin' ? ' avatar-brand' : '' ?>"><?= e(implode('', array_map(static fn($w) => $w[0], array_slice(explode(' ', $u['name']), -2)))) ?></span><span><strong><?= e($u['name']) ?></strong><small><?= e($u['email']) ?></small></span></div></td>
            <td data-label="Role" data-col="role"><span class="chip<?= $u['role'] === 'Super Admin' ? ' chip-brand' : '' ?>"><?= e($u['role']) ?></span></td>
            <td data-label="Status"><?= status_badge($u['status']) ?></td>
            <td data-label="Last sign-in" class="nowrap"><?= e(fmt_date($u['last'])) ?></td>
            <td class="col-actions"><?= row_menu([['Edit user', 'edit', 'data-modal-open="modal-user"'], ['Send password reset', 'key', demo_attr('Send password reset')], ['Sign out all sessions', 'logout', demo_attr('Sign out all sessions')], [$u['status'] === 'active' ? 'Disable account' : 'Enable account', $u['status'] === 'active' ? 'lock' : 'check', demo_attr('Change account status')]]) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>
<div class="tab-panel" id="tab-roles">
  <div class="role-cards" style="margin-bottom:16px">
    <?php foreach (demo_roles() as $role => $desc): ?><div class="role-card"><strong><?= icon('shield') ?><?= e($role) ?></strong><p><?= e($desc) ?></p></div><?php endforeach; ?>
  </div>
  <section class="card">
    <header class="card-h"><div><h2>Module permissions</h2><p>Super Admins can adjust what each role can do per module. Permissions are enforced on the server for every action.</p></div>
      <select class="select select-sm" id="perm-role" aria-label="Role"><?php foreach (array_keys(demo_roles()) as $r): ?><option><?= e($r) ?></option><?php endforeach; ?></select></header>
    <?php foreach (array_keys(demo_roles()) as $ri => $role): ?>
    <div class="table-wrap perm-panel" data-role="<?= e($role) ?>"<?= $ri ? ' hidden' : '' ?>>
      <table class="table perm">
        <thead><tr><th>Module</th><?php foreach ($actions as $a): ?><th><?= e($a) ?></th><?php endforeach; ?></tr></thead>
        <tbody>
        <?php foreach ($perms as $module => $byRole): ?>
          <tr><td><strong><?= e($module) ?></strong></td>
          <?php foreach ($byRole[$role] as $ai => $allowed): ?>
            <td><input type="checkbox" class="check" <?= $allowed ? 'checked' : '' ?> <?= $role === 'Super Admin' ? 'disabled' : '' ?> aria-label="<?= e($role . ' ' . $actions[$ai] . ' ' . $module) ?>"></td>
          <?php endforeach; ?></tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endforeach; ?>
    <div class="card-f row"><span class="muted small grow">Super Admin always has full access.</span><?= btn('Save permissions', ['variant' => 'primary', 'attrs' => demo_attr('Save permissions')]) ?></div>
  </section>
</div>

<div class="modal" id="modal-user" role="dialog" aria-modal="true" aria-labelledby="user-title" hidden>
  <div class="modal-box">
    <div class="modal-head"><h2 id="user-title">Add user</h2><button type="button" class="btn btn-ghost btn-icon" data-modal-close aria-label="Close"><?= icon('x') ?></button></div>
    <form class="form-grid" data-demo-form="Add user">
      <?= field('Full name', 'name', '', ['required' => true]) ?>
      <?= field('Email', 'email', '', ['type' => 'email', 'required' => true]) ?>
      <?= field('Username', 'username', '') ?>
      <?= field('Role', 'role', 'Content Editor', ['type' => 'select', 'options' => array_keys(demo_roles())]) ?>
      <p class="field-wide small muted">The user receives a one-time link to set their own password. Administrators never see or choose another user's password.</p>
      <div class="modal-actions field-wide" style="margin-top:0"><button type="button" class="btn btn-secondary" data-modal-close>Cancel</button><button type="submit" class="btn btn-primary">Send invitation</button></div>
    </form>
  </div>
</div>
<?php cms_footer();
