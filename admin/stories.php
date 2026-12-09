<?php
declare(strict_types=1);

require_once __DIR__ . '/_layout.php';

$e = [Security::class, 'e'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (Security::verifyCsrf($_POST['csrf_token'] ?? null)) {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0 && StoriesRepo::delete($id)) {
            $msg = 'Travel story deleted successfully.';
        }
    }
}

$stories = StoriesRepo::all(false);
$csrf = Security::csrfToken();

admin_render_header('Manage Blog Posts & Travel Stories', 'stories');
?>

<?php if ($msg !== ''): ?>
<div class="alert alert-success small"><?= $e($msg) ?></div>
<?php endif; ?>

<div class="admin-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="small text-muted mb-0">Publish field notes, Zanzibar guides, and travel stories. Uploaded images are automatically compressed &le; 250 KB.</p>
        <a href="<?= $e(app_url('admin/story_edit.php')) ?>" class="btn-ochre"><i class="fa fa-plus"></i> Write New Story</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-sm mb-0">
            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Title &amp; Slug</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stories as $st): ?>
                <tr>
                    <td><img src="<?= $e(app_asset($st['image_path'])) ?>" alt="" style="width:64px;height:44px;object-fit:cover;border-radius:3px;"></td>
                    <td>
                        <div class="font-weight-bold"><?= $e($st['title']) ?></div>
                        <div class="small text-muted">
                            /stories/<?= $e($st['slug']) ?>/
                            <?php if (!empty($st['primary_keyword'])): ?>
                                &bull; KW: <code><?= $e($st['primary_keyword']) ?></code>
                            <?php endif; ?>
                            &bull; Title: <?= mb_strlen((string)$st['meta_title']) ?>/60, Desc: <?= mb_strlen((string)$st['meta_description']) ?>/160
                        </div>
                    </td>
                    <td class="small"><?= $e($st['category']) ?></td>
                    <td>
                        <span class="badge badge-<?= (int)$st['is_published'] === 1 ? 'success' : 'secondary' ?>">
                            <?= (int)$st['is_published'] === 1 ? 'Published' : 'Draft' ?>
                        </span>
                    </td>
                    <td>
                        <div class="d-flex" style="gap:6px;">
                            <a href="<?= $e(app_url('admin/story_edit.php?id=' . (int)$st['id'])) ?>" class="btn btn-sm btn-outline-dark">Edit</a>
                            <form method="post" class="mb-0" onsubmit="return confirm('Delete this story permanently?');">
                                <input type="hidden" name="csrf_token" value="<?= $e($csrf) ?>">
                                <input type="hidden" name="id" value="<?= (int)$st['id'] ?>">
                                <input type="hidden" name="action" value="delete">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                            <a href="<?= $e(app_url('stories/' . $st['slug'] . '/')) ?>" target="_blank" class="btn btn-sm btn-link text-muted"><i class="fa fa-external-link"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php admin_render_footer(); ?>
