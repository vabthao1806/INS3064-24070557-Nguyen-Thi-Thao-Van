<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h3 mb-0">Products Catalog</h1>
        <small class="text-muted">Showing <?= count($products) ?> of <?= (int)$totalItems ?> products</small>
    </div>
    <a href="index.php?route=/products/create" class="btn btn-primary">+ Add Product</a>
</div>

<!-- Search & Filter Form (Sticky) -->
<form method="GET" action="index.php" class="card card-body shadow-sm mb-4">
    <input type="hidden" name="route" value="/">
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label small fw-semibold mb-1">Search by Product Name</label>
            <input type="text" name="search" class="form-control" placeholder="Enter keyword..."
                   value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold mb-1">Filter by Category</label>
            <select name="category_id" class="form-select">
                <option value="0">-- All Categories --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>" <?= $categoryId === (int)$cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-dark flex-grow-1">Search / Filter</button>
            <a href="index.php?route=/" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<!-- Products Table -->
<div class="card shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr><td colspan="6" class="text-center py-4 text-muted">No matching products found.</td></tr>
                <?php else: ?>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td><?= (int)$p['id'] ?></td>
                            <td>
                                <?php if (!empty($p['image'])): ?>
                                    <img src="uploads/<?= htmlspecialchars($p['image']) ?>"
                                         alt="<?= htmlspecialchars($p['name']) ?>"
                                         class="product-thumb">
                                <?php else: ?>
                                    <div class="no-img-box">No Img</div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($p['name']) ?></div>
                                <div class="text-muted small text-truncate" style="max-width: 280px;">
                                    <?= htmlspecialchars($p['description'] ?? '') ?>
                                </div>
                            </td>
                            <td>
                                <?php if (!empty($p['category_name'])): ?>
                                    <span class="badge bg-info text-dark"><?= htmlspecialchars($p['category_name']) ?></span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Uncategorized</span>
                                <?php endif; ?>
                            </td>
                            <td class="fw-bold text-success">$<?= number_format((float)$p['price'], 2) ?></td>
                            <td class="text-end text-nowrap">
                                <a href="index.php?route=/products/edit&id=<?= (int)$p['id'] ?>"
                                   class="btn btn-sm btn-warning">Edit</a>
                                <a href="index.php?route=/products/delete&id=<?= (int)$p['id'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Delete this product permanently?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination (Preserves search & category filter) -->
<?php if ($totalPages > 1): ?>
    <?php
    $buildPageUrl = function (int $targetPage) use ($search, $categoryId): string {
        return 'index.php?' . http_build_query([
            'route'       => '/',
            'page'        => $targetPage,
            'search'      => $search,
            'category_id' => $categoryId,
        ]);
    };
    ?>
    <nav aria-label="Product pagination">
        <ul class="pagination justify-content-center">
            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= htmlspecialchars($buildPageUrl($page - 1)) ?>">Previous</a>
            </li>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="<?= htmlspecialchars($buildPageUrl($i)) ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
            <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= htmlspecialchars($buildPageUrl($page + 1)) ?>">Next</a>
            </li>
        </ul>
    </nav>
<?php endif; ?>