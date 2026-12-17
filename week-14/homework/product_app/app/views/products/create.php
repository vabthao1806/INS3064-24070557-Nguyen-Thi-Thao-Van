<h1 class="h3 mb-3">Add New Product</h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card shadow-sm" style="max-width: 620px;">
    <div class="card-body">
        <form method="POST" action="index.php?route=/products/store" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label fw-semibold">Product Name *</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($old['name']) ?>">
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Price ($) *</label>
                    <input type="number" step="0.01" name="price" class="form-control"
                           value="<?= htmlspecialchars($old['price']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int)$cat['id'] ?>"
                                <?= (string)$old['category_id'] === (string)$cat['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Product Image (JPEG, PNG, GIF — Max 2MB)</label>
                <input type="file" name="image" accept="image/jpeg,image/png,image/gif" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" rows="3" class="form-control"><?= htmlspecialchars($old['description']) ?></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Save Product</button>
                <a href="index.php?route=/" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>