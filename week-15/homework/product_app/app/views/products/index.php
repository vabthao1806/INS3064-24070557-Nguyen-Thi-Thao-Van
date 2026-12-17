<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h3 mb-0">Products Catalog</h1>
        <small id="product-count-label" class="text-muted">Loading products...</small>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
            + Quick Add (AJAX)
        </button>
        <a href="index.php?route=/products/create" class="btn btn-outline-secondary">Classic Form</a>
    </div>
</div>

<!-- Live Search & Category Filter (No Reload) -->
<form id="ajax-filter-form" method="GET" action="index.php" class="card card-body shadow-sm mb-4">
    <input type="hidden" name="route" value="/">
    <div class="row g-2 align-items-end">
        <div class="col-md-6">
            <label for="live-search-input" class="form-label small fw-semibold mb-1">Live Search (300ms Debounce)</label>
            <input type="text" id="live-search-input" name="search" class="form-control"
                   placeholder="Type product name to search instantly..."
                   value="<?= htmlspecialchars($search ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="col-md-4">
            <label for="live-category-filter" class="form-label small fw-semibold mb-1">Filter by Category</label>
            <select id="live-category-filter" name="category_id" class="form-select">
                <option value="0">-- All Categories --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>" <?= ($categoryId ?? 0) === (int)$cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="button" id="btn-reset-filter" class="btn btn-outline-secondary w-100">Reset</button>
        </div>
    </div>
</form>

<!-- Dynamic AJAX Products Table -->
<div class="card shadow-sm mb-4">
    <div class="table-responsive">
        <table id="ajax-products-table" class="table table-hover align-middle mb-0">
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
            <tbody id="products-tbody">
                <!-- Fallback server-rendered rows (replaced by jQuery on load) -->
                <?php foreach ($products as $p): ?>
                    <tr data-product-id="<?= (int)$p['id'] ?>">
                        <td><?= (int)$p['id'] ?></td>
                        <td>
                            <?php if (!empty($p['image'])): ?>
                                <img src="uploads/<?= htmlspecialchars($p['image'], ENT_QUOTES, 'UTF-8') ?>"
                                     alt="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>" class="product-thumb">
                            <?php else: ?>
                                <div class="no-img-box">No Img</div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="fw-semibold"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></div>
                            <div class="text-muted small text-truncate" style="max-width: 280px;">
                                <?= htmlspecialchars($p['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-info text-dark">
                                <?= htmlspecialchars($p['category_name'] ?? 'Uncategorized', ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </td>
                        <td class="fw-bold text-success">$<?= number_format((float)$p['price'], 2) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="index.php?route=/products/edit&id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <button type="button" class="btn btn-sm btn-danger btn-ajax-delete"
                                    data-id="<?= (int)$p['id'] ?>"
                                    data-name="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>">Delete</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Product Modal (AJAX FormData + File Upload) -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="ajax-add-product-form" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Product (AJAX)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="modal-error-box" class="alert alert-danger" style="display: none;"></div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Product Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Price ($) *</label>
                            <input type="number" step="0.01" name="price" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">-- Select Category --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= (int)$cat['id'] ?>">
                                        <?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?>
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
                        <textarea name="description" rows="2" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Product</button>
                </div>
            </form>
        </div>
    </div>
</div>