<div class="card p-5">
  <a href="<?= url('/admin/blog') ?>" class="text-sm text-slate-500">← Blog</a>
  <h2 class="text-lg font-bold mt-2"><?= $post['id']?'Edit post #'.$post['id']:'New post' ?></h2>
  <form method="post" class="mt-4 grid md:grid-cols-2 gap-4">
    <?= csrf_field() ?>
    <label class="md:col-span-2"><span class="text-sm font-medium">Title</span><input name="title" required value="<?= e($post['title']) ?>" class="w-full mt-1 px-3 py-2 border rounded-lg"></label>
    <label><span class="text-sm font-medium">Slug (optional, auto)</span><input name="slug" value="<?= e($post['slug']) ?>" class="w-full mt-1 px-3 py-2 border rounded-lg font-mono"></label>
    <label><span class="text-sm font-medium">Status</span>
      <select name="status" class="w-full mt-1 px-3 py-2 border rounded-lg">
        <option value="draft" <?= $post['status']==='draft'?'selected':'' ?>>Draft</option>
        <option value="published" <?= $post['status']==='published'?'selected':'' ?>>Published</option>
      </select>
    </label>
    <label class="md:col-span-2"><span class="text-sm font-medium">Excerpt</span><textarea name="excerpt" rows="2" class="w-full mt-1 px-3 py-2 border rounded-lg"><?= e($post['excerpt']) ?></textarea></label>
    <label><span class="text-sm font-medium">Meta title</span><input name="meta_title" value="<?= e($post['meta_title']) ?>" class="w-full mt-1 px-3 py-2 border rounded-lg"></label>
    <label><span class="text-sm font-medium">Meta description</span><input name="meta_description" value="<?= e($post['meta_description']) ?>" class="w-full mt-1 px-3 py-2 border rounded-lg"></label>
    <label class="md:col-span-2"><span class="text-sm font-medium">OG image URL</span><input name="og_image" value="<?= e($post['og_image']) ?>" class="w-full mt-1 px-3 py-2 border rounded-lg"></label>
    <div class="md:col-span-2 grid md:grid-cols-2 gap-4">
      <div>
        <span class="text-sm font-medium">Content (HTML allowed)</span>
        <textarea id="ct" name="content" rows="20" class="w-full mt-1 px-3 py-2 border rounded-lg font-mono text-xs"><?= e($post['content']) ?></textarea>
      </div>
      <div>
        <span class="text-sm font-medium">Live preview</span>
        <iframe id="prev" class="w-full mt-1 border rounded-lg" style="height:520px;background:#fff"></iframe>
      </div>
    </div>
    <div class="md:col-span-2"><button class="btn btn-primary">Save</button></div>
  </form>
</div>
<script>
const ct = document.getElementById('ct');
const prev = document.getElementById('prev');
function update(){ const html = '<style>body{font:14px/1.6 system-ui;padding:16px;}img,table{max-width:100%}</style>' + ct.value; prev.srcdoc = html; }
ct.addEventListener('input', update); update();
</script>
