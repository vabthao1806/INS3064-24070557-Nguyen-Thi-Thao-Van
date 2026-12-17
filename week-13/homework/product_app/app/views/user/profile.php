<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h1 class="h4 mb-0">User Profile</h1>
                    <a href="index.php?route=/profile/password" class="btn btn-sm btn-outline-primary">Change Password</a>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $err): ?>
                                <li><?= htmlspecialchars($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label text-muted small">Username</label>
                    <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($user['username']) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted small">Member Since</label>
                    <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($user['created_at']) ?>" disabled>
                </div>

                <form method="POST" action="index.php?route=/profile/update">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address *</label>
                        <input type="email" name="email" class="form-control"
                               value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Email</button>
                    <a href="index.php?route=/" class="btn btn-outline-secondary ms-1">Back to Products</a>
                </form>
            </div>
        </div>
    </div>
</div>