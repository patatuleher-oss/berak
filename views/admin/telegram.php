<div class="card p-5">
  <h2 class="text-lg font-bold">Telegram alerts</h2>
  <?php if ($flash_info): ?><div class="bg-emerald-50 text-emerald-700 text-sm p-3 rounded mt-2"><?= e($flash_info) ?></div><?php endif; ?>
  <form method="post" class="mt-4 grid md:grid-cols-2 gap-4">
    <?= csrf_field() ?>
    <label><span class="text-sm font-medium">Bot Token</span><input name="tg_bot_token" value="<?= e(setting('tg_bot_token')) ?>" class="w-full mt-1 px-3 py-2 border rounded-lg"></label>
    <label><span class="text-sm font-medium">Chat ID</span><input name="tg_chat_id" value="<?= e(setting('tg_chat_id')) ?>" class="w-full mt-1 px-3 py-2 border rounded-lg"></label>
    <label><span class="text-sm font-medium">Admin username</span><input name="tg_admin_username" value="<?= e(setting('tg_admin_username')) ?>" class="w-full mt-1 px-3 py-2 border rounded-lg"></label>
    <label><span class="text-sm font-medium">Low-balance alert threshold (USD)</span><input name="balance_alert_threshold_usd" type="number" step="0.01" value="<?= e(setting('balance_alert_threshold_usd', 10)) ?>" class="w-full mt-1 px-3 py-2 border rounded-lg"></label>

    <div class="md:col-span-2">
      <div class="text-sm font-medium mb-2">Send alerts for:</div>
      <?php
      $alerts = ['user_register'=>'New user registers','user_deposit'=>'User makes a deposit','user_order'=>'User places an order','low_balance'=>'My provider balance below threshold','order_failed'=>'An order failed'];
      $enabled = json_decode((string) setting('tg_alerts'), true) ?: [];
      foreach ($alerts as $k => $lbl): ?>
        <label class="block mb-2 flex items-start gap-2">
          <input type="checkbox" name="alerts[]" value="<?= e($k) ?>" <?= in_array($k, $enabled)?'checked':'' ?>>
          <div class="flex-1">
            <div class="text-sm"><?= e($lbl) ?></div>
            <input name="tg_msg_<?= $k ?>" value="<?= e(setting("tg_msg_$k")) ?>" class="w-full mt-1 px-3 py-1 border rounded text-xs" placeholder="custom message (optional)">
          </div>
        </label>
      <?php endforeach; ?>
    </div>

    <div class="md:col-span-2"><button class="btn btn-primary">Save</button></div>
  </form>
</div>
