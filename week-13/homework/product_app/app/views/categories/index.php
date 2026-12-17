<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h1 class="h3 mb-0">Categories Management</h1>
    <a href="index.php?route=/categories/create" class="btn btn-primary">+ Add Category</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Description</th>
                    <th>Products Count</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categories)): ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted">No categories found.</td></tr>
                <?php else: ?>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td><?= (int)$cat['id'] ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($cat['name']) ?></td>
                            <td><?= htmlspecialchars($cat['description'] ?? '') ?></td>
                            <td><span class="badge bg-secondary"><?= (int)$cat['product_count'] ?></span></td>
                            <td class="text-end text-nowrap">
                                <a href="index.php?route=/categories/edit&id=<?= (int)$cat['id'] ?>"
                                   class="btn btn-sm btn-warning">Edit</a>
                                <a href="index.php?route=/categories/delete&id=<?= (int)$cat['id'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Delete this category? Linked products will become Uncategorized.');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>