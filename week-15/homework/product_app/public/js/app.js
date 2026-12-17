$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr('content');

    // Configure global AJAX headers (CSRF + X-Requested-With)
    $.ajaxSetup({
        headers: {
            'X-CSRF-Token': csrfToken,
            'X-Requested-With': 'XMLHttpRequest'
        }
    });

    // Escape HTML to prevent XSS when rendering dynamic JSON
    function escapeHtml(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // Show user-friendly alert banner with auto-dismiss
    function showAlert(type, message) {
        const alertHtml = `
            <div class="alert alert-${escapeHtml(type)} alert-dismissible fade show" role="alert">
                ${escapeHtml(message)}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        const $alert = $(alertHtml);
        $('#ajax-alert-container').empty().append($alert);
        setTimeout(() => $alert.fadeOut(400, () => $alert.remove()), 4000);
    }

    function buildProductRow(p) {
        const imgHtml = p.image
            ? `<img src="uploads/${escapeHtml(p.image)}" alt="${escapeHtml(p.name)}" class="product-thumb">`
            : `<div class="no-img-box">No Img</div>`;

        const catBadge = p.category_name
            ? `<span class="badge bg-info text-dark">${escapeHtml(p.category_name)}</span>`
            : `<span class="badge bg-secondary">Uncategorized</span>`;

        const formattedPrice = parseFloat(p.price).toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

        return `
            <tr data-product-id="${parseInt(p.id, 10)}">
                <td>${parseInt(p.id, 10)}</td>
                <td>${imgHtml}</td>
                <td>
                    <div class="fw-semibold">${escapeHtml(p.name)}</div>
                    <div class="text-muted small text-truncate" style="max-width: 280px;">
                        ${escapeHtml(p.description || '')}
                    </div>
                </td>
                <td>${catBadge}</td>
                <td class="fw-bold text-success">$${formattedPrice}</td>
                <td class="text-end text-nowrap">
                    <a href="index.php?route=/products/edit&id=${parseInt(p.id, 10)}" class="btn btn-sm btn-warning">Edit</a>
                    <button type="button" class="btn btn-sm btn-danger btn-ajax-delete"
                            data-id="${parseInt(p.id, 10)}"
                            data-name="${escapeHtml(p.name)}">Delete</button>
                </td>
            </tr>
        `;
    }

    // Fetch & render products list via AJAX
    function loadProducts() {
        const search = $('#live-search-input').val().trim();
        const categoryId = $('#live-category-filter').val();

        $('#ajax-spinner').fadeIn(100);

        $.ajax({
            url: 'index.php',
            method: 'GET',
            dataType: 'json',
            data: {
                route: '/api/products',
                search: search,
                category_id: categoryId
            },
            success: function (res) {
                const $tbody = $('#products-tbody');
                $tbody.empty();

                if (!res.success || !res.data || res.data.length === 0) {
                    $tbody.append('<tr><td colspan="6" class="text-center py-4 text-muted">No matching products found.</td></tr>');
                    $('#product-count-label').text('Showing 0 products');
                    return;
                }

                res.data.forEach(function (product) {
                    $tbody.append(buildProductRow(product));
                });
                $('#product-count-label').text(`Showing ${res.data.length} product(s)`);
            },
            error: function () {
                showAlert('danger', 'Something went wrong while loading products. Please try again.');
            },
            complete: function () {
                $('#ajax-spinner').fadeOut(150);
            }
        });
    }

    // Only run product-table AJAX logic on the Products page
    if ($('#ajax-products-table').length) {
        loadProducts();

        // 1. Live Search with 300ms Debounce
        let searchTimer = null;
        $('#live-search-input').on('keyup', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () {
                loadProducts();
            }, 300);
        });

        // Prevent standard form submit on Enter key
        $('#ajax-filter-form').on('submit', function (e) {
            e.preventDefault();
            loadProducts();
        });

        // 2. Category Filter Without Reload
        $('#live-category-filter').on('change', function () {
            loadProducts();
        });

        // Reset filters
        $('#btn-reset-filter').on('click', function () {
            $('#live-search-input').val('');
            $('#live-category-filter').val('0');
            loadProducts();
        });

        // 3. Add Product via AJAX (FormData + File Upload)
        $('#ajax-add-product-form').on('submit', function (e) {
            e.preventDefault();
            const $errorBox = $('#modal-error-box');
            $errorBox.hide().empty();

            const formData = new FormData(this);
            formData.append('csrf_token', csrfToken);

            $('#ajax-spinner').fadeIn(100);

            $.ajax({
                url: 'index.php?route=/api/products',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function (res) {
                    if (res.success) {
                        // Close modal & reset form
                        const modalEl = document.getElementById('addProductModal');
                        const modalInstance = bootstrap.Modal.getInstance(modalEl);
                        if (modalInstance) modalInstance.hide();
                        $('#ajax-add-product-form')[0].reset();

                        showAlert('success', res.message || 'Product created successfully!');
                        loadProducts();
                    }
                },
                error: function (xhr) {
                    const res = xhr.responseJSON;
                    if (res && res.errors) {
                        const list = Object.values(res.errors)
                            .map(msg => `<li>${escapeHtml(msg)}</li>`)
                            .join('');
                        $errorBox.html(`<ul class="mb-0">${list}</ul>`).fadeIn();
                    } else {
                        $errorBox.text((res && res.message) || 'Something went wrong. Please try again.').fadeIn();
                    }
                },
                complete: function () {
                    $('#ajax-spinner').fadeOut(150);
                }
            });
        });

        // 4. Delete Product via AJAX (Event Delegation + Fade-Out Animation)
        $(document).on('click', '.btn-ajax-delete', function () {
            const id = $(this).data('id');
            const name = $(this).data('name');

            if (!confirm(`Are you sure you want to delete "${name}"?`)) {
                return;
            }

            const $row = $(this).closest('tr');
            $('#ajax-spinner').fadeIn(100);

            $.ajax({
                url: `index.php?route=/api/products/delete&id=${encodeURIComponent(id)}`,
                method: 'POST',
                dataType: 'json',
                data: {
                    id: id,
                    _method: 'DELETE',
                    csrf_token: csrfToken
                },
                success: function (res) {
                    if (res.success) {
                        $row.fadeOut(350, function () {
                            $(this).remove();
                            const remaining = $('#products-tbody tr[data-product-id]').length;
                            $('#product-count-label').text(`Showing ${remaining} product(s)`);
                        });
                        showAlert('success', res.message || 'Product deleted successfully!');
                    } else {
                        showAlert('danger', res.message || 'Failed to delete product.');
                    }
                },
                error: function () {
                    showAlert('danger', 'Something went wrong while deleting the product. Please try again.');
                },
                complete: function () {
                    $('#ajax-spinner').fadeOut(150);
                }
            });
        });
    }
});