<h1 class="h3 mb-3">Add New Category</h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card shadow-sm" style="max-width: 560px;">
    <div class="card-body">
        <form method="POST" action="index.php?route=/categories/store">
            <div class="mb-3">
                <label class="form-label fw-semibold">Category Name *</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($old['name']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" rows="3" class="form-control"><?= htmlspecialchars($old['description']) ?></textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Save Category</button>
                <a href="index.php?route=/categories" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>