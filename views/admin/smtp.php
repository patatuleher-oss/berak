<div class="card p-5">
  <h2 class="text-lg font-bold">SMTP for password reset / notifications</h2>
  <?php if ($flash_info): ?><div class="bg-emerald-50 text-emerald-700 text-sm p-3 rounded mt-2"><?= e($flash_info) ?></div><?php endif; ?>
  <form method="post" class="mt-4 grid md:grid-cols-2 gap-4">
    <?= csrf_field() ?>
    <label><span class="text-sm font-medium">Host</span><input name="smtp_host" value="<?= e(setting('smtp_host')) ?>" class="w-full mt-1 px-3 py-2 border rounded-lg"></label>
    <label><span class="text-sm font-medium">Port</span><input name="smtp_port" value="<?= e(setting('smtp_port', 587)) ?>" class="w-full mt-1 px-3 py-2 border rounded-lg"></label>
    <label><span class="text-sm font-medium">User</span><input name="smtp_user" value="<?= e(setting('smtp_user')) ?>" class="w-full mt-1 px-3 py-2 border rounded-lg"></label>
    <label><span class="text-sm font-medium">Password</span><input type="password" name="smtp_pass" value="<?= e(setting('smtp_pass')) ?>" class="w-full mt-1 px-3 py-2 border rounded-lg"></label>
    <label><span class="text-sm font-medium">From email</span><input name="smtp_from" value="<?= e(setting('smtp_from')) ?>" class="w-full mt-1 px-3 py-2 border rounded-lg"></label>
    <label><span class="text-sm font-medium">From name</span><input name="smtp_from_name" value="<?= e(setting('smtp_from_name')) ?>" class="w-full mt-1 px-3 py-2 border rounded-lg"></label>
    <label><span class="text-sm font-medium">Encryption</span>
      <select name="smtp_secure" class="w-full mt-1 px-3 py-2 border rounded-lg">
        <option value="tls" <?= setting('smtp_secure')==='tls'?'selected':'' ?>>TLS</option>
        <option value="ssl" <?= setting('smtp_secure')==='ssl'?'selected':'' ?>>SSL</option>
        <option value="" <?= setting('smtp_secure')===''?'selected':'' ?>>None</option>
      </select>
    </label>
    <div class="md:col-span-2"><button class="btn btn-primary">Save</button></div>
  </form>
</div>
